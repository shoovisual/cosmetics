@extends('layouts.admin')

@section('title', 'Add Product')
@section('page-title', 'Add New Product')
@section('page-description', 'Create a new product for your cosmetics catalog')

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
                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Add Product</span>
            </div>
        </li>
    </ol>
</nav>

<div class="w-full">
    <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-8" enctype="multipart/form-data">
        @csrf

        <!-- Basic Information Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Basic Information</h3>
                <p class="text-sm text-gray-600 mt-1">Essential details about your product</p>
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
                           value="{{ old('name') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-colors @error('name') border-red-300 @enderror"
                           placeholder="Enter product name..."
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
                        Description
                    </label>
                    <textarea name="description"
                              id="description"
                              rows="4"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-colors @error('description') border-red-300 @enderror"
                              placeholder="Describe your product features, benefits, and usage...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="bi bi-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror
                    <p class="mt-2 text-sm text-gray-500">Provide a detailed description to help customers understand your product.</p>
                </div>
            </div>
        </div>

        <!-- Category & Pricing Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Category & Pricing</h3>
                <p class="text-sm text-gray-600 mt-1">Organize and price your product</p>
            </div>

            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Category -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                            Category <span class="text-red-500">*</span>
                        </label>
                        <select name="category_id"
                                id="category_id"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-colors @error('category_id') border-red-300 @enderror"
                                required>
                            <option value="">Select a category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="bi bi-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Price -->
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                            Price (TZS)
                            <span class="text-gray-500 font-normal">- Optional</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <span class="text-gray-500 text-sm">TZS</span>
                            </div>
                            <input type="number"
                                   name="price"
                                   id="price"
                                   value="{{ old('price') }}"
                                   class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-colors @error('price') border-red-300 @enderror"
                                   placeholder="0"
                                   min="0"
                                   step="0.01">
                        </div>
                        @error('price')
                            <p class="mt-2 text-sm text-red-600 flex items-center">
                                <i class="bi bi-exclamation-circle mr-1"></i>
                                {{ $message }}
                            </p>
                        @enderror
                        <p class="mt-2 text-sm text-gray-500">Leave empty for "Price on request" products.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Media & Visibility Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Media & Visibility</h3>
                <p class="text-sm text-gray-600 mt-1">Product image and availability settings</p>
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
                    <p class="mt-2 text-sm text-gray-500">Upload one or more images (recommended 800x800px).</p>

                    <!-- Images Preview -->
                    <div id="imagesPreview" class="hidden mt-3">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Preview</label>
                        <div id="previewGrid" class="grid grid-cols-2 sm:grid-cols-4 gap-3"></div>
                    </div>
                </div>

                <!-- Active Status -->
                <div class="flex items-start space-x-3">
                    <div class="flex items-center h-5">
                        <input type="checkbox"
                               name="is_active"
                               id="is_active"
                               value="1"
                               {{ old('is_active', true) ? 'checked' : '' }}
                               class="w-4 h-4 text-purple-600 bg-gray-100 border-gray-300 rounded focus:ring-purple-500 focus:ring-2">
                    </div>
                    <div class="text-sm">
                        <label for="is_active" class="font-medium text-gray-700">Make product active</label>
                        <p class="text-gray-500">Active products are visible to customers on your store.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="flex items-center justify-between pt-6 border-t border-gray-200">
            <a href="{{ route('admin.products.index') }}"
               class="inline-flex items-center px-4 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                <i class="bi bi-arrow-left mr-2"></i>
                Back to Products
            </a>

            <div class="flex items-center space-x-3">
                <button type="button"
                        onclick="resetForm()"
                        class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                    Reset Form
                </button>
                <button type="submit"
                        class="inline-flex items-center px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors font-medium">
                    <i class="bi bi-plus-lg mr-2"></i>
                    Create Product
                </button>
            </div>
        </div>
    </form>
</div>

<script>
// Images preview (multiple file upload)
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

// Reset form
function resetForm() {
    if (confirm('Are you sure you want to reset the form? All entered data will be lost.')) {
        document.querySelector('form').reset();
        document.getElementById('imagesPreview').classList.add('hidden');
    }
}

// Auto-resize textarea
document.getElementById('description').addEventListener('input', function() {
    this.style.height = 'auto';
    this.style.height = this.scrollHeight + 'px';
});

// Form validation feedback
document.querySelector('form').addEventListener('submit', function(e) {
    const submitBtn = document.querySelector('button[type="submit"]');
    submitBtn.innerHTML = '<i class="bi bi-hourglass-split mr-2 animate-spin"></i>Creating Product...';
    submitBtn.disabled = true;
});
</script>
@endsection
