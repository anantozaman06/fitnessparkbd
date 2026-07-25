<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['customer', 'items.product']);
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('search')) {
            $query->where('order_number', 'like', '%' . $request->search . '%');
        }
        
        $orders = $query->latest()->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['customer', 'items.product'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function verifyOrder($id)
    {
        $order = Order::findOrFail($id);
        $order->update(['is_verified' => true, 'verified_at' => now()]);
        
        // Send Telegram notification
        $this->sendTelegramNotification("✅ Order #{$order->order_number} verified by admin.");
        
        return back()->with('success', 'Order verified successfully!');
    }

    public function runFraudCheck($id)
    {
        $order = Order::findOrFail($id);
        
        $fraudScore = 0;
        $reasons = [];
        
        // Check 1: Multiple orders from same phone in short time
        $recentOrders = Order::where('phone', $order->phone)
            ->where('created_at', '>', now()->subHour())
            ->count();
        if ($recentOrders > 3) {
            $fraudScore += 30;
            $reasons[] = "Multiple orders ({$recentOrders}) within 1 hour";
        }
        
        // Check 2: High value order from new customer
        if ($order->total_amount > 5000 && $order->customer->orders()->count() === 1) {
            $fraudScore += 25;
            $reasons[] = "High value order from new customer";
        }
        
        // Check 3: Suspicious phone pattern
        if (preg_match('/^(01[0-9]{9})$/', $order->phone)) {
            // Valid BD number, no issue
        } else {
            $fraudScore += 20;
            $reasons[] = "Invalid phone number format";
        }
        
        // Check 4: COD with high amount
        if ($order->payment_method === 'cod' && $order->total_amount > 3000) {
            $fraudScore += 15;
            $reasons[] = "High value COD order";
        }
        
        $status = $fraudScore >= 50 ? 'suspicious' : ($fraudScore >= 25 ? 'review' : 'clean');
        
        $order->update([
            'fraud_score' => $fraudScore,
            'fraud_status' => $status,
            'fraud_reasons' => json_encode($reasons)
        ]);
        
        return back()->with([
            'fraud_score' => $fraudScore,
            'fraud_status' => $status,
            'fraud_reasons' => $reasons
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);
        
        if ($request->status === 'completed') {
            $order->update(['completed_at' => now()]);
        }
        
        // Send WhatsApp notification to customer
        $this->sendWhatsAppNotification($order->phone, "Your order #{$order->order_number} status updated to: {$request->status}");
        
        return back()->with('success', 'Order status updated!');
    }

    public function incompleteOrders()
    {
        $orders = Order::where('payment_status', 'pending')
            ->where('created_at', '<', now()->subHours(2))
            ->latest()
            ->get();
            
        return view('admin.orders.incomplete', compact('orders'));
    }

    private function sendTelegramNotification($message)
    {
        $token = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');
        
        if ($token && $chatId) {
            Http::post("https://api.telegram.org/bot{$token}/sendMessage", [
                'chat_id' => $chatId,
                'text' => $message
            ]);
        }
    }

    private function sendWhatsAppNotification($phone, $message)
    {
        // Implement WhatsApp API integration here
        // Using Twilio or Meta WhatsApp Business API
    }
}
