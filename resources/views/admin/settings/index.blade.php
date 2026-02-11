@extends('layouts.admin')

@section('title', 'Settings')
@section('page-title', 'Settings')
@section('page-description', 'Configure your store settings and preferences')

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
        <li aria-current="page">
            <div class="flex items-center">
                <i class="bi bi-chevron-right text-gray-400"></i>
                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Settings</span>
            </div>
        </li>
    </ol>
</nav>

<div class="w-full">
    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="bi bi-check-circle text-green-400 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Communication Settings Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Communication Settings</h3>
                    <p class="text-sm text-gray-600 mt-1">Configure how customers can contact you</p>
                </div>
                <div class="flex items-center space-x-2">
                    @if(\App\Models\Setting::get('whatsapp_number'))
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <div class="w-1.5 h-1.5 bg-green-400 rounded-full mr-1.5"></div>
                            Configured
                        </span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                            <div class="w-1.5 h-1.5 bg-orange-400 rounded-full mr-1.5"></div>
                            Setup Required
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <form action="{{ route('admin.settings.update') }}" method="POST" class="p-6">
            @csrf
            @method('PUT')

            <!-- WhatsApp Number -->
            <div class="space-y-6">
                <div>
                    <label for="whatsapp_number" class="block text-sm font-medium text-gray-700 mb-2">
                        WhatsApp Business Number <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="bi bi-whatsapp text-green-500"></i>
                        </div>
                        <input type="tel"
                               name="whatsapp_number"
                               id="whatsapp_number"
                               value="{{ old('whatsapp_number', \App\Models\Setting::get('whatsapp_number')) }}"
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-colors @error('whatsapp_number') border-red-300 @enderror"
                               placeholder="255712345678"
                               required>
                    </div>
                    @error('whatsapp_number')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <i class="bi bi-exclamation-circle mr-1"></i>
                            {{ $message }}
                        </p>
                    @enderror

                    <!-- Help Text -->
                    <div class="mt-3 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex items-start space-x-3">
                            <i class="bi bi-info-circle text-blue-500 mt-0.5"></i>
                            <div class="text-sm text-blue-800">
                                <p class="font-medium mb-2">WhatsApp Number Format:</p>
                                <ul class="space-y-1 text-blue-700">
                                    <li>• Include country code (e.g., 255 for Tanzania)</li>
                                    <li>• Remove any spaces, dashes, or plus signs</li>
                                    <li>• Example: <code class="bg-blue-100 px-1 rounded">255712345678</code></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Current Number Display -->
                    @if(\App\Models\Setting::get('whatsapp_number'))
                        <div class="mt-3 p-3 bg-gray-50 border border-gray-200 rounded-lg">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <span class="text-sm text-gray-600">Current number:</span>
                                    <span class="text-sm font-medium text-gray-900">+{{ \App\Models\Setting::get('whatsapp_number') }}</span>
                                </div>
                                <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number') }}"
                                   target="_blank"
                                   class="text-sm text-green-600 hover:text-green-700 flex items-center space-x-1">
                                    <i class="bi bi-whatsapp"></i>
                                    <span>Test Link</span>
                                    <i class="bi bi-box-arrow-up-right text-xs"></i>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-200 mt-8">
                <div class="text-sm text-gray-500">
                    <i class="bi bi-shield-check mr-1"></i>
                    Your settings are automatically saved and applied to your store.
                </div>

                <button type="submit"
                        class="inline-flex items-center px-6 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors font-medium">
                    <i class="bi bi-check-lg mr-2"></i>
                    Save Settings
                </button>
            </div>
        </form>
    </div>

    <!-- Store Information Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Store Information</h3>
            <p class="text-sm text-gray-600 mt-1">Basic information about your cosmetics store</p>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Store Name</label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-900">
                        Cosmetics Store
                    </div>
                    <p class="mt-1 text-xs text-gray-500">This can be configured in your Laravel environment</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Store URL</label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-900">
                        {{ request()->getSchemeAndHttpHost() }}
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Your store's public URL</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Total Products</label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-900">
                        {{ \App\Models\Product::count() }} products
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Total number of products in your catalog</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Active Products</label>
                    <div class="px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-900">
                        {{ \App\Models\Product::where('is_active', true)->count() }} active
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Products visible to customers</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Quick Actions</h3>
            <p class="text-sm text-gray-600 mt-1">Common administrative tasks</p>
        </div>

        <div class="p-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <a href="{{ route('admin.products.index') }}"
                   class="flex items-center p-4 bg-purple-50 border border-purple-200 rounded-lg hover:bg-purple-100 transition-colors group">
                    <div class="w-10 h-10 bg-purple-600 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-box-seam text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 group-hover:text-purple-700">Manage Products</p>
                        <p class="text-sm text-gray-600">View and edit products</p>
                    </div>
                </a>

                <a href="{{ route('admin.products.create') }}"
                   class="flex items-center p-4 bg-green-50 border border-green-200 rounded-lg hover:bg-green-100 transition-colors group">
                    <div class="w-10 h-10 bg-green-600 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-plus-lg text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 group-hover:text-green-700">Add Product</p>
                        <p class="text-sm text-gray-600">Create new product</p>
                    </div>
                </a>

                <a href="{{ route('home') }}"
                   target="_blank"
                   class="flex items-center p-4 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors group">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center mr-4">
                        <i class="bi bi-eye text-white"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 group-hover:text-blue-700">View Store</p>
                        <p class="text-sm text-gray-600">Preview your store</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<script>
// Form validation feedback
document.querySelector('form').addEventListener('submit', function(e) {
    const submitBtn = document.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;

    submitBtn.innerHTML = '<i class="bi bi-hourglass-split mr-2 animate-spin"></i>Saving Settings...';
    submitBtn.disabled = true;

    // Re-enable button after 3 seconds in case of error
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 3000);
});

// WhatsApp number formatting
document.getElementById('whatsapp_number').addEventListener('input', function(e) {
    // Remove any non-digit characters
    let value = e.target.value.replace(/\D/g, '');
    e.target.value = value;
});

// Auto-focus on WhatsApp input if empty
document.addEventListener('DOMContentLoaded', function() {
    const whatsappInput = document.getElementById('whatsapp_number');
    if (!whatsappInput.value.trim()) {
        whatsappInput.focus();
    }
});
</script>
@endsection
