@extends('layouts.admin')

@section('title', 'Edit Product')
@section('page-title', 'Edit Product')
@section('page-description', 'Update product information and settings')

@section('content')
<!-- Breadcrumb -->
<nav class="flex mb-6" aria-label="Breadcrumb">
    <ol class="inline-flex items-center space-x-1 md:space-x-3">
        <li class="inline-flex items-center">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-purple-600">
                <i class="bi bi-house mr-2"></i>
                Dashboard
            </a>
        </li>
        <li>
            <div class="flex items-center">
                <i class="bi bi-chevron-right text-gray-400"></i>
                <a href="{{ route('admin.products.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-purple-600 md:ml-2">Products</a>
            </div>
        </li>
        <li aria-current="page">
            <div class="flex items-center">
                <i class="bi bi-chevron-right text-gray-400"></i>
                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Edit Product</span>
            </div>
        </li>
    </ol>
</nav>

<div class="w-full">
    <!-- Header Actions -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Product</h1>
            <p class="text-gray-600 mt-1">Update {{ $product->name }} information</p>
        </div>
        <div class="flex items-center space-x-3">
            <a href="{{ route('product.show', ['slug' => $product->slug]) }}"
               target="_blank"
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                <i class="bi bi-eye mr-2"></i>
                Preview Product
            </a>
            <a href="{{ route('admin.products.index') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                <i class="bi bi-arrow-left mr-2"></i>
                Back to Products
            </a>
        </div>
    </div>

    <!-- Error Messages -->
    @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <i class="bi bi-exclamation-triangle text-red-400 text-xl"></i>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Please fix the following errors:</h3>
                    <ul class="mt-2 text-sm text-red-700 list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product) }}" method="POST" class="space-y-8" id="productForm" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Basic Information Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Basic Information</h3>
                <p class="text-sm text-gray-600 mt-1">Essential product details</p>
            </div>

            <div class="p-6 space-y-6">
                <!-- Product Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Product Name <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="name"
                           id="name"
                           value="{{ old('name', $product->name) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-colors @error('name') border-red-300 @enderror"
                           placeholder="Enter product name"
                           required>
                    @error('name')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="bi bi-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Product Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Description <span class="text-red-500">*</span>
                    </label>
                    <textarea name="description"
                              id="description"
                              rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-colors resize-none @error('description') border-red-300 @enderror"
                              placeholder="Describe your product features, benefits, and usage..."
                              required>{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="bi bi-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                    <p class="mt-2 text-sm text-gray-500">
                        <span id="charCount">{{ strlen($product->description) }}</span> characters
                    </p>
                </div>
            </div>
        </div>

        <!-- Category & Pricing Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Category & Pricing</h3>
                <p class="text-sm text-gray-600 mt-1">Product classification and pricing information</p>
            </div>

            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Category -->
                    <div>
                        <label for="category" class="block text-sm font-medium text-gray-700 mb-2">
                            Category <span class="text-red-500">*</span>
                        </label>
                        <select name="category"
                                id="category"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-colors @error('category') border-red-300 @enderror"
                                required>
                            <option value="">Select a category</option>
                            <option value="skincare" {{ old('category', $product->category) == 'skincare' ? 'selected' : '' }}>Skincare</option>
                            <option value="makeup" {{ old('category', $product->category) == 'makeup' ? 'selected' : '' }}>Makeup</option>
                            <option value="fragrance" {{ old('category', $product->category) == 'fragrance' ? 'selected' : '' }}>Fragrance</option>
                            <option value="haircare" {{ old('category', $product->category) == 'haircare' ? 'selected' : '' }}>Hair Care</option>
                            <option value="bodycare" {{ old('category', $product->category) == 'bodycare' ? 'selected' : '' }}>Body Care</option>
                            <option value="tools" {{ old('category', $product->category) == 'tools' ? 'selected' : '' }}>Beauty Tools</option>
                        </select>
                        @error('category')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="bi bi-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Price -->
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                            Price (Optional)
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 text-sm">TSh</span>
                            </div>
                            <input type="number"
                                   name="price"
                                   id="price"
                                   value="{{ old('price', $product->price) }}"
                                   class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-colors @error('price') border-red-300 @enderror"
                                   placeholder="0.00"
                                   step="0.01"
                                   min="0">
                        </div>
                        @error('price')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="bi bi-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="mt-2 text-sm text-gray-500">Leave empty if price varies or contact for pricing</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Media & Visibility Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Media & Visibility</h3>
                <p class="text-sm text-gray-600 mt-1">Product images and availability settings</p>
            </div>

            <div class="p-6 space-y-6">
                <!-- Product Images Upload -->
                <div>
                    <label for="images" class="block text-sm font-medium text-gray-700 mb-2">
                        Product Images
                    </label>
                    <input type="file"
                           name="images[]"
                           id="images"
                           accept="image/*"
                           multiple
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-colors @error('images') border-red-300 @enderror @error('images.*') border-red-300 @enderror">
                    @error('images')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="bi bi-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                    @error('images.*')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="bi bi-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                    <p class="mt-2 text-sm text-gray-500">Upload additional images; existing images are shown below.</p>

                    <!-- Existing Images -->
                    @php
                        $existingImages = is_array($product->images) ? $product->images : [];
                        $resolveImg = function($img) {
                            if (empty($img)) return null;
                            if (filter_var($img, FILTER_VALIDATE_URL)) return $img;
                            $img = ltrim($img, '/');
                            if (str_starts_with($img, 'storage/')) return asset($img);
                            if (str_starts_with($img, 'img/')) return asset($img);
                            return asset('img/products/' . $img);
                        };
                    @endphp
                    @if(count($existingImages) > 0)
                        <div class="mt-3">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Existing Images</label>
                            <p class="text-xs text-gray-500 mb-2">Click Remove to delete; files under <code>/storage</code> will be removed.</p>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3" id="existingImagesGrid">
                                @foreach($existingImages as $img)
                                    @php $src = $resolveImg($img); @endphp
                                    <div class="relative group" data-image="{{ $img }}">
                                        <div class="w-24 h-24 border border-gray-300 rounded-lg overflow-hidden">
                                            @if($src)
                                                <img src="{{ $src }}" alt="Existing image" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full bg-gray-100 flex items-center justify-center">
                                                    <i class="bi bi-image text-gray-400"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <button type="button"
                                                class="mt-1 inline-flex items-center px-2 py-1 text-xs bg-red-100 text-red-700 rounded hover:bg-red-200 remove-image-btn"
                                                data-image="{{ $img }}">
                                            <i class="bi bi-trash mr-1"></i>
                                            Remove
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- New Uploads Preview -->
                    <div id="imagesPreview" class="hidden mt-3">
                        <label class="block text-sm font-medium text-gray-700 mb-2">New Uploads Preview</label>
                        <div id="previewGrid" class="grid grid-cols-2 sm:grid-cols-4 gap-3"></div>
                        <button type="button" id="clearNewUploads" class="mt-2 inline-flex items-center px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded hover:bg-gray-200">
                            <i class="bi bi-trash mr-1"></i>
                            Clear new uploads
                        </button>
                    </div>
                </div>

                <!-- Active Status -->
                <div>
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <label for="is_active" class="text-sm font-medium text-gray-700">Product Status</label>
                            <p class="text-sm text-gray-600">Make this product visible to customers</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox"
                                   name="is_active"
                                   id="is_active"
                                   value="1"
                                   {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                                   class="sr-only peer">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600"></div>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex items-center justify-between pt-6">
            <div class="flex items-center space-x-4">
                <button type="button"
                        id="resetForm"
                        class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                    <i class="bi bi-arrow-clockwise mr-2"></i>
                    Reset Changes
                </button>

                <a href="{{ route('admin.products.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors">
                    <i class="bi bi-x-lg mr-2"></i>
                    Cancel
                </a>
            </div>

            <button type="submit"
                    class="inline-flex items-center px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors font-medium">
                <i class="bi bi-check-lg mr-2"></i>
                Update Product
            </button>
        </div>
    </form>
</div>

<script>
// Character counter for description
document.getElementById('description').addEventListener('input', function(e) {
    document.getElementById('charCount').textContent = e.target.value.length;

    // Auto-resize textarea
    e.target.style.height = 'auto';
    e.target.style.height = e.target.scrollHeight + 'px';
});

// New uploads preview (multiple file upload)
document.getElementById('images').addEventListener('change', function(e) {
    const files = Array.from(e.target.files || []);
    const container = document.getElementById('imagesPreview');
    const grid = document.getElementById('previewGrid');
    grid.innerHTML = '';
    if (files.length > 0) {
        container.classList.remove('hidden');
        files.forEach(file => {
            const reader = new FileReader();
            reader.onload = function(evt) {
                const wrapper = document.createElement('div');
                wrapper.className = 'w-24 h-24 border border-gray-300 rounded-lg overflow-hidden';
                const img = document.createElement('img');
                img.src = evt.target.result;
                img.alt = 'Preview';
                img.className = 'w-full h-full object-cover';
                wrapper.appendChild(img);
                grid.appendChild(wrapper);
            };
            reader.readAsDataURL(file);
        });
    } else {
        container.classList.add('hidden');
    }
});

// Clear new uploads
document.getElementById('clearNewUploads').addEventListener('click', function() {
    const input = document.getElementById('images');
    input.value = '';
    const container = document.getElementById('imagesPreview');
    const grid = document.getElementById('previewGrid');
    grid.innerHTML = '';
    container.classList.add('hidden');
});

// Remove existing images via buttons (adds hidden inputs and updates UI)
(function() {
    const form = document.getElementById('productForm');
    const grid = document.getElementById('existingImagesGrid');
    if (!form || !grid) return;

    grid.addEventListener('click', function(e) {
        const btn = e.target.closest('.remove-image-btn');
        if (!btn) return;
        const image = btn.getAttribute('data-image');
        if (!image) return;

        // Avoid duplicate hidden inputs for the same image
        const selector = 'input[type="hidden"][name="remove_images[]"][value="' + image.replace(/"/g, '\\"') + '"]';
        const existingHidden = form.querySelector(selector);
        if (!existingHidden) {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'remove_images[]';
            hidden.value = image;
            form.appendChild(hidden);
        }

        // Remove the card from the UI
        const card = btn.closest('[data-image]');
        if (card) card.remove();
    });
})();

// Form reset functionality
document.getElementById('resetForm').addEventListener('click', function() {
    if (confirm('Are you sure you want to reset all changes? This will restore the original product data.')) {
        document.getElementById('productForm').reset();
        document.getElementById('imagesPreview').classList.add('hidden');
        document.getElementById('charCount').textContent = '0';

        // Reset image preview if there was an original image
        document.getElementById('charCount').textContent = '{{ strlen($product->description) }}';
    }
});

// Form submission feedback
document.getElementById('productForm').addEventListener('submit', function(e) {
    const submitBtn = document.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;

    submitBtn.innerHTML = '<i class="bi bi-hourglass-split mr-2 animate-spin"></i>Updating Product...';
    submitBtn.disabled = true;

    // Re-enable button after 5 seconds in case of error
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 5000);
});

// (Removed URL validation; using file uploads instead)

// Auto-resize description textarea on page load
document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.getElementById('description');
    textarea.style.height = 'auto';
    textarea.style.height = textarea.scrollHeight + 'px';
});
</script>
@endsection
