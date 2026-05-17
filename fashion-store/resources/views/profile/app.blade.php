<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FashionStore') - Modern Fashion Shop</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Swiper Slider -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        .hover-scale {
            transition: transform 0.3s ease;
        }
        .hover-scale:hover {
            transform: scale(1.05);
        }
        .transition-smooth {
            transition: all 0.3s ease;
        }
        .loading {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }
        .loading.active {
            display: flex;
        }
        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid #f3f3f3;
            border-top: 5px solid #ec4899;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-gray-50">
    <div class="loading" id="loading">
        <div class="spinner"></div>
    </div>
    
    <!-- Top Bar -->
    <div class="bg-gray-900 text-white text-sm py-2">
        <div class="max-w-7xl mx-auto px-4 flex justify-between">
            <div class="flex items-center space-x-4">
                <span><i class="fas fa-shipping-fast mr-2"></i> Free Shipping Over $100</span>
                <span><i class="fas fa-undo-alt mr-2"></i> 30 Days Return</span>
            </div>
            <div class="flex items-center space-x-4">
                <a href="#" class="hover:text-pink-400"><i class="fab fa-facebook"></i></a>
                <a href="#" class="hover:text-pink-400"><i class="fab fa-instagram"></i></a>
                <a href="#" class="hover:text-pink-400"><i class="fab fa-twitter"></i></a>
                <a href="#" class="hover:text-pink-400"><i class="fab fa-youtube"></i></a>
            </div>
        </div>
    </div>
    
    <!-- Navbar -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-20">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="text-3xl font-bold bg-gradient-to-r from-pink-500 to-purple-600 bg-clip-text text-transparent">
                    FashionStore
                </a>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-pink-500 font-medium">Home</a>
                    <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-pink-500 font-medium">Shop</a>
                    <a href="#" class="text-gray-700 hover:text-pink-500 font-medium">New Arrivals</a>
                    <a href="#" class="text-gray-700 hover:text-pink-500 font-medium">Sale</a>
                    <a href="#" class="text-gray-700 hover:text-pink-500 font-medium">Contact</a>
                </div>
                
                <!-- Right Icons -->
                <div class="flex items-center space-x-6">
                    <!-- Search -->
                    <button id="searchBtn" class="text-gray-700 hover:text-pink-500">
                        <i class="fas fa-search text-xl"></i>
                    </button>
                    
                    <!-- Cart -->
                    <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-pink-500">
                        <i class="fas fa-shopping-bag text-xl"></i>
                        <span class="absolute -top-2 -right-3 bg-pink-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center cart-count">
                            {{ Auth::check() ? Auth::user()->carts->sum('quantity') : 0 }}
                        </span>
                    </a>
                    
                    <!-- User Menu -->
                    @auth
                        <div class="relative group">
                            <button class="flex items-center space-x-2">
                                @if(Auth::user()->avatar)
                                    <img src="{{ Storage::url(Auth::user()->avatar) }}" class="w-8 h-8 rounded-full object-cover">
                                @else
                                    <div class="w-8 h-8 rounded-full bg-gradient-to-r from-pink-500 to-purple-600 flex items-center justify-center text-white">
                                        {{ substr(Auth::user()->name, 0, 1) }}
                                    </div>
                                @endif
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div class="absolute right-0 w-56 bg-white shadow-xl rounded-xl hidden group-hover:block mt-2 py-2">
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 hover:bg-gray-100">
                                    <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                                </a>
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 hover:bg-gray-100">
                                    <i class="fas fa-user mr-2"></i> My Profile
                                </a>
                                <a href="{{ route('orders.index') }}" class="block px-4 py-2 hover:bg-gray-100">
                                    <i class="fas fa-box mr-2"></i> My Orders
                                </a>
                                <a href="{{ route('wishlist') }}" class="block px-4 py-2 hover:bg-gray-100">
                                    <i class="fas fa-heart mr-2"></i> Wishlist
                                </a>
                                <hr class="my-2">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-pink-500 border-2 border-pink-500 rounded-lg hover:bg-pink-500 hover:text-white transition">
                            Login
                        </a>
                    @endauth
                    
                    <!-- Mobile Menu Button -->
                    <button id="mobileMenuBtn" class="md:hidden text-gray-700">
                        <i class="fas fa-bars text-2xl"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Search Modal -->
        <div id="searchModal" class="fixed inset-0 bg-black bg-opacity-90 z-50 hidden">
            <div class="flex items-center justify-center h-full px-4">
                <div class="w-full max-w-2xl">
                    <form action="{{ route('products.index') }}" method="GET">
                        <input type="text" name="search" placeholder="Search products..." 
                               class="w-full text-2xl p-4 bg-transparent border-b-2 border-white text-white outline-none"
                               autocomplete="off">
                    </form>
                    <button id="closeSearch" class="absolute top-8 right-8 text-white text-3xl">&times;</button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobileMenu" class="fixed inset-0 bg-white z-50 transform -translate-x-full transition-transform duration-300 md:hidden">
            <div class="p-6">
                <button id="closeMenu" class="absolute top-4 right-4 text-2xl">&times;</button>
                <div class="mt-12 space-y-4">
                    <a href="{{ route('home') }}" class="block py-3 text-gray-800 font-medium">Home</a>
                    <a href="{{ route('products.index') }}" class="block py-3 text-gray-800 font-medium">Shop</a>
                    <a href="#" class="block py-3 text-gray-800 font-medium">New Arrivals</a>
                    <a href="#" class="block py-3 text-gray-800 font-medium">Sale</a>
                    <a href="#" class="block py-3 text-gray-800 font-medium">Contact</a>
                </div>
            </div>
        </div>
    </nav>
    
    <main>
        @yield('content')
    </main>
    
    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-20">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4">Fashion<span class="text-pink-500">Store</span></h3>
                    <p class="text-gray-400 mb-4">Your premium destination for fashion and style since 2024.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-pink-500 transition">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-pink-500 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-gray-800 rounded-full flex items-center justify-center hover:bg-pink-500 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                    </div>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-pink-500">About Us</a></li>
                        <li><a href="#" class="hover:text-pink-500">Contact</a></li>
                        <li><a href="#" class="hover:text-pink-500">FAQs</a></li>
                        <li><a href="#" class="hover:text-pink-500">Size Guide</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Customer Service</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-pink-500">Shipping Info</a></li>
                        <li><a href="#" class="hover:text-pink-500">Returns</a></li>
                        <li><a href="#" class="hover:text-pink-500">Privacy Policy</a></li>
                        <li><a href="#" class="hover:text-pink-500">Terms & Conditions</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Newsletter</h4>
                    <p class="text-gray-400 mb-4">Subscribe for exclusive offers and updates</p>
                    <form class="flex">
                        <input type="email" placeholder="Your email" class="flex-1 px-4 py-2 rounded-l-lg text-gray-900">
                        <button class="bg-pink-500 px-4 py-2 rounded-r-lg hover:bg-pink-600">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 FashionStore. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        AOS.init();
        
        // Search modal
        const searchBtn = document.getElementById('searchBtn');
        const searchModal = document.getElementById('searchModal');
        const closeSearch = document.getElementById('closeSearch');
        
        searchBtn?.addEventListener('click', () => {
            searchModal.classList.remove('hidden');
        });
        
        closeSearch?.addEventListener('click', () => {
            searchModal.classList.add('hidden');
        });
        
        // Mobile menu
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const closeMenu = document.getElementById('closeMenu');
        
        mobileMenuBtn?.addEventListener('click', () => {
            mobileMenu.classList.remove('-translate-x-full');
        });
        
        closeMenu?.addEventListener('click', () => {
            mobileMenu.classList.add('-translate-x-full');
        });
        
        // Show loading
        function showLoading() {
            document.getElementById('loading').classList.add('active');
        }
        
        function hideLoading() {
            document.getElementById('loading').classList.remove('active');
        }
        
        // AJAX cart update
        function updateCart(id, quantity) {
            showLoading();
            fetch(`/cart/update/${id}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ quantity: quantity })
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    location.reload();
                }
                hideLoading();
            });
        }
        
        // Add to cart
        function addToCart(productId, quantity = 1, size = null, color = null) {
            showLoading();
            fetch('/cart/add', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    product_id: productId,
                    quantity: quantity,
                    size: size,
                    color: color
                })
            })
            .then(response => response.json())
            .then(data => {
                hideLoading();
                if(data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Added to Cart!',
                        text: data.message,
                        showConfirmButton: false,
                        timer: 1500
                    });
                    document.querySelector('.cart-count').textContent = data.cart_count;
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: data.message
                    });
                }
            });
        }
    </script>
    @stack('scripts')
</body>
</html>