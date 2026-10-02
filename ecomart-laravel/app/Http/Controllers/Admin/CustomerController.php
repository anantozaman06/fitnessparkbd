<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::withCount('orders');
        
        if ($request->has('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }
        
        if ($request->has('blocked')) {
            $query->where('is_blocked', $request->blocked === 'true');
        }
        
        $customers = $query->latest()->paginate(20);
        return view('admin.customers.index', compact('customers'));
    }

    public function show($id)
    {
        $customer = Customer::with(['orders.items.product'])->findOrFail($id);
        $totalSpent = $customer->orders()->where('payment_status', 'paid')->sum('total_amount');
        $orderCount = $customer->orders()->count();
        
        return view('admin.customers.show', compact('customer', 'totalSpent', 'orderCount'));
    }

    public function block($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->update(['is_blocked' => true, 'blocked_at' => now()]);
        
        // Cancel pending orders
        Order::where('customer_id', $id)
            ->whereIn('status', ['pending', 'processing'])
            ->update(['status' => 'cancelled', 'cancellation_reason' => 'Customer blocked by admin']);
        
        return back()->with('success', 'Customer blocked successfully!');
    }

    public function unblock($id)
    {
        $customer = Customer::findOrFail($id);
        $customer->update(['is_blocked' => false, 'blocked_at' => null]);
        
        return back()->with('success', 'Customer unblocked successfully!');
    }
}
