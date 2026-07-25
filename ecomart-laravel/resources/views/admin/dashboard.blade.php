@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Dashboard Overview</h2>
    <p class="text-gray-600">Welcome to EcomArt Admin Panel</p>
</div>

<!-- Stats Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Orders -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Total Orders</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_orders'] }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-shopping-cart text-blue-600"></i>
            </div>
        </div>
    </div>

    <!-- Pending Orders -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Pending Orders</p>
                <p class="text-2xl font-bold text-orange-600">{{ $stats['pending_orders'] }}</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                <i class="fas fa-clock text-orange-600"></i>
            </div>
        </div>
    </div>

    <!-- Total Revenue -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Total Revenue</p>
                <p class="text-2xl font-bold text-green-600">৳{{ number_format($stats['total_revenue'], 2) }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-taka-sign text-green-600"></i>
            </div>
        </div>
    </div>

    <!-- Fraud Alerts -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Fraud Alerts</p>
                <p class="text-2xl font-bold text-red-600">{{ $stats['fraud_alerts'] }}</p>
            </div>
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                <i class="fas fa-exclamation-triangle text-red-600"></i>
            </div>
        </div>
    </div>
</div>

<!-- Second Row Stats -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Products -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Total Products</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_products'] }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                <i class="fas fa-box text-purple-600"></i>
            </div>
        </div>
    </div>

    <!-- Customers -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Total Customers</p>
                <p class="text-2xl font-bold text-gray-800">{{ $stats['total_customers'] }}</p>
            </div>
            <div class="w-12 h-12 bg-indigo-100 rounded-full flex items-center justify-center">
                <i class="fas fa-users text-indigo-600"></i>
            </div>
        </div>
    </div>

    <!-- Blocked Customers -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Blocked Customers</p>
                <p class="text-2xl font-bold text-red-600">{{ $stats['blocked_customers'] }}</p>
            </div>
            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                <i class="fas fa-user-slash text-red-600"></i>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="p-6 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-800">Recent Orders</h3>
            <a href="{{ route('admin.orders.index') }}" class="text-green-600 hover:text-green-700 text-sm">
                View All <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Fraud</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($recentOrders as $order)
                <tr>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">#{{ $order->order_number }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $order->customer->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">৳{{ number_format($order->total_amount, 2) }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full 
                            {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : 
                               ($order->status === 'pending' ? 'bg-orange-100 text-orange-800' : 
                               ($order->status === 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800')) }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs rounded-full 
                            {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($order->fraud_status === 'suspicious')
                            <span class="text-red-600"><i class="fas fa-exclamation-circle"></i></span>
                        @elseif($order->fraud_status === 'review')
                            <span class="text-yellow-600"><i class="fas fa-exclamation-triangle"></i></span>
                        @else
                            <span class="text-green-600"><i class="fas fa-check-circle"></i></span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Quick Actions -->
<div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
    <a href="{{ route('admin.orders.incomplete') }}" class="bg-orange-50 p-6 rounded-lg border border-orange-200 hover:bg-orange-100 transition">
        <div class="flex items-center">
            <i class="fas fa-inbox text-orange-600 text-2xl mr-4"></i>
            <div>
                <h4 class="font-semibold text-orange-800">Incomplete Orders</h4>
                <p class="text-sm text-orange-600">Check pending payments</p>
            </div>
        </div>
    </a>
    
    <a href="{{ route('admin.products.create') }}" class="bg-green-50 p-6 rounded-lg border border-green-200 hover:bg-green-100 transition">
        <div class="flex items-center">
            <i class="fas fa-plus text-green-600 text-2xl mr-4"></i>
            <div>
                <h4 class="font-semibold text-green-800">Add Product</h4>
                <p class="text-sm text-green-600">Create new product</p>
            </div>
        </div>
    </a>
    
    <a href="{{ route('admin.courier.index') }}" class="bg-blue-50 p-6 rounded-lg border border-blue-200 hover:bg-blue-100 transition">
        <div class="flex items-center">
            <i class="fas fa-truck text-blue-600 text-2xl mr-4"></i>
            <div>
                <h4 class="font-semibold text-blue-800">Courier Sync</h4>
                <p class="text-sm text-blue-600">Sync with Steadfast</p>
            </div>
        </div>
    </a>
</div>
@endsection
