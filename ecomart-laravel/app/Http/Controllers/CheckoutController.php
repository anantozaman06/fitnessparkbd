<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\IncompleteOrder;
use App\Services\BkashService;
use App\Services\NagadService;
use App\Services\SteadfastCourierService;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CheckoutController extends Controller
{
    protected $bkashService;
    protected $nagadService;
    protected $courierService;
    protected $notificationService;

    public function __construct(
        BkashService $bkashService,
        NagadService $nagadService,
        SteadfastCourierService $courierService,
        NotificationService $notificationService
    ) {
        $this->bkashService = $bkashService;
        $this->nagadService = $nagadService;
        $this->courierService = $courierService;
        $this->notificationService = $notificationService;
    }

    // Show Checkout Page
    public function index()
    {
        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty');
        }

        $total = $this->calculateCartTotal($cart);
        
        return view('checkout.index', compact('cart', 'total'));
    }

    // Process Checkout
    public function process(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|size:11',
            'address' => 'required|string',
            'city' => 'required|string',
            'payment_method' => 'required|in:cod,bkash,nagad',
        ]);

        // Validate Phone Number
        if (!Customer::validateBangladeshPhone($request->phone)) {
            return back()->withErrors(['phone' => 'Invalid Bangladesh phone number']);
        }

        $normalizedPhone = Customer::normalizePhone($request->phone);

        // Check if customer is blocked
        $existingCustomer = Customer::where('phone', $normalizedPhone)->first();
        
        if ($existingCustomer && $existingCustomer->isBlocked()) {
            return back()->withErrors(['phone' => 'This number is blocked. Please contact support.']);
        }

        $cart = Session::get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty');
        }

        DB::beginTransaction();
        
        try {
            // Create or update customer
            $customer = $existingCustomer ?? Customer::create([
                'name' => $request->name,
                'phone' => $normalizedPhone,
                'email' => $request->email ?? null,
                'address' => $request->address,
                'city' => $request->city,
            ]);

            // Calculate totals
            $subtotal = 0;
            $profit = 0;
            
            foreach ($cart as $item) {
                $product = Product::findOrFail($item['product_id']);
                $subtotal += $product->price * $item['quantity'];
                $profit += ($product->price - $product->cost_price) * $item['quantity'];
            }

            $shippingCost = $this->calculateShipping($request->city);
            $total = $subtotal + $shippingCost;

            // Create Order
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'customer_id' => $customer->id,
                'subtotal' => $subtotal,
                'discount_amount' => 0,
                'shipping_cost' => $shippingCost,
                'total_amount' => $total,
                'profit_amount' => $profit,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'payment_method' => $request->payment_method,
                'customer_name' => $request->name,
                'customer_phone' => $normalizedPhone,
                'customer_address' => $request->address,
                'customer_city' => $request->city,
                'customer_note' => $request->note ?? null,
            ]);

            // Create Order Items
            foreach ($cart as $item) {
                $product = Product::findOrFail($item['product_id']);
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'cost_price' => $product->cost_price,
                    'profit' => ($product->price - $product->cost_price) * $item['quantity'],
                ]);

                // Update stock
                $product->decrement('stock_quantity', $item['quantity']);
            }

            // Fraud Check
            if ($order->checkFraud()) {
                DB::rollBack();
                return back()->withErrors(['fraud' => 'Order could not be processed due to security checks.']);
            }

            // Handle Payment
            if ($request->payment_method === 'bkash') {
                $result = $this->bkashService->createPayment(
                    $total,
                    $order->order_number,
                    route('checkout.bkash.callback')
                );

                if ($result['success']) {
                    $order->update(['payment_data' => ['payment_id' => $result['payment_id']]]);
                    DB::commit();
                    
                    // Save incomplete order for tracking
                    $this->saveIncompleteOrder($customer, $cart, $total);
                    
                    return redirect()->away($result['bkash_url']);
                } else {
                    DB::rollBack();
                    return back()->withErrors(['payment' => 'bKash payment initiation failed']);
                }
            } elseif ($request->payment_method === 'nagad') {
                $result = $this->nagadService->createPayment(
                    $total,
                    $order->order_number,
                    route('checkout.nagad.callback'),
                    $normalizedPhone
                );

                if ($result['success']) {
                    $order->update(['payment_data' => $result]);
                    DB::commit();
                    
                    $this->saveIncompleteOrder($customer, $cart, $total);
                    
                    // Redirect to Nagad payment page (implementation varies)
                    return view('checkout.nagad-payment', compact('result', 'order'));
                } else {
                    DB::rollBack();
                    return back()->withErrors(['payment' => 'Nagad payment initiation failed']);
                }
            } else {
                // COD - Confirm immediately
                $order->update(['status' => 'confirmed']);
                
                // Update customer stats
                $customer->updateStats($total);
                
                // Send notifications
                $order->sendNotification('new_order');
                $this->notificationService->sendOrderConfirmationWhatsApp($order);
                
                // Clear cart
                Session::forget('cart');
                
                DB::commit();
                
                return redirect()->route('checkout.success', $order->order_number);
            }

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Checkout error', ['message' => $e->getMessage()]);
            return back()->withErrors(['error' => 'Something went wrong. Please try again.']);
        }
    }

    // bKash Callback
    public function bkashCallback(Request $request)
    {
        $paymentId = $request->input('paymentID');
        
        if (!$paymentId) {
            return redirect()->route('home')->with('error', 'Invalid payment response');
        }

        $result = $this->bkashService->executePayment($paymentId);

        if ($result['success']) {
            DB::transaction(function () use ($result, $paymentId) {
                $order = Order::whereJsonContains('payment_data->payment_id', $paymentId)
                    ->latest()
                    ->first();

                if ($order) {
                    $order->update([
                        'payment_status' => 'paid',
                        'transaction_id' => $result['transaction_id'],
                        'payment_data' => array_merge($order->payment_data ?? [], $result['payment_data']),
                        'status' => 'confirmed',
                    ]);

                    // Update customer stats
                    $order->customer->updateStats($order->total_amount);
                    $order->customer->resetFraudAttempts();

                    // Send notifications
                    $order->sendNotification('confirmed');
                    $this->notificationService->sendOrderConfirmationWhatsApp($order);

                    // Sync with courier
                    $order->syncWithCourier();

                    // Clear cart
                    Session::forget('cart');
                }
            });

            return redirect()->route('checkout.success', $order->order_number ?? 'unknown');
        } else {
            // Mark customer fraud attempt
            $order = Order::whereJsonContains('payment_data->payment_id', $paymentId)
                ->latest()
                ->first();
            
            if ($order) {
                $order->customer->markFraudAttempt();
                $order->update(['payment_status' => 'failed', 'status' => 'cancelled']);
            }

            return redirect()->route('checkout.failure')
                ->with('error', 'Payment failed. Please try again.');
        }
    }

    // Order Success Page
    public function success($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        return view('checkout.success', compact('order'));
    }

    // Order Tracking Page
    public function track(Request $request)
    {
        $orderNumber = $request->input('order_number');
        $phone = $request->input('phone');

        $order = null;
        
        if ($orderNumber) {
            $order = Order::where('order_number', $orderNumber)
                ->where('customer_phone', $phone)
                ->first();
        }

        return view('checkout.track', compact('order'));
    }

    // Helper: Calculate Cart Total
    protected function calculateCartTotal($cart)
    {
        $total = 0;
        foreach ($cart as $item) {
            $product = Product::findOrFail($item['product_id']);
            $total += $product->price * $item['quantity'];
        }
        return $total;
    }

    // Helper: Calculate Shipping
    protected function calculateShipping($city)
    {
        // Inside Dhaka: 60 BDT, Outside: 120-150 BDT
        $dhakaCities = ['Dhaka', 'Gazipur', 'Narayanganj'];
        
        if (in_array($city, $dhakaCities)) {
            return 60;
        }
        
        return 120;
    }

    // Helper: Save Incomplete Order
    protected function saveIncompleteOrder($customer, $cart, $total)
    {
        IncompleteOrder::create([
            'session_id' => Session::getId(),
            'customer_id' => $customer->id,
            'cart_items' => json_encode($cart),
            'cart_total' => $total,
            'customer_phone' => $customer->phone,
            'customer_name' => $customer->name,
        ]);
    }
}
