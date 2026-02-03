/**
 * Product Gallery JavaScript
 *
 * @package Terrabyt
 */

(function($) {
    'use strict';

    /**
     * Product Gallery Object
     */
    const ProductGallery = {

        /**
         * Configuration
         */
        config: {
            mainImageSelector: '.woocommerce-product-gallery__image img',
            thumbnailsSelector: '.tb-thumbnail-item',
            zoomEnabled: true,
            lightboxEnabled: true
        },

        /**
         * Initialize
         */
        init: function() {
            if (!$('.woocommerce-product-gallery').length) return;

            this.bindEvents();
            this.initZoom();
            this.initLightbox();
            this.showGallery();
        },

        /**
         * Bind Events
         */
        bindEvents: function() {
            const self = this;

            // Thumbnail click
            $(document).on('click', this.config.thumbnailsSelector, function() {
                self.switchImage($(this));
            });

            // Main image click (for lightbox)
            $(document).on('click', '.woocommerce-product-gallery__image a', function(e) {
                if (self.config.lightboxEnabled) {
                    e.preventDefault();
                    self.openLightbox($(this));
                }
            });

            // Keyboard navigation in lightbox
            $(document).on('keydown', function(e) {
                if ($('.tb-lightbox.active').length) {
                    if (e.key === 'ArrowLeft') {
                        self.lightboxPrev();
                    } else if (e.key === 'ArrowRight') {
                        self.lightboxNext();
                    } else if (e.key === 'Escape') {
                        self.closeLightbox();
                    }
                }
            });
        },

        /**
         * Switch Image
         */
        switchImage: function($thumbnail) {
            const imageId = $thumbnail.data('image-id');
            const $mainImage = $(this.config.mainImageSelector);
            const $galleryWrapper = $('.woocommerce-product-gallery__wrapper');

            // Update active thumbnail
            $(this.config.thumbnailsSelector).removeClass('active');
            $thumbnail.addClass('active');

            // Find the corresponding main image
            const $targetSlide = $galleryWrapper.find('[data-thumb-id="' + imageId + '"]').closest('.woocommerce-product-gallery__image');

            if ($targetSlide.length) {
                // If using Flexslider or similar
                const index = $targetSlide.index();
                if (typeof $.fn.flexslider !== 'undefined') {
                    $galleryWrapper.closest('.woocommerce-product-gallery').data('flexslider').flexAnimate(index);
                } else {
                    // Simple show/hide
                    $galleryWrapper.find('.woocommerce-product-gallery__image').hide();
                    $targetSlide.show();
                }
            } else {
                // Fallback: update main image src
                const newSrc = $thumbnail.find('img').attr('src').replace(/-\d+x\d+/, '');
                const newSrcFull = newSrc.replace(/(-\d+x\d+)?(\.[^.]+)$/, '$2');

                $mainImage.attr('src', newSrcFull);
                $mainImage.closest('a').attr('href', newSrcFull);

                // Update zoom if enabled
                if (this.config.zoomEnabled) {
                    this.updateZoom($mainImage.closest('.woocommerce-product-gallery__image'), newSrcFull);
                }
            }
        },

        /**
         * Initialize Zoom
         */
        initZoom: function() {
            if (!this.config.zoomEnabled) return;

            const $gallery = $('.woocommerce-product-gallery');
            const $images = $gallery.find('.woocommerce-product-gallery__image');

            $images.each(function() {
                const $this = $(this);
                const $img = $this.find('img');
                const zoomSrc = $this.find('a').attr('href') || $img.data('large_image');

                if (zoomSrc) {
                    $this.zoom({
                        url: zoomSrc,
                        touch: false,
                        magnify: 1.5
                    });
                }
            });
        },

        /**
         * Update Zoom
         */
        updateZoom: function($imageWrapper, newSrc) {
            // Remove existing zoom
            $imageWrapper.trigger('zoom.destroy');

            // Re-initialize zoom with new image
            $imageWrapper.zoom({
                url: newSrc,
                touch: false,
                magnify: 1.5
            });
        },

        /**
         * Initialize Lightbox
         */
        initLightbox: function() {
            if (!this.config.lightboxEnabled) return;

            // Check if Magnific Popup is available
            if (typeof $.fn.magnificPopup !== 'undefined') {
                $('.woocommerce-product-gallery').magnificPopup({
                    delegate: '.woocommerce-product-gallery__image a',
                    type: 'image',
                    gallery: {
                        enabled: true,
                        navigateByImgClick: true,
                        preload: [0, 1]
                    },
                    image: {
                        titleSrc: function(item) {
                            return item.el.closest('.woocommerce-product-gallery__image').find('img').attr('alt');
                        }
                    },
                    mainClass: 'tb-lightbox-popup',
                    removalDelay: 300
                });
            }
        },

        /**
         * Open Custom Lightbox
         */
        openLightbox: function($trigger) {
            // If Magnific Popup is not available, use custom lightbox
            if (typeof $.fn.magnificPopup !== 'undefined') return;

            const images = [];
            let currentIndex = 0;

            $('.woocommerce-product-gallery__image a').each(function(index) {
                images.push({
                    src: $(this).attr('href'),
                    alt: $(this).find('img').attr('alt')
                });

                if ($(this).is($trigger)) {
                    currentIndex = index;
                }
            });

            this.currentLightboxImages = images;
            this.currentLightboxIndex = currentIndex;

            this.renderLightbox();
        },

        /**
         * Render Custom Lightbox
         */
        renderLightbox: function() {
            const self = this;
            const image = this.currentLightboxImages[this.currentLightboxIndex];

            // Remove existing lightbox
            $('.tb-lightbox').remove();

            // Create lightbox HTML
            const $lightbox = $(`
                <div class="tb-lightbox">
                    <div class="tb-lightbox-overlay"></div>
                    <div class="tb-lightbox-content">
                        <button class="tb-lightbox-close"><i class="fas fa-times"></i></button>
                        <button class="tb-lightbox-prev"><i class="fas fa-chevron-left"></i></button>
                        <button class="tb-lightbox-next"><i class="fas fa-chevron-right"></i></button>
                        <div class="tb-lightbox-image">
                            <img src="${image.src}" alt="${image.alt}">
                        </div>
                        <div class="tb-lightbox-counter">
                            <span class="current">${this.currentLightboxIndex + 1}</span> /
                            <span class="total">${this.currentLightboxImages.length}</span>
                        </div>
                    </div>
                </div>
            `);

            $('body').append($lightbox);

            // Show lightbox
            setTimeout(function() {
                $lightbox.addClass('active');
            }, 10);

            // Bind events
            $lightbox.find('.tb-lightbox-close, .tb-lightbox-overlay').on('click', function() {
                self.closeLightbox();
            });

            $lightbox.find('.tb-lightbox-prev').on('click', function() {
                self.lightboxPrev();
            });

            $lightbox.find('.tb-lightbox-next').on('click', function() {
                self.lightboxNext();
            });

            // Hide prev/next if single image
            if (this.currentLightboxImages.length <= 1) {
                $lightbox.find('.tb-lightbox-prev, .tb-lightbox-next').hide();
            }

            // Prevent body scroll
            $('body').addClass('lightbox-open');
        },

        /**
         * Close Lightbox
         */
        closeLightbox: function() {
            const $lightbox = $('.tb-lightbox');
            $lightbox.removeClass('active');
            setTimeout(function() {
                $lightbox.remove();
            }, 300);
            $('body').removeClass('lightbox-open');
        },

        /**
         * Lightbox Previous
         */
        lightboxPrev: function() {
            this.currentLightboxIndex--;
            if (this.currentLightboxIndex < 0) {
                this.currentLightboxIndex = this.currentLightboxImages.length - 1;
            }
            this.updateLightboxImage();
        },

        /**
         * Lightbox Next
         */
        lightboxNext: function() {
            this.currentLightboxIndex++;
            if (this.currentLightboxIndex >= this.currentLightboxImages.length) {
                this.currentLightboxIndex = 0;
            }
            this.updateLightboxImage();
        },

        /**
         * Update Lightbox Image
         */
        updateLightboxImage: function() {
            const image = this.currentLightboxImages[this.currentLightboxIndex];
            const $lightbox = $('.tb-lightbox');

            $lightbox.find('.tb-lightbox-image img').attr('src', image.src).attr('alt', image.alt);
            $lightbox.find('.tb-lightbox-counter .current').text(this.currentLightboxIndex + 1);
        },

        /**
         * Show Gallery (Remove initial opacity)
         */
        showGallery: function() {
            $('.woocommerce-product-gallery').css('opacity', 1);
        }
    };

    /**
     * Variation Gallery
     */
    const VariationGallery = {

        /**
         * Initialize
         */
        init: function() {
            if (!$('.variations_form').length) return;

            this.bindEvents();
        },

        /**
         * Bind Events
         */
        bindEvents: function() {
            const self = this;

            // On variation change
            $('.variations_form').on('found_variation', function(e, variation) {
                self.updateGallery(variation);
            });

            // On reset
            $('.variations_form').on('reset_image', function() {
                self.resetGallery();
            });
        },

        /**
         * Update Gallery with Variation Image
         */
        updateGallery: function(variation) {
            if (!variation.image || !variation.image.full_src) return;

            const $mainImage = $('.woocommerce-product-gallery__image').first();
            const $img = $mainImage.find('img');
            const $link = $mainImage.find('a');

            // Store original image data
            if (!$mainImage.data('original-image')) {
                $mainImage.data('original-image', {
                    src: $img.attr('src'),
                    srcset: $img.attr('srcset'),
                    sizes: $img.attr('sizes'),
                    href: $link.attr('href')
                });
            }

            // Update image
            $img.attr('src', variation.image.src);
            $img.attr('srcset', variation.image.srcset || '');
            $img.attr('sizes', variation.image.sizes || '');
            $link.attr('href', variation.image.full_src);

            // Update zoom if enabled
            if (ProductGallery.config.zoomEnabled) {
                ProductGallery.updateZoom($mainImage, variation.image.full_src);
            }
        },

        /**
         * Reset Gallery to Original
         */
        resetGallery: function() {
            const $mainImage = $('.woocommerce-product-gallery__image').first();
            const original = $mainImage.data('original-image');

            if (!original) return;

            const $img = $mainImage.find('img');
            const $link = $mainImage.find('a');

            $img.attr('src', original.src);
            $img.attr('srcset', original.srcset || '');
            $img.attr('sizes', original.sizes || '');
            $link.attr('href', original.href);

            // Update zoom
            if (ProductGallery.config.zoomEnabled) {
                ProductGallery.updateZoom($mainImage, original.href);
            }
        }
    };

    /**
     * Document Ready
     */
    $(function() {
        ProductGallery.init();
        VariationGallery.init();
    });

    // Re-initialize on window load (for images that load late)
    $(window).on('load', function() {
        ProductGallery.showGallery();
    });

})(jQuery);

/**
 * Lightbox Styles (injected dynamically)
 */
(function() {
    const style = document.createElement('style');
    style.textContent = `
        .tb-lightbox {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 99999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .tb-lightbox.active {
            opacity: 1;
            visibility: visible;
        }

        .tb-lightbox-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.9);
        }

        .tb-lightbox-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            max-width: 90%;
            max-height: 90%;
        }

        .tb-lightbox-image {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .tb-lightbox-image img {
            max-width: 100%;
            max-height: 80vh;
            object-fit: contain;
        }

        .tb-lightbox-close {
            position: absolute;
            top: -40px;
            right: 0;
            background: none;
            border: none;
            color: #fff;
            font-size: 24px;
            cursor: pointer;
            padding: 10px;
            transition: opacity 0.3s ease;
        }

        .tb-lightbox-close:hover {
            opacity: 0.7;
        }

        .tb-lightbox-prev,
        .tb-lightbox-next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: #fff;
            font-size: 20px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .tb-lightbox-prev:hover,
        .tb-lightbox-next:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .tb-lightbox-prev {
            left: -70px;
        }

        .tb-lightbox-next {
            right: -70px;
        }

        .tb-lightbox-counter {
            position: absolute;
            bottom: -30px;
            left: 50%;
            transform: translateX(-50%);
            color: #fff;
            font-size: 14px;
        }

        body.lightbox-open {
            overflow: hidden;
        }

        @media (max-width: 768px) {
            .tb-lightbox-prev {
                left: 10px;
            }

            .tb-lightbox-next {
                right: 10px;
            }
        }
    `;
    document.head.appendChild(style);
})();
