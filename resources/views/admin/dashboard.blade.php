@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-description', 'Overview of your cosmetics store performance')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Products -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Products</p>
                <p class="text-3xl font-bold text-gray-900">{{ \App\Models\Product::count() }}</p>
                <p class="text-sm text-green-600 mt-1">
                    <i class="bi bi-arrow-up text-xs"></i>
                    +{{ \App\Models\Product::where('created_at', '>=', now()->subDays(30))->count() }} this month
                </p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                <i class="bi bi-box-seam text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Active Products -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Active Products</p>
                <p class="text-3xl font-bold text-gray-900">{{ \App\Models\Product::where('is_active', true)->count() }}</p>
                <p class="text-sm text-blue-600 mt-1">
                    <i class="bi bi-check-circle text-xs"></i>
                    {{ number_format((\App\Models\Product::where('is_active', true)->count() / max(\App\Models\Product::count(), 1)) * 100, 1) }}% active
                </p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <i class="bi bi-check-circle text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- Categories -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Categories</p>
                <p class="text-3xl font-bold text-gray-900">{{ \App\Models\Category::count() }}</p>
                <p class="text-sm text-indigo-600 mt-1">
                    <i class="bi bi-tags text-xs"></i>
                    Product categories
                </p>
            </div>
            <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center">
                <i class="bi bi-tags text-indigo-600 text-xl"></i>
            </div>
        </div>
    </div>

    <!-- WhatsApp Orders -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">WhatsApp Setup</p>
                <p class="text-3xl font-bold text-gray-900">
                    @if(\App\Models\Setting::get('whatsapp_number'))
                        <i class="bi bi-check-circle-fill text-green-500 text-2xl"></i>
                    @else
                        <i class="bi bi-exclamation-circle-fill text-orange-500 text-2xl"></i>
                    @endif
                </p>
                <p class="text-sm {{ \App\Models\Setting::get('whatsapp_number') ? 'text-green-600' : 'text-orange-600' }} mt-1">
                    @if(\App\Models\Setting::get('whatsapp_number'))
                        <i class="bi bi-whatsapp text-xs"></i>
                        Number configured
                    @else
                        <i class="bi bi-exclamation-triangle text-xs"></i>
                        Setup required
                    @endif
                </p>
            </div>
            <div class="w-12 h-12 {{ \App\Models\Setting::get('whatsapp_number') ? 'bg-green-100' : 'bg-orange-100' }} rounded-lg flex items-center justify-center">
                <i class="bi bi-whatsapp {{ \App\Models\Setting::get('whatsapp_number') ? 'text-green-600' : 'text-orange-600' }} text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    <!-- Quick Actions Card -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <a href="{{ route('admin.products.create') }}" 
                   class="flex items-center p-4 bg-purple-50 border border-purple-200 rounded-lg hover:bg-purple-100 transition-colors group">
                    <div class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-plus-lg text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 group-hover:text-purple-700">Add New Product</p>
                        <p class="text-sm text-gray-600">Create a new product listing</p>
                    </div>
                </a>

                <a href="{{ route('admin.settings.index') }}" 
                   class="flex items-center p-4 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors group">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-gear text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 group-hover:text-blue-700">Configure Settings</p>
                        <p class="text-sm text-gray-600">Setup WhatsApp and other settings</p>
                    </div>
                </a>

                <a href="{{ route('admin.products.index') }}" 
                   class="flex items-center p-4 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition-colors group">
                    <div class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-list-ul text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 group-hover:text-green-700">Manage Products</p>
                        <p class="text-sm text-gray-600">View and edit existing products</p>
                    </div>
                </a>

                <a href="{{ route('home') }}" target="_blank"
                   class="flex items-center p-4 bg-indigo-50 border border-indigo-200 rounded-lg hover:bg-indigo-100 transition-colors group">
                    <div class="w-10 h-10 bg-indigo-600 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-eye text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 group-hover:text-indigo-700">View Store</p>
                        <p class="text-sm text-gray-600">Preview your live store</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">System Status</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                        <span class="text-sm text-gray-600">Database</span>
                    </div>
                    <span class="text-sm font-medium text-green-600">Online</span>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-2 h-2 {{ \App\Models\Setting::get('whatsapp_number') ? 'bg-green-500' : 'bg-orange-500' }} rounded-full"></div>
                        <span class="text-sm text-gray-600">WhatsApp</span>
                    </div>
                    <span class="text-sm font-medium {{ \App\Models\Setting::get('whatsapp_number') ? 'text-green-600' : 'text-orange-600' }}">
                        {{ \App\Models\Setting::get('whatsapp_number') ? 'Configured' : 'Setup Required' }}
                    </span>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                        <span class="text-sm text-gray-600">Storage</span>
                    </div>
                    <span class="text-sm font-medium text-green-600">Available</span>
                </div>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                        <span class="text-sm text-gray-600">Cache</span>
                    </div>
                    <span class="text-sm font-medium text-blue-600">Active</span>
                </div>
            </div>
            
            <div class="mt-6 pt-4 border-t border-gray-200">
                <p class="text-xs text-gray-500 mb-2">Last updated</p>
                <p class="text-sm font-medium text-gray-900">{{ now()->format('M j, Y g:i A') }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Recent Products -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200">
    <div class="p-6 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-900">Recent Products</h3>
            <a href="{{ route('admin.products.index') }}" class="text-sm text-purple-600 hover:text-purple-700 font-medium">
                View all <i class="bi bi-arrow-right ml-1"></i>
            </a>
        </div>
    </div>
    
    <div class="p-6">
        @php
            $recentProducts = \App\Models\Product::with('category')->latest()->take(5)->get();
        @endphp
        
        @if($recentProducts->count() > 0)
            <div class="space-y-4">
                @foreach($recentProducts as $product)
                    <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                        @php
                            // Resolve product thumbnail from images[] (first image)
                            $thumb = null;
                            if (is_array($product->images) && count($product->images) > 0) {
                                $img = $product->images[0];
                                if (filter_var($img, FILTER_VALIDATE_URL)) {
                                    $thumb = $img;
                                } else {
                                    $img = ltrim($img, '/');
                                    if (str_starts_with($img, 'storage/')) {
                                        $thumb = asset($img);
                                    } else {
                                        $thumb = asset('img/products/' . $img);
                                    }
                                }
                            }
                        @endphp
                        @if($thumb)
                            <img src="{{ $thumb }}" alt="{{ $product->name }}" class="w-12 h-12 rounded-lg object-cover">
                        @else
                            <div class="w-12 h-12 bg-gray-300 rounded-lg flex items-center justify-center">
                                <i class="bi bi-image text-gray-500"></i>
                            </div>
                        @endif
                        
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ $product->name }}</p>
                            <p class="text-xs text-gray-500">{{ optional($product->category)->name ?? ($product->category ?: 'No Category') }}</p>
                        </div>
                        
                        <div class="text-right">
                            @if($product->price)
                                <p class="text-sm font-medium text-gray-900">TZS {{ number_format($product->price) }}</p>
                            @else
                                <p class="text-sm text-gray-500">Price on request</p>
                            @endif
                            <div class="flex items-center space-x-2 mt-1">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        </div>
                        
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('admin.products.edit', $product) }}" class="text-gray-400 hover:text-purple-600">
                                <i class="bi bi-pencil"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="bi bi-box-seam text-gray-400 text-2xl"></i>
                </div>
                <h4 class="text-lg font-medium text-gray-900 mb-2">No products yet</h4>
                <p class="text-gray-600 mb-4">Get started by adding your first product to the store.</p>
                <a href="{{ route('admin.products.create') }}" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                    <i class="bi bi-plus-lg mr-2"></i>
                    Add First Product
                </a>
            </div>
        @endif
    </div>
</div>
@endsection