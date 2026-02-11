@extends('layouts.app')

@section('title', 'Checkout - Cosmetics')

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

<div class="min-h-screen bg-gray-50 py-8">
    <div class="container mx-auto px-4">
        <!-- Breadcrumb -->
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-purple-600">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
                        </svg>
                        Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Checkout</span>
                    </div>
                </li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-1 gap-8">

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-sm p-6 sticky top-4">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Order Summary</h3>

                    <!-- Cart Items -->
                    <div class="space-y-4 mb-6">
                        @foreach($cartProducts as $index => $item)
                            @php
                                $cartKey = $item['product']->id . '_' . ($item['size'] ?? 'default');
                            @endphp
                            <div class="flex items-center space-x-3 pb-4 border-b border-gray-200" data-cart-key="{{ $cartKey }}">
                                @if(is_array($item['product']->images) && count($item['product']->images) > 0)
                                    <img src="{{ productImageUrl($item['product']->images[0]) }}"
                                         alt="{{ $item['product']->name }}"
                                         class="w-16 h-16 object-cover rounded-lg">
                                @elseif(!empty($item['product']->image))
                                    <img src="{{ productImageUrl($item['product']->image) }}"
                                         alt="{{ $item['product']->name }}"
                                         class="w-16 h-16 object-cover rounded-lg">
                                @else
                                    <img src="https://via.placeholder.com/64x64/F3F4F6/9CA3AF?text={{ urlencode(substr($item['product']->name, 0, 2)) }}"
                                         alt="{{ $item['product']->name }}"
                                         class="w-16 h-16 object-cover rounded-lg">
                                @endif
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-medium text-gray-900 truncate">{{ $item['product']->name }}</h4>
                                    @if($item['size'])
                                        <p class="text-xs text-gray-500">Size: {{ $item['size'] }}</p>
                                    @endif
                                    <div class="mt-2 flex items-center space-x-2">
                                        <button type="button" class="px-2 py-1 bg-gray-100 rounded hover:bg-gray-200" onclick="changeQty('{{ $cartKey }}', -1, this)">-</button>
                                        <input type="number" min="0" value="{{ $item['quantity'] }}" class="w-14 text-center border rounded" onchange="setQty('{{ $cartKey }}', this.value)">
                                        <button type="button" class="px-2 py-1 bg-gray-100 rounded hover:bg-gray-200" onclick="changeQty('{{ $cartKey }}', 1, this)">+</button>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <button type="button" class="text-red-600 hover:text-red-700" onclick="removeItem('{{ $cartKey }}')" aria-label="Remove">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M10 7V5a2 2 0 012-2h0a2 2 0 012 2v2" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Place Order Button -->
                    <button type="button" onclick="placeOrderWhatsApp()"
                            class="w-full bg-green-600 text-white py-3 px-4 rounded-lg font-medium hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-colors flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.700"/>
                        </svg>
                        <span>Place Order via WhatsApp</span>
                    </button>

                    <!-- Security Notice -->
                    <div class="mt-4 text-center">
                        <p class="text-xs text-gray-500">
                            <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                            </svg>
                            Your information is secure and protected
                        </p>
                    </div>

                    <!-- Suggested Products -->
                    @if(isset($suggestedProducts) && $suggestedProducts->count())
                        <div class="mt-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-3">You May Also Like</h3>
                            <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                                @foreach($suggestedProducts as $product)
                                    <x-product-card :product="$product" />
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

<script>
function updateCartBadge(count) {
    const el = document.getElementById('cart-count');
    if (el && typeof count !== 'undefined') {
        el.textContent = count;
    }
}

function changeQty(cartKey, delta, btn) {
    const container = btn.closest('[data-cart-key]');
    const input = container.querySelector('input[type="number"]');
    const current = parseInt(input.value, 10) || 0;
    const next = Math.max(0, current + delta);
    input.value = next;
    setQty(cartKey, next);
}

function setQty(cartKey, qty) {
    const formData = new FormData();
    formData.append('cart_key', cartKey);
    formData.append('quantity', qty);
    formData.append('_token', '{{ csrf_token() }}');

    fetch('{{ route("cart.update") }}', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            updateCartBadge(data.cart_count);
            window.location.reload();
        } else {
            alert('Failed to update cart.');
        }
    })
    .catch(() => alert('Error updating cart.'));
}

function removeItem(cartKey) {
    const formData = new FormData();
    formData.append('cart_key', cartKey);
    formData.append('_token', '{{ csrf_token() }}');

    fetch('{{ route("cart.remove") }}', {
        method: 'POST',
        body: formData,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            updateCartBadge(data.cart_count);
            window.location.reload();
        } else {
            alert('Failed to remove item.');
        }
    })
    .catch(() => alert('Error removing item.'));
}

 function placeOrderWhatsApp() {
     // Build order message from Order Summary DOM only
     const itemEls = document.querySelectorAll('[data-cart-key]');
     if (!itemEls.length) {
         alert('Your cart is empty.');
         return;
     }

     let totalQty = 0;
     let message = `🛍️ *New Order Request*\n\n`;

     message += `🛒 *Order Items:*\n`;
     itemEls.forEach(el => {
         const name = (el.querySelector('h4')?.textContent || '').trim();
         const sizeEl = Array.from(el.querySelectorAll('p')).find(p => p.textContent.includes('Size:'));
         const size = sizeEl ? sizeEl.textContent.replace('Size:', '').trim() : null;
         const qtyInput = el.querySelector('input[type="number"]');
         const qty = parseInt(qtyInput?.value || '1', 10);
         const img = el.querySelector('img')?.src || '';

         totalQty += qty;
         message += `• ${name}${size ? ` (${size})` : ''} - Qty: ${qty}`;
         if (img) {
             message += `\n   Image: ${img}`;
         }
         message += `\n`;
     });

     message += `\nℹ️ Prices will be confirmed by our team.\n`;
     message += `Items: ${totalQty} item(s)\n\n`;

    // Use configured WhatsApp number from meta tag
    const whatsappMeta = document.querySelector('meta[name="whatsapp-number"]');
    const whatsappNumber = (whatsappMeta ? whatsappMeta.getAttribute('content') : '').replace(/[^\d]/g, '');
    if (!whatsappNumber) {
        alert('WhatsApp number is not configured. Please set it in Admin > Settings.');
        return;
    }
    const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;

     // Lock current cart for 3 minutes on server, then open WhatsApp
     try {
         fetch('{{ route("checkout.lock") }}', {
             method: 'POST',
             headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'X-Requested-With': 'XMLHttpRequest' },
             body: JSON.stringify({})
         }).catch(() => {});
     } catch (e) { /* ignore */ }

     window.open(whatsappUrl, '_blank');
 }
</script>
