<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'total_revenue' => Order::where('payment_status', 'paid')->sum('total_amount'),
            'total_products' => Product::count(),
            'total_customers' => Customer::count(),
            'blocked_customers' => Customer::where('is_blocked', true)->count(),
            'fraud_alerts' => Order::where('fraud_status', 'suspicious')->count(),
        ];

        $recentOrders = Order::with('customer')->latest()->take(10)->get();
        
        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }

    public function analytics()
    {
        $dailyRevenue = Order::selectRaw('DATE(created_at) as date, SUM(total_amount) as revenue')
            ->where('payment_status', 'paid')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get();

        $categorySales = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.category', DB::raw('SUM(order_items.quantity * order_items.price) as total'))
            ->groupBy('products.category')
            ->get();

        return view('admin.analytics', compact('dailyRevenue', 'categorySales'));
    }

    public function testTelegram()
    {
        $message = "🔔 Test Notification from EcomArt Admin Panel\n\n" .
                   "Time: " . now()->format('Y-m-d H:i:s') . "\n" .
                   "Status: System is working perfectly!";
        
        // Send to Telegram
        $telegramToken = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');
        
        if ($telegramToken && $chatId) {
            $url = "https://api.telegram.org/bot{$telegramToken}/sendMessage";
            Http::post($url, [
                'chat_id' => $chatId,
                'text' => $message
            ]);
            return back()->with('success', 'Telegram notification sent successfully!');
        }
        
        return back()->with('error', 'Telegram configuration missing!');
    }
}
