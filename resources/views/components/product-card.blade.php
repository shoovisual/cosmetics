@props([
    'product',
    'cardClass' => ''
])

<div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow p-3 {{ $cardClass }} group">
    @php
        // Derive a code from slug if no explicit SKU field exists
        $raw = preg_replace('/[^A-Za-z0-9]/', '', (string)($product->slug ?? ''));
        $code = strtoupper(substr($raw ?: (string)$product->id, 0, 12));
    @endphp
    <!-- Header: code and quick meta -->
    <div class="flex items-center justify-between mb-3">
        <div class="flex items-center gap-2 text-sm text-gray-700">
            <span class="font-semibold tracking-wide">{{ $code }}</span>
            <i class="bi bi-dot text-gray-400"></i>
            <span class="text-gray-500">{{ $product->category }}</span>
        </div>
    </div>

    <a href="{{ route('product.show', $product->slug) }}" class="block group-hover:scale-[1.01] transform transition-transform duration-200">
        <div class="relative mb-4">
            @php
                $img = ($product->images && count($product->images) > 0) ? $product->images[0] : null;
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
                <img
                    src="{{ $imageSrc }}"
                    alt="{{ $product->name }}"
                    class="w-full h-60 object-contain rounded" >
            @else
                <img
                    src="https://via.placeholder.com/200x200/87CEEB/FFFFFF?text={{ urlencode($product->name) }}"
                    alt="{{ $product->name }}"
                    class="w-full h-40 object-contain truncate rounded">
            @endif
        </div>
        <h3 class="text-lg font-semibold text-gray-900 leading-snug truncate group-hover:text-purple-600 transition-colors">{{ $product->name }}</h3>
        <p class="text-sm text-gray-600 truncate">{{ $product->category }}</p>
    </a>

    <!-- Rating row -->
    {{-- <div class="mt-3 flex items-center gap-2 text-sm">
        <div class="flex items-center text-yellow-400">
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-fill"></i>
            <i class="bi bi-star-half"></i>
        </div>
        <span class="text-gray-500">23 Ratings</span>
    </div> --}}

    <div class="mt-4 flex items-center gap-3">
        <a href="{{ route('product.show', $product->slug) }}" class="flex-1 text-center px-3 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">View Product</a>
        <a href="javascript:void(0)" onclick="whereToBuyFromCard('{{ addslashes($product->name) }}')" class="flex-1 text-center px-3 py-2 text-sm bg-green-700 text-white rounded-lg hover:bg-green-800 transition-colors">Order Now</a>
        @php
            $initialQty = 0;
            foreach (session('cart', []) as $item) {
                if (($item['product_id'] ?? null) === $product->id) {
                    $initialQty += (int)($item['quantity'] ?? 0);
                }
            }
        @endphp
        <div class="relative">
            <a href="javascript:void(0)" type="button"
                    aria-label="Add to Cart"
                    onclick="addToCartFromCard({{ $product->id }})"
                    class="w-10 h-10 flex items-center justify-center border border-gray-300 rounded-full text-gray-600 hover:text-orange-600 hover:border-orange-400 hover:bg-orange-50 transition-colors">
                <i class="bi bi-cart"></i>
            </a>
            <span id="card-cart-count-{{ $product->id }}" class="absolute -top-1 -right-1 {{ $initialQty > 0 ? '' : 'hidden' }} bg-orange-600 text-white text-xs rounded-full px-1.5 py-0.5">{{ $initialQty }}</span>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
// Notification helper (reuse from single product view). Define once globally.
window.showNotification = window.showNotification || function(message, type = 'success') {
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
    setTimeout(() => notification.classList.remove('translate-x-full'), 100);
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => document.body.removeChild(notification), 300);
    }, 3000);
};

// Define helpers once globally even if component repeats
window.addToCartFromCard = window.addToCartFromCard || (async function(productId) {
    try {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const res = await fetch('{{ route('cart.add') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({ product_id: productId, quantity: 1, size: null })
        });
        const data = await res.json();
        if (data && data.success) {
            const badge = document.getElementById('cart-count');
            if (badge && typeof data.cart_count !== 'undefined') {
                badge.textContent = data.cart_count;
            }
            // Update per-card quantity badge
            const cardQty = document.getElementById('card-cart-count-' + productId);
            if (cardQty && typeof data.item_quantity !== 'undefined') {
                cardQty.textContent = data.item_quantity;
                cardQty.classList.remove('hidden');
            }
            showNotification('Product added to cart successfully!', 'success');
        } else {
            showNotification((data && data.message) || 'Could not add to cart', 'error');
        }
    } catch (e) {
        showNotification('Error adding to cart', 'error');
    }
});

// Where to Buy -> WhatsApp message
window.whereToBuyFromCard = window.whereToBuyFromCard || (function(productName) {
    const quantity = 1;
    const message = `Hi! I'm interested in purchasing:\n\n🛍️ Product: ${productName}\n📦 Quantity: ${quantity}\n\nPlease let me know about availability and delivery options.\n\nThank you!`;
    const whatsappMeta = document.querySelector('meta[name="whatsapp-number"]');
    const whatsappNumber = (whatsappMeta ? whatsappMeta.getAttribute('content') : '').replace(/[^\d]/g, '');
    if (!whatsappNumber) {
        alert('WhatsApp number is not configured. Please set it in Admin > Settings.');
        return;
    }
    const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;
    window.open(whatsappUrl, '_blank');
});
</script>
@endpush
@endonce
