// (function ($) {
//     'use strict';

//     $('.simple-carousel-wrapper').each(function () {

//         const $wrapper = $(this);
//         const $container = $wrapper.find('.carousel-container');
//         const $slide = $wrapper.find('.carousel-slide');
//         const $items = $wrapper.find('.carousel-item');
//         const $prevBtn = $wrapper.find('.carousel-prev');
//         const $nextBtn = $wrapper.find('.carousel-next');
//         const $dotsContainer = $wrapper.find('.carousel-dots');

//         if ($items.length === 0) return;

//         // Read autoplay from data attribute
//         const autoplayDelay = parseInt($wrapper.data('autoplay'), 10) || 5000;

//         let currentIndex = 0;
//         let autoplayInterval = null;

//         // Create dots
//         $items.each(function (index) {
//             const $dot = $('<span class="carousel-dot"></span>');
//             if (index === 0) $dot.addClass('active');

//             $dot.on('click', function () {
//                 goToSlide(index);
//             });

//             $dotsContainer.append($dot);
//         });

//         const $dots = $wrapper.find('.carousel-dot');

//         function updateCarousel() {
//             $slide.css('transform', `translateX(-${currentIndex * 100}%)`);
//             $dots.removeClass('active')
//                  .eq(currentIndex)
//                  .addClass('active');
//         }

//         function nextSlide() {
//             currentIndex = (currentIndex + 1) % $items.length;
//             updateCarousel();
//         }

//         function prevSlide() {
//             currentIndex = (currentIndex - 1 + $items.length) % $items.length;
//             updateCarousel();
//         }

//         function goToSlide(index) {
//             currentIndex = index;
//             updateCarousel();
//             resetAutoplay();
//         }

//         function startAutoplay() {
//             if (autoplayDelay > 0) {
//                 autoplayInterval = setInterval(nextSlide, autoplayDelay);
//             }
//         }

//         function stopAutoplay() {
//             if (autoplayInterval) {
//                 clearInterval(autoplayInterval);
//                 autoplayInterval = null;
//             }
//         }

//         function resetAutoplay() {
//             stopAutoplay();
//             startAutoplay();
//         }

//         // Button clicks
//         $nextBtn.on('click', function () {
//             nextSlide();
//             resetAutoplay();
//         });

//         $prevBtn.on('click', function () {
//             prevSlide();
//             resetAutoplay();
//         });

//         // Hover pause/resume
//         $container.on('mouseenter', stopAutoplay);
//         $container.on('mouseleave', startAutoplay);

//         // Touch swipe support
//         let touchStartX = 0;

//         $container.on('touchstart', function (e) {
//             touchStartX = e.originalEvent.touches[0].clientX;
//         });

//         $container.on('touchend', function (e) {
//             const touchEndX = e.originalEvent.changedTouches[0].clientX;
//             const diff = touchStartX - touchEndX;

//             if (Math.abs(diff) > 50) {
//                 if (diff > 0) nextSlide();
//                 else prevSlide();
//                 resetAutoplay();
//             }
//         });

//         // Initialize
//         updateCarousel();
//         startAutoplay();
//     });

// })(jQuery);


(function ($, elementorFrontend) {
    'use strict';

    function initializeSimpleCarousel(container) {
        // Scoped elements
        const slide = container.querySelector('.carousel-slide');
        const items = container.querySelectorAll('.carousel-item');
        const prevBtn = container.querySelector('.carousel-prev');
        const nextBtn = container.querySelector('.carousel-next');
        const dotsContainer = container.querySelector('.carousel-dots');

        if (items.length === 0) return;

        // Read autoplay from data attribute (in milliseconds, 0 = disabled)
        const autoplayDelay = parseInt(container.parentElement.dataset.autoplay, 10) || 5000;

        let currentIndex = 0;
        let autoplayInterval = null;

        // Create navigation dots
        items.forEach((_, index) => {
            const dot = document.createElement('span');
            dot.classList.add('carousel-dot');
            if (index === 0) dot.classList.add('active');
            dot.addEventListener('click', () => goToSlide(index));
            dotsContainer.appendChild(dot);
        });

        const dots = container.querySelectorAll('.carousel-dot');

        // Update slide position and active dot
        function updateCarousel() {
            slide.style.transform = `translateX(-${currentIndex * 100}%)`;
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === currentIndex);
            });
        }

        function nextSlide() {
            currentIndex = (currentIndex + 1) % items.length;
            updateCarousel();
        }

        function prevSlide() {
            currentIndex = (currentIndex - 1 + items.length) % items.length;
            updateCarousel();
        }

        function goToSlide(index) {
            currentIndex = index;
            updateCarousel();
            resetAutoplay();
        }

        function startAutoplay() {
            if (autoplayDelay > 0) {
                autoplayInterval = setInterval(nextSlide, autoplayDelay);
            }
        }

        function stopAutoplay() {
            if (autoplayInterval) {
                clearInterval(autoplayInterval);
                autoplayInterval = null;
            }
        }

        function resetAutoplay() {
            stopAutoplay();
            startAutoplay();
        }

        // Event Listeners
        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                prevSlide();
                resetAutoplay();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                nextSlide();
                resetAutoplay();
            });
        }

        // Pause on hover
        container.addEventListener('mouseenter', stopAutoplay);
        container.addEventListener('mouseleave', startAutoplay);

        // Touch swipe support
        let touchStartX = 0;
        container.addEventListener('touchstart', (e) => {
            touchStartX = e.touches[0].clientX;
        }, { passive: true });

        container.addEventListener('touchend', (e) => {
            const touchEndX = e.changedTouches[0].clientX;
            const diff = touchStartX - touchEndX;

            if (Math.abs(diff) > 50) {
                if (diff > 0) {
                    nextSlide();
                } else {
                    prevSlide();
                }
                resetAutoplay();
            }
        });

        // Initial setup
        updateCarousel();
        startAutoplay();
    }

    // Elementor handler
    const SimpleCarouselHandler = function ($scope) {
        const container = $scope.find('.carousel-container')[0];
        if (container && container.querySelector('.carousel-item')) {
            initializeSimpleCarousel(container);
        }
    };

    // Register with Elementor
    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction(
            'frontend/element_ready/simple_image_carousel.default',
            SimpleCarouselHandler
        );
    });

    // Fallback for non-Elementor usage
    $(document).ready(function () {
        $('.simple-carousel-wrapper').each(function () {
            if (this.querySelector('.carousel-container')) {
                initializeSimpleCarousel(this);
            }
        });
    });

})(jQuery, window.elementorFrontend);