@extends('layouts.app')

@section('title', 'Home - Cosmetics Premium Beauty Products')

@section('content')

        <!-- Hero Section -->
        <section class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                @php 
                    $mainBanner = $banners->get('main')?->first();
                    $sideBanner1 = $banners->get('side_1')?->first();
                    $sideBanner2 = $banners->get('side_2')?->first();
                @endphp

                <!-- Main Hero Banner -->
                @if($mainBanner)
                <div class="lg:col-span-2 rounded-2xl p-8 relative overflow-hidden" 
                     style="{{ $mainBanner->bg_type == 'solid' ? 'background-color: ' . ($mainBanner->bg_color_solid ?? '#FDF2F8') . ';' : '' }}"
                     class="{{ $mainBanner->bg_type == 'gradient' ? 'bg-linear-to-r ' . ($mainBanner->bg_color ?? 'from-pink-200 to-pink-300') : '' }}">
                    
                    <div class="relative z-10">
                        <h2 class="text-4xl font-bold mb-4" style="color: {{ $mainBanner->title_color ?? '#1F2937' }}">
                            {!! nl2br(e($mainBanner->title)) !!}
                        </h2>
                        <p class="mb-6" style="color: {{ $mainBanner->subtitle_color ?? '#4B5563' }}">
                            {{ $mainBanner->subtitle }}
                        </p>
                        @if($mainBanner->price)
                        <div class="flex items-center space-x-4 mb-6">
                            <span class="text-3xl font-bold text-purple-600">{{ $mainBanner->price }}</span>
                            @if($mainBanner->original_price)
                            <span class="text-lg text-gray-500 line-through">{{ $mainBanner->original_price }}</span>
                            @endif
                        </div>
                        @endif
                        <a href="{{ $mainBanner->button_link ?? '#' }}" 
                           class="inline-block px-8 py-3 rounded-lg hover:opacity-90 transition-all font-medium"
                           style="background-color: {{ $mainBanner->button_bg_color ?? '#9333EA' }}; color: {{ $mainBanner->button_text_color ?? '#FFFFFF' }};">
                            {{ $mainBanner->button_text ?? 'Shop Now' }}
                        </a>
                    </div>
                    <div class="absolute right-0 top-0 h-full w-1/2">
                        <img src="{{ $mainBanner->image_path }}"
                             alt="{{ $mainBanner->title }}" class="h-full w-full object-cover rounded-r-2xl">
                    </div>
                </div>
                @else
                <div class="lg:col-span-2 bg-linear-to-r from-pink-200 to-pink-300 rounded-2xl p-8 relative flex items-center justify-center">
                    <div class="text-gray-400 italic">Main Banner Not Configured</div>
                </div>
                @endif

                <!-- Side Banners -->
                <div class="space-y-6">
                    <!-- Compact Banner 1 -->
                    @if($sideBanner1)
                    <div class="rounded-2xl p-6 relative h-[calc(50%-0.75rem)] overflow-hidden"
                         style="{{ $sideBanner1->bg_type == 'solid' ? 'background-color: ' . ($sideBanner1->bg_color_solid ?? '#EFF6FF') . ';' : '' }}"
                         class="{{ $sideBanner1->bg_type == 'gradient' ? 'bg-linear-to-r ' . ($sideBanner1->bg_color ?? 'from-blue-100 to-blue-200') : '' }}">
                        
                        <div class="relative z-10">
                            <h3 class="text-xl font-bold mb-2" style="color: {{ $sideBanner1->title_color ?? '#1F2937' }}">
                                {!! nl2br(e($sideBanner1->title)) !!}
                            </h3>
                            <p class="text-sm mb-3" style="color: {{ $sideBanner1->subtitle_color ?? '#4B5563' }}">
                                {{ $sideBanner1->discount_tag ?? $sideBanner1->subtitle }}
                            </p>
                            <a href="{{ $sideBanner1->button_link ?? '#' }}" 
                               class="inline-block px-4 py-2 rounded text-sm hover:opacity-90 transition-all font-medium"
                               style="background-color: {{ $sideBanner1->button_bg_color ?? '#2563EB' }}; color: {{ $sideBanner1->button_text_color ?? '#FFFFFF' }};">
                                {{ $sideBanner1->button_text ?? 'Shop Now' }}
                            </a>
                        </div>
                        <img src="{{ $sideBanner1->image_path }}"
                             alt="{{ $sideBanner1->title }}" class="absolute right-4 top-4 w-16 h-16 object-cover rounded">
                    </div>
                    @else
                    <div class="bg-linear-to-r from-blue-100 to-blue-200 rounded-2xl p-6 relative h-[calc(50%-0.75rem)] flex items-center justify-center">
                        <div class="text-gray-400 italic text-sm">Side Banner 1 Not Configured</div>
                    </div>
                    @endif

                    <!-- Compact Banner 2 -->
                    @if($sideBanner2)
                    <div class="rounded-2xl p-6 relative h-[calc(50%-0.75rem)] overflow-hidden"
                         style="{{ $sideBanner2->bg_type == 'solid' ? 'background-color: ' . ($sideBanner2->bg_color_solid ?? '#F5F3FF') . ';' : '' }}"
                         class="{{ $sideBanner2->bg_type == 'gradient' ? 'bg-linear-to-r ' . ($sideBanner2->bg_color ?? 'from-purple-100 to-purple-200') : '' }}">
                        
                        <div class="relative z-10">
                            <h3 class="text-xl font-bold mb-2" style="color: {{ $sideBanner2->title_color ?? '#1F2937' }}">
                                {!! nl2br(e($sideBanner2->title)) !!}
                            </h3>
                            <p class="text-sm mb-3" style="color: {{ $sideBanner2->subtitle_color ?? '#4B5563' }}">
                                {{ $sideBanner2->discount_tag ?? $sideBanner2->subtitle }}
                            </p>
                            <a href="{{ $sideBanner2->button_link ?? '#' }}" 
                               class="inline-block px-4 py-2 rounded text-sm hover:opacity-90 transition-all font-medium"
                               style="background-color: {{ $sideBanner2->button_bg_color ?? '#9333EA' }}; color: {{ $sideBanner2->button_text_color ?? '#FFFFFF' }};">
                                {{ $sideBanner2->button_text ?? 'Explore' }}
                            </a>
                        </div>
                        <img src="{{ $sideBanner2->image_path }}"
                             alt="{{ $sideBanner2->title }}" class="absolute right-4 top-4 w-16 h-16 object-cover rounded">
                    </div>
                    @else
                    <div class="bg-linear-to-r from-purple-100 to-purple-200 rounded-2xl p-6 relative h-[calc(50%-0.75rem)] flex items-center justify-center">
                        <div class="text-gray-400 italic text-sm">Side Banner 2 Not Configured</div>
                    </div>
                    @endif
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
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Popular Categories</h2>
                <a href="{{ route('categories.index') }}" class="text-purple-600 hover:text-purple-700 font-medium flex items-center">
                    View All
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-4">
                @php
                    $colors = ['bg-pink-100', 'bg-purple-100', 'bg-blue-100', 'bg-green-100', 'bg-yellow-100', 'bg-red-100', 'bg-indigo-100', 'bg-orange-100'];
                @endphp
                @foreach($popularCategories as $index => $category)
                    <a href="{{ route('category.show', $category->slug) }}" class="text-center group">
                        <div class="{{ $colors[$index % count($colors)] }} rounded-full w-20 h-20 mx-auto mb-3 flex items-center justify-center transition-transform group-hover:scale-110">
                            @if($category->image)
                                <img src="{{ $category->image }}"
                                     alt="{{ $category->name }}" class="w-12 h-12 rounded-full object-cover">
                            @else
                                <span class="text-2xl">{{ $category->icon ?: '✨' }}</span>
                            @endif
                        </div>
                        <p class="text-sm font-medium text-gray-700 group-hover:text-purple-600">{{ $category->name }}</p>
                    </a>
                @endforeach
            </div>
        </section>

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
