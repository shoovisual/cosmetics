@extends('layouts.admin')

@section('title', 'Products')
@section('page-title', 'Product Management')
@section('page-description', 'Manage your cosmetics product catalog')

@section('content')
<!-- Header Actions -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6">
    <div class="flex items-center space-x-4">
        <div class="bg-white rounded-lg border border-gray-200 px-4 py-2">
            <div class="flex items-center space-x-2 text-sm text-gray-600">
                <i class="bi bi-box-seam"></i>
                <span>{{ $products->total() }} {{ Str::plural('product', $products->total()) }}</span>
            </div>
        </div>
        <div class="bg-white rounded-lg border border-gray-200 px-4 py-2">
            <div class="flex items-center space-x-2 text-sm text-gray-600">
                <i class="bi bi-check-circle text-green-500"></i>
                <span>{{ $products->where('is_active', true)->count() }} active</span>
            </div>
        </div>
    </div>
    
    <div class="mt-4 sm:mt-0 flex items-center space-x-3">
        <!-- Search -->
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <i class="bi bi-search text-gray-400"></i>
            </div>
            <input type="text" 
                   placeholder="Search products..." 
                   class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent text-sm"
                   id="searchInput">
        </div>
        
        <!-- Add Product Button -->
        <a href="{{ route('admin.products.create') }}" 
           class="inline-flex items-center px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors font-medium">
            <i class="bi bi-plus-lg mr-2"></i>
            Add Product
        </a>
    </div>
</div>

<!-- Products Table -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    @if($products->count() > 0)
        <!-- Table Header -->
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-medium text-gray-900">Products</h3>
                <div class="flex items-center space-x-2">
                    <button class="text-sm text-gray-500 hover:text-gray-700 flex items-center space-x-1">
                        <i class="bi bi-funnel"></i>
                        <span>Filter</span>
                    </button>
                    <button class="text-sm text-gray-500 hover:text-gray-700 flex items-center space-x-1">
                        <i class="bi bi-arrow-down-up"></i>
                        <span>Sort</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Table Content -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center space-x-1">
                                <span>Product</span>
                                <i class="bi bi-chevron-expand text-gray-400"></i>
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center space-x-1">
                                <span>Category</span>
                                <i class="bi bi-chevron-expand text-gray-400"></i>
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center space-x-1">
                                <span>Price</span>
                                <i class="bi bi-chevron-expand text-gray-400"></i>
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            <div class="flex items-center space-x-1">
                                <span>Status</span>
                                <i class="bi bi-chevron-expand text-gray-400"></i>
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Created
                        </th>
                        <th class="relative px-6 py-3">
                            <span class="sr-only">Actions</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($products as $product)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <!-- Product Info -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-4">
                                    @php
                                        $img = (is_array($product->images) && count($product->images) > 0) ? $product->images[0] : ($product->image_url ?? null);
                                        $imageSrc = null;
                                        if ($img) {
                                            if (filter_var($img, FILTER_VALIDATE_URL)) {
                                                $imageSrc = $img;
                                            } else {
                                                $img = ltrim($img, '/');
                                                if (str_starts_with($img, 'storage/')) {
                                                    $imageSrc = asset($img);
                                                } elseif (str_starts_with($img, 'img/')) {
                                                    $imageSrc = asset($img);
                                                } else {
                                                    $imageSrc = asset('img/products/' . $img);
                                                }
                                            }
                                        }
                                    @endphp
                                    @if($imageSrc)
                                        <img src="{{ $imageSrc }}" 
                                             alt="{{ $product->name }}" 
                                             class="w-12 h-12 rounded-lg object-cover border border-gray-200">
                                    @else
                                        <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center border border-gray-200">
                                            <i class="bi bi-image text-gray-400"></i>
                                        </div>
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $product->name }}</p>
                                        @if($product->description)
                                            <p class="text-sm text-gray-500 truncate">{{ Str::limit($product->description, 50) }}</p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- Category -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if(!empty($product->category))
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                        {{ $product->category }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        No Category
                                    </span>
                                @endif
                            </td>

                            <!-- Price -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($product->price)
                                    <div class="text-sm font-medium text-gray-900">TZS {{ number_format($product->price) }}</div>
                                @else
                                    <div class="text-sm text-gray-500 italic">Price on request</div>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($product->is_active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <div class="w-1.5 h-1.5 bg-green-400 rounded-full mr-1.5"></div>
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        <div class="w-1.5 h-1.5 bg-gray-400 rounded-full mr-1.5"></div>
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <!-- Created Date -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div class="flex flex-col">
                                    <span>{{ $product->created_at->format('M j, Y') }}</span>
                                    <span class="text-xs text-gray-400">{{ $product->created_at->format('g:i A') }}</span>
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-2">
                                    <a href="{{ route('product.show', ['slug' => $product->slug]) }}" 
                                       target="_blank"
                                       class="text-gray-400 hover:text-blue-600 transition-colors"
                                       title="View Product">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.products.edit', $product) }}" 
                                       class="text-gray-400 hover:text-purple-600 transition-colors"
                                       title="Edit Product">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" 
                                            class="text-gray-400 hover:text-red-600 transition-colors"
                                            title="Delete Product"
                                            onclick="confirmDelete('{{ $product->name }}', '{{ route('admin.products.destroy', $product) }}')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($products->hasPages())
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-700">
                        Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of {{ $products->total() }} results
                    </div>
                    <div class="flex items-center space-x-2">
                        {{ $products->links('pagination::tailwind') }}
                    </div>
                </div>
            </div>
        @endif
    @else
        <!-- Empty State -->
        <div class="text-center py-12">
            <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="bi bi-box-seam text-gray-400 text-3xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">No products found</h3>
            <p class="text-gray-600 mb-6">Get started by adding your first product to the catalog.</p>
            <a href="{{ route('admin.products.create') }}" 
               class="inline-flex items-center px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors font-medium">
                <i class="bi bi-plus-lg mr-2"></i>
                Add Your First Product
            </a>
        </div>
    @endif
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
        <div class="flex items-center mb-4">
            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-4">
                <i class="bi bi-exclamation-triangle text-red-600"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900">Delete Product</h3>
        </div>
        <p class="text-gray-600 mb-6">Are you sure you want to delete "<span id="productName"></span>"? This action cannot be undone.</p>
        <div class="flex justify-end space-x-3">
            <button type="button" 
                    onclick="closeDeleteModal()" 
                    class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                Cancel
            </button>
            <form id="deleteForm" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    Delete Product
                </button>
            </form>
        </div>
    </div>
</div>

<script>
// Search functionality
document.getElementById('searchInput').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');
    
    rows.forEach(row => {
        const productName = row.querySelector('td:first-child .text-gray-900').textContent.toLowerCase();
        const category = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
        
        if (productName.includes(searchTerm) || category.includes(searchTerm)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// Delete confirmation
function confirmDelete(productName, deleteUrl) {
    document.getElementById('productName').textContent = productName;
    document.getElementById('deleteForm').action = deleteUrl;
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteModal').classList.add('flex');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    document.getElementById('deleteModal').classList.remove('flex');
}

// Close modal on outside click
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});
</script>
@endsection