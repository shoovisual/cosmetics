@extends('layouts.app')

@section('content')

@php
    function productImageUrl($img) {
        if (empty($img)) return null;
        if (filter_var($img, FILTER_VALIDATE_URL)) return $img;
        $img = ltrim($img, '/');
        if (str_starts_with($img, 'storage/')) {
            return asset($img);
        }
        if (str_starts_with($img, 'img/')) {
            return asset($img);
        }
        return asset('img/products/' . $img);
    }
@endphp
<div class="min-h-screen bg-gray-100">
    <!-- Product Details Section -->
    <div class="container mx-auto px-4 py-8">
        <div class="bg-white rounded-lg overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 p-6">
                <!-- Product Images -->
                <div class="space-y-4">
                    <!-- Main Product Image -->
                    <div class="relative bg-gray-100 rounded-lg overflow-hidden aspect-square">
                        @if($product->images && count($product->images) > 0)
                            <img src="{{ productImageUrl($product->images[0]) }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover">
                        @else
                            <img src="https://via.placeholder.com/500x500/F3F4F6/9CA3AF?text={{ urlencode($product->name) }}"
                                 alt="{{ $product->name }}"
                                 class="w-full h-full object-cover">
                        @endif

                        <!-- Sale Badge -->
                        @if(isset($product->sizes) && count($product->sizes) > 1)
                            @php
                                $minPrice = collect($product->sizes)->min('price');
                                $maxPrice = collect($product->sizes)->max('price');
                                $discount = round((($maxPrice - $minPrice) / $maxPrice) * 100);
                            @endphp
                            @if($discount > 0)
                                <div class="absolute top-4 left-4 bg-purple-600 text-white px-3 py-1 rounded-full text-sm font-medium">
                                    -{{ $discount }}%
                                </div>
                            @endif
                        @endif
                    </div>

                    <!-- Thumbnail Images -->
                    <div class="flex space-x-2 overflow-x-auto">
                        @if($product->images && count($product->images) > 1)
                            @foreach(array_slice($product->images, 1, 4) as $index => $image)
                                <div class="shrink-0 w-20 h-20 bg-gray-100 rounded-lg overflow-hidden cursor-pointer hover:ring-2 hover:ring-purple-500 transition-all">
                                    <img src="{{ productImageUrl($image) }}"
                                         alt="Product view {{ $index + 2 }}"
                                         class="w-full h-full object-cover">
                                </div>
                            @endforeach
                        @else
                            @for($i = 1; $i <= 4; $i++)
                                <div class="shrink-0 w-20 h-20 bg-gray-100 rounded-lg overflow-hidden cursor-pointer hover:ring-2 hover:ring-purple-500 transition-all">
                                    <img src="https://via.placeholder.com/80x80/F3F4F6/9CA3AF?text={{ $i }}"
                                         alt="Product view {{ $i }}"
                                         class="w-full h-full object-cover">
                                </div>
                            @endfor
                        @endif
                    </div>
                </div>

                <!-- Product Information -->
                <div class="space-y-6">
                    <!-- Brand and Title -->
                    <div>
                        @if(isset($product->specs['brand']))
                            <p class="text-sm text-purple-600 font-medium mb-1">Brand: {{ ucfirst($product->specs['brand']) }}</p>
                        @else
                            <p class="text-sm text-purple-600 font-medium mb-1">Brand: Modern</p>
                        @endif
                        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 leading-tight">{{ $product->name }}</h1>
                    </div>

                    <!-- Rating -->
                    <div class="flex items-center space-x-1">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-4 h-4 {{ $i <= 4 ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                        <span class="text-sm text-gray-600 ml-1">({{ rand(15, 50) }} reviews)</span>
                    </div>

                    <!-- Selling Fast Notice -->
                    <div class="flex items-center space-x-2 text-red-600">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.214.33-.403.713-.57 1.116-.334.804-.614 1.768-.84 2.734a31.365 31.365 0 00-.613 3.58 2.64 2.64 0 01-.945-1.067c-.328-.68-.398-1.534-.398-2.654A1 1 0 005.05 6.05 6.981 6.981 0 003 11a7 7 0 1011.95-4.95c-.592-.591-.98-.985-1.348-1.467-.363-.476-.724-1.063-1.207-2.03zM12.12 15.12A3 3 0 017 13s.879.5 2.5.5c0-1 .5-4 1.25-4.5.5 1 .786 1.293 1.371 1.879A2.99 2.99 0 0113 13a2.99 2.99 0 01-.879 2.121z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-sm font-medium">Selling fast! Over {{ rand(10, 25) }} people have in their cart</span>
                    </div>

                    <!-- Product Features -->
                    <div class="space-y-2">
                        <ul class="space-y-1 text-sm text-gray-700">
                            <li>• {{ $product->description }}</li>
                            @if(isset($product->specs['ingredients']) && is_array($product->specs['ingredients']))
                                <li>• Contains: {{ implode(', ', $product->specs['ingredients']) }}</li>
                            @endif
                            @if(isset($product->specs['cruelty_free']) && $product->specs['cruelty_free'])
                                <li>• Cruelty-free product</li>
                            @endif
                            @if(isset($product->specs['vegan']) && $product->specs['vegan'])
                                <li>• Vegan formula</li>
                            @endif
                        </ul>
                    </div>

                    <!-- Product Sizes (if available) -->
                    @if(isset($product->sizes) && count($product->sizes) > 0)
                        <div class="space-y-2">
                            <p class="text-sm font-medium text-gray-900">Available Sizes:</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($product->sizes as $index => $size)
                                    <button onclick="selectSize(this)" class="size-button px-4 py-2 bg-gray-100 text-gray-800 rounded-lg hover:bg-gray-200 transition-colors {{ $index === 0 ? 'selected bg-purple-100 border-2 border-purple-500' : '' }}">
                                        {{ $size['label'] ?? $size['size'] ?? 'Standard' }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Quantity and Actions -->
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3">
                            <label for="quantity" class="text-sm font-medium text-gray-700">Quantity</label>
                            <div class="flex items-center border rounded-lg overflow-hidden">
                                <button type="button" onclick="decreaseQuantity()" class="px-3 py-2 bg-gray-100 hover:bg-gray-200">-</button>
                                <input id="quantity" type="number" min="1" value="1" class="w-16 text-center border-l border-r">
                                <button type="button" onclick="increaseQuantity()" class="px-3 py-2 bg-gray-100 hover:bg-gray-200">+</button>
                            </div>
                        </div>

                        <div class="flex space-x-3">
                            <button onclick="addToCart()" class="flex items-center space-x-2 bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition-colors">
                                <i class="bi bi-cart4 text-2xl"></i>
                                <span>Add to Cart</span>
                            </button>
                            <button onclick="buyNowWhatsApp()" class="flex items-center space-x-2 bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition-colors">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                </svg>
                                <span>Buy Now</span>
                            </button>
                            <button onclick="shareProduct()" class="flex items-center space-x-2 border border-gray-300 px-6 py-3 rounded-lg hover:bg-gray-50 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"/>
                                </svg>
                                <span>Share</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products Section -->
    @if($relatedProducts->count() > 0)
    <div class="container mx-auto px-4 py-8">
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Related Products</h2>
            <p class="text-gray-600">You might also like these products</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-3 gap-4">
            @foreach($relatedProducts as $relatedProduct)
                <x-product-card :product="$relatedProduct" :card-class="'bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow p-4'" :image-height="'h-32'" />
            @endforeach
        </div>
    </div>
    @endif
</div>

<script>
function increaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    quantityInput.value = parseInt(quantityInput.value) + 1;
}

function decreaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    const newValue = parseInt(quantityInput.value) - 1;
    quantityInput.value = newValue > 0 ? newValue : 1;
}

function buyNowWhatsApp() {
    const productName = "{{ $product->name }}";
    const quantity = document.getElementById('quantity').value;

    // Get selected size if available
    let selectedSize = 'Standard';
    const sizeButtons = document.querySelectorAll('.size-button.selected');
    if (sizeButtons.length > 0) {
        selectedSize = sizeButtons[0].textContent.trim();
    }

    // Get price information
    let priceInfo = '';
    @if(isset($product->sizes) && count($product->sizes) > 0)
        @php
            $minPrice = collect($product->sizes)->min('price');
            $maxPrice = collect($product->sizes)->max('price');
        @endphp
        @if($minPrice != $maxPrice)
            priceInfo = 'TZS {{ number_format($minPrice) }} - TZS {{ number_format($maxPrice) }}';
        @else
            priceInfo = 'TZS {{ number_format($product->price) }}';
        @endif
    @else
        priceInfo = 'TZS {{ number_format($product->price) }}';
    @endif

    // Create WhatsApp message
    const message = `Hi! I'm interested in purchasing:

🛍️ Product: ${productName}
📦 Quantity: ${quantity}
📏 Size: ${selectedSize}
💰 Price: ${priceInfo}

Please let me know about availability and delivery options.

Thank you!`;

    // WhatsApp URL using configured number from meta tag
    const whatsappMeta = document.querySelector('meta[name="whatsapp-number"]');
    const whatsappNumber = (whatsappMeta ? whatsappMeta.getAttribute('content') : '').replace(/[^\d]/g, '');
    if (!whatsappNumber) {
        alert('WhatsApp number is not configured. Please set it in Admin > Settings.');
        return;
    }
    const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;

    // Open WhatsApp
    window.open(whatsappUrl, '_blank');
}

function shareProduct() {
    const productName = "{{ $product->name }}";
    const productUrl = window.location.href;

    if (navigator.share) {
        // Use native sharing if available
        navigator.share({
            title: productName,
            text: `Check out this amazing product: ${productName}`,
            url: productUrl
        }).catch(console.error);
    } else {
        // Fallback: copy to clipboard
        const shareText = `Check out this amazing product: ${productName} - ${productUrl}`;
        navigator.clipboard.writeText(shareText).then(() => {
            alert('Product link copied to clipboard!');
        }).catch(() => {
            // Fallback for older browsers
            const textArea = document.createElement('textarea');
            textArea.value = shareText;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
            alert('Product link copied to clipboard!');
        });
    }
}

function selectSize(button) {
    // Remove selected class from all size buttons
    document.querySelectorAll('.size-button').forEach(btn => {
        btn.classList.remove('selected', 'bg-purple-100', 'border-2', 'border-purple-500');
        btn.classList.add('bg-gray-100');
    });

    // Add selected class to clicked button
    button.classList.add('selected', 'bg-purple-100', 'border-2', 'border-purple-500');
    button.classList.remove('bg-gray-100');
}

function addToCart() {
    const quantity = document.getElementById('quantity').value;

    // Get selected size if available
    let selectedSize = null;
    const sizeButtons = document.querySelectorAll('.size-button.selected');
    if (sizeButtons.length > 0) {
        selectedSize = sizeButtons[0].textContent.trim();
    }

    // Prepare data for AJAX request
    const formData = new FormData();
    formData.append('product_id', '{{ $product->id }}');
    formData.append('quantity', quantity);
    if (selectedSize) {
        formData.append('size', selectedSize);
    }
    formData.append('_token', '{{ csrf_token() }}');

    // Show loading state
    const button = event.target.closest('button');
    const originalText = button.innerHTML;
    button.innerHTML = '<svg class="w-5 h-5 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg><span class="ml-2">Adding...</span>';
    button.disabled = true;

    // Send AJAX request
    fetch('{{ route("cart.add") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            showNotification('Product added to cart successfully!', 'success');

            // Update navbar cart count
            const cartCountEl = document.getElementById('cart-count');
            if (cartCountEl && typeof data.cart_count !== 'undefined') {
                cartCountEl.textContent = data.cart_count;
            }

            // No prompt; just update cart count per UX.
        } else {
            showNotification('Failed to add product to cart. Please try again.', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred. Please try again.', 'error');
    })
    .finally(() => {
        // Restore button state
        button.innerHTML = originalText;
        button.disabled = false;
    });
}

function showNotification(message, type = 'success') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg transition-all duration-300 transform translate-x-full ${
        type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
    }`;
    notification.innerHTML = `
        <div class="flex items-center space-x-2">
            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                ${type === 'success'
                    ? '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>'
                    : '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>'
                }
            </svg>
            <span>${message}</span>
        </div>
    `;

    document.body.appendChild(notification);

    // Animate in
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);

    // Auto remove after 3 seconds
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}
</script>

@endsection
