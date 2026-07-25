<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EcoMart - Natural & Organic Products</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Shop natural and organic products at EcoMart. Best quality products with home delivery across Bangladesh.">
    <meta name="keywords" content="organic, natural, eco-friendly, Bangladesh, online shopping">
    
    <!-- Facebook Pixel -->
    <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=!0;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window, document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', 'YOUR_PIXEL_ID');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
        src="https://www.facebook.com/tr?id=YOUR_PIXEL_ID&ev=PageView&noscript=1"
    /></noscript>

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --primary-green: #2E7D32;
            --light-green: #4CAF50;
            --dark-green: #1B5E20;
            --accent-green: #81C784;
            --natural-bg: #F1F8E9;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--natural-bg);
        }
        
        .bg-primary { background-color: var(--primary-green); }
        .bg-light { background-color: var(--light-green); }
        .bg-dark { background-color: var(--dark-green); }
        .text-primary { color: var(--primary-green); }
        
        .hero-section {
            background: linear-gradient(135deg, var(--dark-green), var(--primary-green));
            color: white;
        }
        
        .product-card {
            transition: all 0.3s ease;
            border-radius: 12px;
            overflow: hidden;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        .btn-primary {
            background-color: var(--primary-green);
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .btn-primary:hover {
            background-color: var(--dark-green);
        }
        
        .whatsapp-float {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: #25D366;
            color: white;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            z-index: 1000;
            transition: all 0.3s;
        }
        
        .whatsapp-float:hover {
            transform: scale(1.1);
            background-color: #128C7E;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <a href="/" class="text-2xl font-bold text-primary">
                    <i class="fas fa-leaf mr-2"></i>EcoMart
                </a>
                
                <div class="hidden md:flex space-x-6">
                    <a href="/" class="text-gray-700 hover:text-primary transition">Home</a>
                    <a href="/products" class="text-gray-700 hover:text-primary transition">Products</a>
                    <a href="/categories" class="text-gray-700 hover:text-primary transition">Categories</a>
                    <a href="/track-order" class="text-gray-700 hover:text-primary transition">Track Order</a>
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="/cart" class="relative text-gray-700 hover:text-primary">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <span id="cart-count" class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">0</span>
                    </a>
                    <a href="/dashboard" class="text-gray-700 hover:text-primary">
                        <i class="fas fa-user text-xl"></i>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section py-16">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                Natural & Organic Products
            </h1>
            <p class="text-xl mb-8 opacity-90">
                100% Pure • Eco-Friendly • Delivered to Your Doorstep
            </p>
            <a href="/products" class="btn-primary inline-block text-lg font-semibold">
                Shop Now <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </section>

    <!-- Featured Categories -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-8 text-primary">
                Browse Categories
            </h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($categories as $category)
                <a href="/category/{{ $category->slug }}" class="text-center group">
                    <div class="bg-natural-bg rounded-full w-24 h-24 mx-auto mb-3 flex items-center justify-center group-hover:bg-primary transition">
                        <i class="fas fa-{{ $category->icon ?? 'tag' }} text-3xl text-primary group-hover:text-white"></i>
                    </div>
                    <h3 class="font-semibold text-gray-700 group-hover:text-primary">{{ $category->name }}</h3>
                </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Products -->
    <section class="py-12">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-8 text-primary">
                Featured Products
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                <div class="product-card bg-white shadow-md">
                    <div class="relative">
                        <img src="{{ $product->images[0] ?? '/images/placeholder.jpg' }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-48 object-cover">
                        @if($product->is_discounted)
                        <span class="absolute top-2 left-2 bg-red-500 text-white px-2 py-1 rounded text-sm font-bold">
                            -{{ $product->discount_percent }}%
                        </span>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-gray-800 mb-2 truncate">{{ $product->name }}</h3>
                        <div class="flex items-center justify-between">
                            <div>
                                @if($product->is_discounted)
                                <span class="text-gray-400 line-through text-sm">৳{{ $product->price }}</span>
                                <span class="text-primary font-bold ml-2">৳{{ $product->discounted_price }}</span>
                                @else
                                <span class="text-primary font-bold">৳{{ $product->price }}</span>
                                @endif
                            </div>
                            <button onclick="addToCart({{ $product->id }})" class="bg-primary text-white p-2 rounded-full hover:bg-dark transition">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="text-center mt-8">
                <a href="/products" class="btn-primary inline-block">View All Products</a>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-8 text-primary">
                Why Choose EcoMart?
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="bg-natural-bg rounded-full w-20 h-20 mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-check-circle text-4xl text-primary"></i>
                    </div>
                    <h3 class="font-bold text-xl mb-2">100% Natural</h3>
                    <p class="text-gray-600">All our products are certified organic and natural</p>
                </div>
                <div class="text-center">
                    <div class="bg-natural-bg rounded-full w-20 h-20 mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-truck text-4xl text-primary"></i>
                    </div>
                    <h3 class="font-bold text-xl mb-2">Fast Delivery</h3>
                    <p class="text-gray-600">Home delivery across Bangladesh within 2-3 days</p>
                </div>
                <div class="text-center">
                    <div class="bg-natural-bg rounded-full w-20 h-20 mx-auto mb-4 flex items-center justify-center">
                        <i class="fas fa-shield-alt text-4xl text-primary"></i>
                    </div>
                    <h3 class="font-bold text-xl mb-2">Secure Payment</h3>
                    <p class="text-gray-600">Safe payment with bKash, Nagad or Cash on Delivery</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4"><i class="fas fa-leaf mr-2"></i>EcoMart</h3>
                    <p class="opacity-80">Your trusted source for natural and organic products in Bangladesh.</p>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Quick Links</h4>
                    <ul class="space-y-2 opacity-80">
                        <li><a href="/about" class="hover:text-accent-green">About Us</a></li>
                        <li><a href="/contact" class="hover:text-accent-green">Contact</a></li>
                        <li><a href="/privacy" class="hover:text-accent-green">Privacy Policy</a></li>
                        <li><a href="/terms" class="hover:text-accent-green">Terms & Conditions</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4">Contact Us</h4>
                    <ul class="space-y-2 opacity-80">
                        <li><i class="fas fa-phone mr-2"></i>+880 1XXX-XXXXXX</li>
                        <li><i class="fas fa-envelope mr-2"></i>info@ecomart.com</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i>Dhaka, Bangladesh</li>
                    </ul>
                    <div class="mt-4 flex space-x-4">
                        <a href="#" class="text-2xl hover:text-accent-green"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-2xl hover:text-accent-green"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-2xl hover:text-accent-green"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
            <div class="border-t border-green-700 mt-8 pt-4 text-center opacity-80">
                <p>&copy; {{ date('Y') }} EcoMart. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Floating Button -->
    <a href="https://wa.me/8801XXXXXXXXX" class="whatsapp-float" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Update cart count
        function updateCartCount() {
            const cart = JSON.parse(localStorage.getItem('cart') || '[]');
            const count = cart.reduce((sum, item) => sum + item.quantity, 0);
            $('#cart-count').text(count);
        }

        // Add to cart
        function addToCart(productId) {
            let cart = JSON.parse(localStorage.getItem('cart') || '[]');
            const existingItem = cart.find(item => item.product_id === productId);
            
            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({ product_id: productId, quantity: 1 });
            }
            
            localStorage.setItem('cart', JSON.stringify(cart));
            updateCartCount();
            
            // Track with Facebook Pixel
            fbq('track', 'AddToCart');
            
            alert('Product added to cart!');
        }

        // Initialize
        $(document).ready(function() {
            updateCartCount();
        });
    </script>
</body>
</html>
