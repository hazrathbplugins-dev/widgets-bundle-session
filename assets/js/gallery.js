(function ($, elementorFrontend) {
    'use strict';

    function initializeSimplePhotoGallery(container) {
        const wrapper = container.parentElement;
        const grid = container;
        const items = container.querySelectorAll('.gallery-item');

        // Apply dynamic columns and gap from data attributes
        const columns = wrapper.dataset.columns || 4;
        const gap = wrapper.dataset.gap || 15;
        grid.style.gridTemplateColumns = `repeat(${columns}, 1fr)`;
        grid.style.gap = `${gap}px`;

        // Create lightbox elements
        let lightbox = document.querySelector('#gallery-lightbox');
        if (!lightbox) {
            lightbox = document.createElement('div');
            lightbox.id = 'gallery-lightbox';
            lightbox.className = 'gallery-lightbox';
            lightbox.innerHTML = `
                <span class="lightbox-close">&times;</span>
                <img class="lightbox-img" src="" alt="">
            `;
            document.body.appendChild(lightbox);
        }

        const lightboxImg = lightbox.querySelector('.lightbox-img');
        const closeBtn = lightbox.querySelector('.lightbox-close');

        // Open lightbox
        items.forEach(item => {
            item.addEventListener('click', () => {
                const img = item.querySelector('img');
                lightboxImg.src = img.src;
                lightboxImg.alt = img.alt;
                lightbox.classList.add('active');
                document.body.style.overflow = 'hidden';
            });
        });

        // Close lightbox
        closeBtn.addEventListener('click', () => {
            lightbox.classList.remove('active');
            document.body.style.overflow = '';
        });

        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) {
                lightbox.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    }

    // Elementor handler
    const SimplePhotoGalleryHandler = function ($scope) {
        const container = $scope.find('.simple-gallery-grid')[0];
        if (container && container.querySelector('.gallery-item')) {
            initializeSimplePhotoGallery(container);
        }
    };

    // Register with Elementor
    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction(
            'frontend/element_ready/simple_photo_gallery.default',
            SimplePhotoGalleryHandler
        );
    });

    // Fallback for non-Elementor usage
    $(document).ready(function () {
        $('.simple-gallery-grid').each(function () {
            if (this.querySelector('.gallery-item')) {
                initializeSimplePhotoGallery(this);
            }
        });
    });

})(jQuery, window.elementorFrontend);