<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - EcomArt</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #16a34a;
            --primary-dark: #15803d;
            --secondary: #86efac;
        }
        body { font-family: 'Inter', sans-serif; }
        .sidebar-link:hover { background-color: rgba(22, 163, 74, 0.1); }
        .sidebar-link.active { background-color: #16a34a; color: white; }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-gray-200 hidden md:block">
            <div class="p-6">
                <h1 class="text-2xl font-bold text-green-600">
                    <i class="fas fa-leaf mr-2"></i>EcomArt
                </h1>
                <p class="text-xs text-gray-500 mt-1">Admin Panel</p>
            </div>
            
            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}" 
                   class="sidebar-link flex items-center px-6 py-3 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} text-gray-700">
                    <i class="fas fa-home w-6"></i>
                    <span>Dashboard</span>
                </a>
                
                <a href="{{ route('admin.orders.index') }}" 
                   class="sidebar-link flex items-center px-6 py-3 {{ request()->routeIs('admin.orders.*') ? 'active' : '' }} text-gray-700">
                    <i class="fas fa-shopping-cart w-6"></i>
                    <span>Orders</span>
                </a>
                
                <a href="{{ route('admin.products.index') }}" 
                   class="sidebar-link flex items-center px-6 py-3 {{ request()->routeIs('admin.products.*') ? 'active' : '' }} text-gray-700">
                    <i class="fas fa-box w-6"></i>
                    <span>Products</span>
                </a>
                
                <a href="{{ route('admin.customers.index') }}" 
                   class="sidebar-link flex items-center px-6 py-3 {{ request()->routeIs('admin.customers.*') ? 'active' : '' }} text-gray-700">
                    <i class="fas fa-users w-6"></i>
                    <span>Customers</span>
                </a>
                
                <a href="{{ route('admin.courier.index') }}" 
                   class="sidebar-link flex items-center px-6 py-3 {{ request()->routeIs('admin.courier.*') ? 'active' : '' }} text-gray-700">
                    <i class="fas fa-truck w-6"></i>
                    <span>Courier</span>
                </a>
                
                <a href="{{ route('admin.payments.index') }}" 
                   class="sidebar-link flex items-center px-6 py-3 {{ request()->routeIs('admin.payments.*') ? 'active' : '' }} text-gray-700">
                    <i class="fas fa-credit-card w-6"></i>
                    <span>Payments</span>
                </a>
                
                <a href="{{ route('admin.analytics') }}" 
                   class="sidebar-link flex items-center px-6 py-3 {{ request()->routeIs('admin.analytics') ? 'active' : '' }} text-gray-700">
                    <i class="fas fa-chart-line w-6"></i>
                    <span>Analytics</span>
                </a>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="bg-white border-b border-gray-200 p-4">
                <div class="flex justify-between items-center">
                    <button class="md:hidden text-gray-500">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    
                    <div class="flex items-center space-x-4">
                        <button onclick="testTelegram()" class="text-green-600 hover:text-green-700">
                            <i class="fab fa-telegram"></i> Test Notification
                        </button>
                        
                        <div class="relative">
                            <button class="text-gray-500 hover:text-gray-700">
                                <i class="fas fa-bell text-xl"></i>
                                @if($stats['fraud_alerts'] > 0)
                                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full w-4 h-4 flex items-center justify-center">
                                        {{ $stats['fraud_alerts'] }}
                                    </span>
                                @endif
                            </button>
                        </div>
                        
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center text-white font-bold">
                                A
                            </div>
                            <span class="text-sm font-medium text-gray-700">Admin</span>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 overflow-y-auto p-6">
                @if(session('success'))
                    <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function testTelegram() {
            fetch('{{ route("admin.notifications.telegram") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => alert('Notification sent!'))
            .catch(error => console.error('Error:', error));
        }
    </script>
</body>
</html>
