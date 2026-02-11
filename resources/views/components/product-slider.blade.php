@props(['slides' => [], 'autoplay' => true, 'autoplaySpeed' => 4000, 'showArrows' => true, 'showDots' => true])

<section class="container mx-auto px-4 py-8">
    <div class="product-slider" data-autoplay="{{ $autoplay ? 'true' : 'false' }}"
         data-autoplay-speed="{{ $autoplaySpeed }}"
         data-show-arrows="{{ $showArrows ? 'true' : 'false' }}"
         data-show-dots="{{ $showDots ? 'true' : 'false' }}">
        @forelse($slides as $slide)
            <div class="product-slide">
                <div class="bg-linear-to-r {{ $slide['gradient'] ?? 'from-pink-100 to-pink-200' }} rounded-2xl p-4 mx-2 relative overflow-hidden">
                    <div class="dope">
                        <div class="flex flex-col">
                            <span class="text-sm font-medium {{ $slide['badge_color'] ?? 'text-pink-600' }} mb-2 block">
                                {{ $slide['badge'] ?? 'Special Offer' }}
                            </span>
                            <h3 class="text-2xl font-bold text-gray-800 mb-4">
                                {!! $slide['title'] ?? 'Amazing Deal' !!}
                            </h3>
                            <p class="text-gray-600 mb-6">
                                {{ $slide['description'] ?? 'Discover amazing deals on premium products' }}
                            </p>
                            <a   href="#" class="bg-{{ $slide['button_color'] ?? 'pink' }}-600 w-fit text-white px-3 py-2.5 rounded-md hover:bg-{{ $slide['button_color'] ?? 'pink' }}-700 transition-colors">
                                {{ $slide['button_text'] ?? 'Shop Now' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="product-slide">
                <div class="bg-linear-to-r from-gray-100 to-gray-200 rounded-2xl p-8 relative overflow-hidden">
                    <div class="text-center">
                        <h3 class="text-2xl font-bold text-gray-800 mb-4">No Products Available</h3>
                        <p class="text-gray-600">Please add some products to display in the slider.</p>
                    </div>
                </div>
            </div>
        @endforelse
    </div>
</section>
