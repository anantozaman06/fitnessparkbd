<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CourierController extends Controller
{
    private $steadfastApiKey;
    private $steadfastBaseUrl = 'https://api.steadfast.com.bd/v1';

    public function __construct()
    {
        $this->steadfastApiKey = config('services.steadfast.api_key');
    }

    public function index()
    {
        $pendingOrders = Order::where('status', 'processing')
            ->where('courier_status', 'pending')
            ->latest()
            ->get();
            
        $syncedOrders = Order::whereNotNull('courier_tracking_id')
            ->latest()
            ->take(50)
            ->get();
            
        return view('admin.courier.index', compact('pendingOrders', 'syncedOrders'));
    }

    public function syncOrders()
    {
        $orders = Order::where('status', 'processing')
            ->where('courier_status', 'pending')
            ->get();
        
        $syncedCount = 0;
        $failedCount = 0;
        
        foreach ($orders as $order) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => "Bearer {$this->steadfastApiKey}",
                    'Content-Type' => 'application/json'
                ])->post("{$this->steadfastBaseUrl}/parcels", [
                    'recipient_name' => $order->shipping_name,
                    'recipient_phone' => $order->phone,
                    'recipient_address' => $order->shipping_address,
                    'recipient_city' => $order->shipping_city,
                    'parcel_type' => 'regular',
                    'cod_amount' => $order->payment_method === 'cod' ? $order->total_amount : 0,
                    'reference_id' => $order->order_number
                ]);
                
                if ($response->successful()) {
                    $data = $response->json();
                    $order->update([
                        'courier_tracking_id' => $data['tracking_id'] ?? null,
                        'courier_status' => 'synced',
                        'courier_synced_at' => now()
                    ]);
                    $syncedCount++;
                } else {
                    $failedCount++;
                }
            } catch (\Exception $e) {
                $failedCount++;
            }
        }
        
        return back()->with([
            'success' => "Sync completed: {$syncedCount} synced, {$failedCount} failed"
        ]);
    }

    public function generateSlip($id)
    {
        $order = Order::findOrFail($id);
        
        if (!$order->courier_tracking_id) {
            return back()->with('error', 'Order not synced with courier yet!');
        }
        
        // Generate delivery slip PDF
        $pdf = \PDF::loadView('admin.courier.slip', compact('order'));
        return $pdf->download("delivery-slip-{$order->order_number}.pdf");
    }
}
