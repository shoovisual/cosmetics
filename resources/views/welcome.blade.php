@extends('layouts.app')

@section('title', 'Home - Cosmetics Premium Beauty Products')

@section('content')

        <!-- Hero Section -->
        <section class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Hero Banner -->
                <div class="lg:col-span-2 bg-linear-to-r from-pink-200 to-pink-300 rounded-2xl p-8 relative overflow-hidden">
                    <div class="relative z-10">
                        <h2 class="text-4xl font-bold text-gray-800 mb-4">Shop Best Skin Kit<br>Collection</h2>
                        <p class="text-gray-600 mb-6">Discover our premium skincare products for radiant, healthy skin</p>
                        <div class="flex items-center space-x-4 mb-6">
                            <span class="text-3xl font-bold text-purple-600">TZS 39,000</span>
                <span class="text-lg text-gray-500 line-through">TZS 59,000</span>
                        </div>
                        <button class="bg-purple-600 text-white px-8 py-3 rounded-lg hover:bg-purple-700 transition-colors">
                            Shop Now
                        </button>
                    </div>
                    <div class="absolute right-0 top-0 h-full w-1/2">
                        <img src="https://via.placeholder.com/400x300/FFB6C1/FFFFFF?text=Skincare+Model"
                             alt="Skincare Model" class="h-full w-full object-cover rounded-r-2xl">
                    </div>
                </div>

                <!-- Side Banners -->
                <div class="space-y-6">
                    <!-- Compact Banner 1 -->
                    <div class="bg-linear-to-r from-blue-100 to-blue-200 rounded-2xl p-6 relative">
                        <div class="relative z-10">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Anti-Aging<br>Serum</h3>
                            <p class="text-sm text-gray-600 mb-3">25% OFF</p>
                            <button class="bg-blue-600 text-white px-4 py-2 rounded text-sm hover:bg-blue-700">
                                Shop Now
                            </button>
                        </div>
                        <img src="https://via.placeholder.com/120x120/87CEEB/FFFFFF?text=Serum"
                             alt="Serum" class="absolute right-4 top-4 w-16 h-16 object-cover rounded">
                    </div>

                    <!-- Compact Banner 2 -->
                    <div class="bg-linear-to-r from-purple-100 to-purple-200 rounded-2xl p-6 relative">
                        <div class="relative z-10">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">Foundation<br>Collection</h3>
                            <p class="text-sm text-gray-600 mb-3">New Arrivals</p>
                            <button class="bg-purple-600 text-white px-4 py-2 rounded text-sm hover:bg-purple-700">
                                Explore
                            </button>
                        </div>
                        <img src="https://via.placeholder.com/120x120/DDA0DD/FFFFFF?text=Foundation"
                             alt="Foundation" class="absolute right-4 top-4 w-16 h-16 object-cover rounded">
                    </div>
                </div>
            </div>
        </section>

        <!-- This Week's Top Selling -->
        <section class="container mx-auto px-4 py-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">This Week's Top Selling</h2>
                <a href="#" class="text-purple-600 hover:text-purple-700">View All →</a>
            </div>

            <div class="weekly-deal-slider gap-4">
                @foreach($topSellingProducts as $product)
                <div class="mx-2">
                    <x-product-card :product="$product" :card-class="'bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow p-3 mx-2'" :image-height="'h-32'" />
                </div>
                @endforeach
            </div>
        </section>

        <!-- Popular Categories -->
        <section class="container mx-auto px-4 py-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Popular Categories</h2>

            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-4">
                <!-- Category 1 -->
                <div class="text-center">
                    <div class="bg-pink-100 rounded-full w-20 h-20 mx-auto mb-3 flex items-center justify-center">
                        <img src="https://via.placeholder.com/60x60/FFB6C1/FFFFFF?text=Face"
                             alt="Face Care" class="w-12 h-12 rounded-full">
                    </div>
                    <p class="text-sm font-medium text-gray-700">Face Care</p>
                </div>

                <!-- Category 2 -->
                <div class="text-center">
                    <div class="bg-purple-100 rounded-full w-20 h-20 mx-auto mb-3 flex items-center justify-center">
                        <img src="https://via.placeholder.com/60x60/DDA0DD/FFFFFF?text=Lips"
                             alt="Lip Care" class="w-12 h-12 rounded-full">
                    </div>
                    <p class="text-sm font-medium text-gray-700">Lip Care</p>
                </div>

                <!-- Category 3 -->
                <div class="text-center">
                    <div class="bg-blue-100 rounded-full w-20 h-20 mx-auto mb-3 flex items-center justify-center">
                        <img src="https://via.placeholder.com/60x60/87CEEB/FFFFFF?text=Eyes"
                             alt="Eye Care" class="w-12 h-12 rounded-full">
                    </div>
                    <p class="text-sm font-medium text-gray-700">Eye Care</p>
                </div>

                <!-- Category 4 -->
                <div class="text-center">
                    <div class="bg-green-100 rounded-full w-20 h-20 mx-auto mb-3 flex items-center justify-center">
                        <img src="https://via.placeholder.com/60x60/98FB98/FFFFFF?text=Body"
                             alt="Body Care" class="w-12 h-12 rounded-full">
                    </div>
                    <p class="text-sm font-medium text-gray-700">Body Care</p>
                </div>

                <!-- Category 5 -->
                <div class="text-center">
                    <div class="bg-yellow-100 rounded-full w-20 h-20 mx-auto mb-3 flex items-center justify-center">
                        <img src="https://via.placeholder.com/60x60/F0E68C/FFFFFF?text=Hair"
                             alt="Hair Care" class="w-12 h-12 rounded-full">
                    </div>
                    <p class="text-sm font-medium text-gray-700">Hair Care</p>
                </div>

                <!-- Category 6 -->
                <div class="text-center">
                    <div class="bg-red-100 rounded-full w-20 h-20 mx-auto mb-3 flex items-center justify-center">
                        <img src="https://via.placeholder.com/60x60/FFB6C1/FFFFFF?text=Nails"
                             alt="Nail Care" class="w-12 h-12 rounded-full">
                    </div>
                    <p class="text-sm font-medium text-gray-700">Nail Care</p>
                </div>

                <!-- Category 7 -->
                <div class="text-center">
                    <div class="bg-indigo-100 rounded-full w-20 h-20 mx-auto mb-3 flex items-center justify-center">
                        <img src="https://via.placeholder.com/60x60/9370DB/FFFFFF?text=Fragrance"
                             alt="Fragrance" class="w-12 h-12 rounded-full">
                    </div>
                    <p class="text-sm font-medium text-gray-700">Fragrance</p>
                </div>

                <!-- Category 8 -->
                <div class="text-center">
                    <div class="bg-orange-100 rounded-full w-20 h-20 mx-auto mb-3 flex items-center justify-center">
                        <img src="https://via.placeholder.com/60x60/FFA500/FFFFFF?text=Tools"
                             alt="Beauty Tools" class="w-12 h-12 rounded-full">
                    </div>
                    <p class="text-sm font-medium text-gray-700">Beauty Tools</p>
                </div>
            </div>
        </section>

        @php
            $productSlides = [
                [
                    'gradient' => 'from-pink-100 to-pink-200',
                    'badge' => 'Beauty Bonanza Sale',
                    'badge_color' => 'text-pink-600',
                    'title' => 'Starting from<br>TZS 39,000',
                    'description' => 'Discover amazing deals on premium skincare products',
                    'button_color' => 'blue',
                    'button_text' => 'Shop Now',
                    'image' => 'https://via.placeholder.com/400x300/FFB6C1/FFFFFF?text=Beauty+Products',
                    'image_alt' => 'Beauty Products'
                ],
                [
                    'gradient' => 'from-purple-100 to-purple-200',
                    'badge' => 'Limited Beauty Offer',
                    'badge_color' => 'text-purple-600',
                    'title' => 'Best Offer<br>15% OFF',
                    'description' => 'Premium makeup collection at unbeatable prices',
                    'button_color' => 'purple',
                    'button_text' => 'Shop Now',
                    'image' => 'https://via.placeholder.com/400x300/DDA0DD/FFFFFF?text=Makeup+Collection',
                    'image_alt' => 'Makeup Collection'
                ],
                [
                    'gradient' => 'from-blue-100 to-blue-200',
                    'badge' => 'Beauty Deals Inside',
                    'badge_color' => 'text-blue-600',
                    'title' => 'Weekend Sale<br>10% OFF',
                    'description' => 'Exclusive weekend offers on all beauty essentials',
                    'button_color' => 'blue',
                    'button_text' => 'Shop Now',
                    'image' => 'https://via.placeholder.com/400x300/87CEEB/FFFFFF?text=Beauty+Essentials',
                    'image_alt' => 'Beauty Essentials'
                ],
                [
                    'gradient' => 'from-green-100 to-green-200',
                    'badge' => 'Glam at Discount',
                    'badge_color' => 'text-green-600',
                    'title' => 'New Offers<br>12% OFF',
                    'description' => 'Get glamorous with our discounted beauty products',
                    'button_color' => 'blue',
                    'button_text' => 'Shop Now',
                    'image' => 'https://via.placeholder.com/400x300/98FB98/FFFFFF?text=Glam+Products',
                    'image_alt' => 'Glam Products'
                ],
                [
                    'gradient' => 'from-orange-100 to-orange-200',
                    'badge' => 'Glow More, Pay Less',
                    'badge_color' => 'text-orange-600',
                    'title' => 'Weekend Sale!<br>20% OFF',
                    'description' => 'Achieve that perfect glow with our premium products',
                    'button_color' => 'orange',
                    'button_text' => 'Shop Now',
                    'image' => 'https://via.placeholder.com/400x300/FFA500/FFFFFF?text=Glow+Products',
                    'image_alt' => 'Glow Products'
                ]
            ];
        @endphp

        <!-- Products Banner Slider Component -->
        <x-product-slider :slides="$productSlides" :autoplay="true" :autoplay-speed="4000" />

        <!-- Featured Products -->
        <section class="container mx-auto px-4 py-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Featured Products</h2>
                <a href="#" class="text-purple-600 hover:text-purple-700">View All →</a>
            </div>

            <div class="weekly-deal-slider gap-4">
                @foreach($featuredProducts as $product)
                <div class="mx-2">
                    <x-product-card :product="$product" :card-class="'bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow mx-2 p-3'" :image-height="'h-32'" />
                </div>
                @endforeach
            </div>
        </section>





@endsection
