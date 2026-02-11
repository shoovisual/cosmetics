<!-- Header -->
<header class="bg-white shadow-sm">
    <!-- Top Bar -->
    <div class="bg-purple-600 text-white py-3">
        <div class="container mx-auto px-4 flex justify-between items-center text-sm">
            <div class="flex items-center space-x-4">
                <span>+255 754 123 456</span>
                <span>info@moscosmetics.co.tz</span>
            </div>
            <div class="flex items-center space-x-4">
                <span class="text-white/50">Free shipping on orders over TZS 50,000</span>
                <div class="flex space-x-2">
                    <span>Career</span>
                    <span>|</span>
                    <span>Contact Us</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <div class="container mx-auto px-4 py-4">
        <!-- Top row: logo + actions + mobile toggle -->
        <div class="flex items-center justify-between">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ url('/') }}" class="text-2xl font-bold text-purple-600">
                <img src="{{ asset('img/logo-vertical.svg') }}" width="120px" alt="mosco cosmetics logo"></a>
            </div>

            <!-- Search Bar: full width on mobile, centered on desktop -->
            <div class="mt-4 md:mt-6 md:flex md:items-center">
                <div class="w-full md:flex-1 md:max-w-2xl md:mx-auto">
                    <form action="#" method="GET" class="relative" autocomplete="off">
                        <input id="navbar-search" type="text" name="search" placeholder="Search for products..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 placeholder:text-gray-400">
                        <button type="submit" class="absolute right-3 top-1/2 transform -translate-y-1/2  text-gray-400 hover:text-gray-600 px-3 text-xl py-1 rounded  transition-colors">
                            <i class="bi bi-search"></i>
                        </button>

                        <!-- Live Search Results -->
                        <div id="navbar-search-results" class="absolute left-0 right-0 mt-2 bg-white border border-gray-200 rounded-lg shadow-lg z-50 hidden">
                            <div class="p-3 text-sm text-gray-500">Start typing to search products…</div>
                            <ul class="divide-y divide-gray-100 max-h-96 overflow-auto"></ul>
                            <div class="p-3 text-sm text-gray-500 hidden" data-empty>Nothing found</div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Right: actions + mobile toggle -->
            <div class="flex items-center space-x-6">
                <!-- Cart -->
                <a href="{{ route('checkout.index') }}" class="flex items-center space-x-1 relative hover:text-purple-600 text-2xl transition-colors" aria-label="Cart">
                    <i class="bi bi-cart"></i>
                    <span id="cart-count" class="absolute -top-2 -right-2 bg-purple-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                        {{ is_array(session('cart')) ? count(session('cart')) : 0 }}
                    </span>
                </a>

                <!-- Wishlist -->
                <a href="#" class="flex items-center space-x-1 relative hover:text-purple-600 text-2xl transition-colors" aria-label="Wishlist">
                    <i class="bi bi-heart"></i>
                    <span class="absolute -top-2 -right-2 bg-purple-600 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">3</span>
                </a>

                <!-- Mobile menu toggle -->
                <button id="navbar-toggle" class="md:hidden inline-flex items-center justify-center text-3xl text-gray-700 hover:text-purple-600 focus:outline-none" aria-label="Toggle menu">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>



        <!-- Desktop Navigation -->
        <nav class="mt-4 border-t pt-4 hidden md:block">
            <ul class="flex space-x-8 text-gray-700">
                <li><a href="{{ url('/') }}" class="hover:text-purple-600 font-medium {{ request()->is('/') ? 'text-purple-600' : '' }}">Home</a></li>
                <li><a href="{{ route('products.all') }}" class="hover:text-purple-600 font-medium {{ request()->is('products') ? 'text-purple-600' : '' }}">All Products</a></li>

                @if(isset($navbarCategories) && $navbarCategories->count() > 0)
                    @foreach($navbarCategories as $category)
                        <li>
                            <a href="{{ route('category.show', $category->slug) }}"
                               class="hover:text-purple-600 {{ request()->is('category/' . $category->slug) ? 'text-purple-600' : '' }}">
                                {{ $category->name }}
                            </a>
                        </li>
                    @endforeach
                @endif

                <li><a href="#" class="hover:text-purple-600 text-red-600 font-medium">Sale</a></li>
            </ul>
        </nav>

        <!-- Mobile Navigation -->
        <div id="mobile-menu" class="md:hidden border-t pt-4 hidden">
            <ul class="space-y-3 text-gray-700">
                <li><a href="{{ url('/') }}" class="block hover:text-purple-600 font-medium {{ request()->is('/') ? 'text-purple-600' : '' }}">Home</a></li>
                <li><a href="{{ route('products.all') }}" class="block hover:text-purple-600 font-medium {{ request()->is('products') ? 'text-purple-600' : '' }}">All Products</a></li>

                @if(isset($navbarCategories) && $navbarCategories->count() > 0)
                    @foreach($navbarCategories as $category)
                        <li>
                            <a href="{{ route('category.show', $category->slug) }}"
                               class="block hover:text-purple-600 {{ request()->is('category/' . $category->slug) ? 'text-purple-600' : '' }}">
                                {{ $category->name }}
                            </a>
                        </li>
                    @endforeach
                @endif

                <li><a href="#" class="block hover:text-purple-600 text-red-600 font-medium">Sale</a></li>
            </ul>
        </div>
    </div>
</header>
