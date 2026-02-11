@extends('layouts.app')

@section('title', $category->name . ' - Cosmetics')

@section('content')
<div class="min-h-screen bg-gray-100">
    <!-- Category Header -->
    <div class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-8">
            <!-- Breadcrumb -->
            <nav class="text-sm text-gray-600 mb-4">
                <ol class="flex items-center space-x-2">
                    <li><a href="{{ route('home') }}" class="hover:text-purple-600">Home</a></li>
                    <li><span class="mx-2">/</span></li>
                    <li><a href="{{ route('categories.index') }}" class="hover:text-purple-600">Categories</a></li>
                    <li><span class="mx-2">/</span></li>
                    <li class="text-gray-900 font-medium">{{ $category->name }}</li>
                </ol>
            </nav>

            <!-- Category Info -->
            <div class="flex items-start space-x-6">
                @if($category->image)
                    <div class="shrink-0 w-20 h-20 rounded-lg overflow-hidden bg-linear-to-br from-purple-100 to-pink-100">
                        <img src="{{ $category->image }}"
                             alt="{{ $category->name }}"
                             class="w-full h-full object-cover">
                    </div>
                @endif

                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-2">
                        <h1 class="text-3xl font-bold text-gray-900">{{ $category->name }}</h1>
                        @if($category->icon)
                            <span class="text-2xl">{{ $category->icon }}</span>
                        @endif
                    </div>

                    @if($category->description)
                        <p class="text-gray-600 mb-4">{{ $category->description }}</p>
                    @endif

                    <div class="flex items-center space-x-4 text-sm text-gray-500">
                        <span>{{ $products->total() }} {{ Str::plural('product', $products->total()) }}</span>
                        <span>•</span>
                        <span>Updated {{ $category->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Sorting -->
    <div class="bg-white border-b">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">Showing {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} of {{ $products->total() }} products</span>
                </div>

                <div class="flex items-center space-x-4">
                    <!-- Sort Dropdown -->
                    <select class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-purple-500">
                        <option>Sort by: Featured</option>
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                        <option>Newest First</option>
                        <option>Best Selling</option>
                    </select>

                    <!-- View Toggle -->
                    <div class="flex border border-gray-300 rounded-lg overflow-hidden">
                        <button class="px-3 py-2 bg-purple-600 text-white">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path>
                            </svg>
                        </button>
                        <button class="px-3 py-2 text-gray-600 hover:bg-gray-50">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    <div class="container mx-auto px-4 py-8">
        @if($products->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-6">
                @foreach($products as $product)
                    <x-product-card :product="$product"
                                    :card-class="'bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow p-4'"
                                    :image-height="'h-40'" />
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12">
                {{ $products->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <div class="text-gray-400 mb-4">
                    <svg class="w-20 h-20 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-semibold text-gray-900 mb-2">No Products Found</h3>
                <p class="text-gray-600 mb-6">We're working on adding products to this category. Check back soon!</p>
                <a href="{{ route('categories.index') }}"
                   class="inline-flex items-center bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition-colors">
                    Browse Other Categories
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        @endif
    </div>

    <!-- Related Categories -->
    @if($relatedCategories->count() > 0)
        <div class="bg-white py-12">
            <div class="container mx-auto px-4">
                <h2 class="text-2xl font-bold text-gray-900 mb-8">Explore Related Categories</h2>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                    @foreach($relatedCategories as $relatedCategory)
                        <a href="{{ route('category.show', $relatedCategory->slug) }}"
                           class="group text-center">
                            <div class="bg-gradient-to-br from-purple-100 to-pink-100 rounded-lg p-6 mb-3 group-hover:shadow-md transition-shadow">
                                @if($relatedCategory->image)
                                    <img src="{{ $relatedCategory->image }}"
                                         alt="{{ $relatedCategory->name }}"
                                         class="w-12 h-12 mx-auto rounded-full object-cover">
                                @else
                                    <span class="text-3xl">{{ $relatedCategory->icon ?? '🛍️' }}</span>
                                @endif
                            </div>
                            <h3 class="font-medium text-gray-900 group-hover:text-purple-600 transition-colors">
                                {{ $relatedCategory->name }}
                            </h3>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
