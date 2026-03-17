// Offer sliders
document.addEventListener('DOMContentLoaded', function() {
    if (typeof $ !== 'undefined' && $.fn.slick) {
        $('.product-slider').each(function() {
            const slider = $(this);
            const autoplay = slider.data('autoplay') === 'true';
            const autoplaySpeed = slider.data('autoplay-speed') || 4000;
            const showArrows = slider.data('show-arrows') === 'true';
            const showDots = slider.data('show-dots') === 'true';

            slider.slick({
                dots: showDots,
                infinite: true,
                speed: 500,
                slidesToShow: 4,
                slidesToScroll: 1,
                autoplay: autoplay,
                autoplaySpeed: autoplaySpeed,
                arrows: showArrows,
                prevArrow: showArrows ? '<button type="button" class="slick-prev bg-white rounded-full shadow-lg hover:bg-gray-50 transition-colors"><i class="bi bi-chevron-left text-gray-600"></i></button>' : false,
                nextArrow: showArrows ? '<button type="button" class="slick-next bg-white rounded-full shadow-lg hover:bg-gray-50 transition-colors"><i class="bi bi-chevron-right text-gray-600"></i></button>' : false,
                responsive: [
                    {
                        breakpoint: 820,
                        settings: {
                            arrows: false,
                            slidesToShow: 2,
                        }
                    },
                    {
                        breakpoint: 576,
                        settings: {
                            arrows: false,
                            slidesToShow: 1,
                        }
                    }
                ]
            });
        });
    }
});

// weekly deal sliders
document.addEventListener('DOMContentLoaded', function() {
    if (typeof $ !== 'undefined' && $.fn.slick) {
        $('.weekly-deal-slider').each(function() {
            const slider = $(this);
            const autoplay = slider.data('autoplay') === 'true';
            const autoplaySpeed = slider.data('autoplay-speed') || 4000;
            const showArrows = slider.data('show-arrows') === 'true';
            const showDots = slider.data('show-dots') === 'true';

            slider.slick({
                dots: showDots,
                infinite: true,
                speed: 500,
                slidesToShow: 3,
                slidesToScroll: 1,
                autoplay: autoplay,
                autoplaySpeed: autoplaySpeed,
                arrows: showArrows,
                prevArrow: showArrows ? '<button type="button" class="slick-prev bg-white rounded-full shadow-lg hover:bg-gray-50 transition-colors"><i class="bi bi-chevron-left text-gray-600"></i></button>' : false,
                nextArrow: showArrows ? '<button type="button" class="slick-next bg-white rounded-full shadow-lg hover:bg-gray-50 transition-colors"><i class="bi bi-chevron-right text-gray-600"></i></button>' : false,
                responsive: [
                    {
                        breakpoint: 1080,
                        settings: {
                            arrows: false,
                            slidesToShow: 2,
                            dots: false
                        }
                    },
                    {
                        breakpoint: 576,
                        settings: {
                            arrows: false,
                            slidesToShow: 1,
                        }
                    }
                ]
            });
        });
    }
});
