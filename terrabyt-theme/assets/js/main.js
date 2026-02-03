/**
 * Main JavaScript
 *
 * @package Terrabyt
 */

(function($) {
    'use strict';

    /**
     * Terrabyt Main Object
     */
    const Terrabyt = {

        /**
         * Initialize
         */
        init: function() {
            this.bindEvents();
            this.stickyHeader();
            this.mobileMenu();
            this.megaMenu();
            this.searchAutocomplete();
            this.viewToggle();
            this.backToTop();
            this.quantityButtons();
            this.productTabs();
            this.filterSidebar();
            this.accountSidebar();
            this.lazyLoad();
            this.initSliders();
        },

        /**
         * Bind Events
         */
        bindEvents: function() {
            const self = this;

            // Window resize
            $(window).on('resize', self.debounce(function() {
                self.handleResize();
            }, 250));

            // Window scroll
            $(window).on('scroll', self.throttle(function() {
                self.handleScroll();
            }, 100));
        },

        /**
         * Sticky Header
         */
        stickyHeader: function() {
            const $header = $('.tb-header');
            const $headerMain = $('.tb-header-main');
            const headerOffset = $header.offset()?.top || 0;

            if (!$headerMain.length) return;

            $(window).on('scroll', function() {
                if ($(window).scrollTop() > headerOffset + 100) {
                    $headerMain.addClass('is-sticky');
                } else {
                    $headerMain.removeClass('is-sticky');
                }
            });
        },

        /**
         * Mobile Menu
         */
        mobileMenu: function() {
            const $menuToggle = $('.tb-mobile-menu-toggle');
            const $mobileNav = $('.tb-mobile-nav');
            const $overlay = $('.tb-mobile-overlay');
            const $closeBtn = $('.tb-mobile-nav-close');

            // Toggle menu
            $menuToggle.on('click', function(e) {
                e.preventDefault();
                $mobileNav.addClass('active');
                $overlay.addClass('active');
                $('body').addClass('menu-open');
            });

            // Close menu
            const closeMenu = function() {
                $mobileNav.removeClass('active');
                $overlay.removeClass('active');
                $('body').removeClass('menu-open');
            };

            $closeBtn.on('click', closeMenu);
            $overlay.on('click', closeMenu);

            // Escape key
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeMenu();
                }
            });

            // Submenu toggle
            $('.tb-mobile-menu .has-children > a').on('click', function(e) {
                e.preventDefault();
                const $parent = $(this).parent();
                $parent.toggleClass('active');
                $parent.siblings().removeClass('active');
            });
        },

        /**
         * Mega Menu
         */
        megaMenu: function() {
            const $megaToggle = $('.tb-mega-menu-toggle');
            const $megaDropdown = $('.tb-mega-menu-dropdown');

            // Desktop: hover behavior
            if (window.matchMedia('(min-width: 992px)').matches) {
                $megaToggle.parent().on('mouseenter', function() {
                    $megaDropdown.addClass('active');
                }).on('mouseleave', function() {
                    $megaDropdown.removeClass('active');
                });
            }

            // Click toggle
            $megaToggle.on('click', function(e) {
                e.preventDefault();
                $megaDropdown.toggleClass('active');
            });

            // Close on outside click
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.tb-mega-menu').length) {
                    $megaDropdown.removeClass('active');
                }
            });

            // Category hover for subcategories
            $('.tb-mega-menu-category').on('mouseenter', function() {
                $(this).addClass('active').siblings().removeClass('active');
            });
        },

        /**
         * Search Autocomplete
         */
        searchAutocomplete: function() {
            const $searchInput = $('.tb-search-input');
            const $searchResults = $('.tb-search-results');
            let searchTimer;

            if (!$searchInput.length) return;

            $searchInput.on('input', function() {
                const query = $(this).val().trim();

                clearTimeout(searchTimer);

                if (query.length < 2) {
                    $searchResults.removeClass('active').empty();
                    return;
                }

                searchTimer = setTimeout(function() {
                    $.ajax({
                        url: terrabyt_ajax.ajax_url,
                        type: 'POST',
                        data: {
                            action: 'terrabyt_ajax_search',
                            nonce: terrabyt_ajax.nonce,
                            query: query
                        },
                        beforeSend: function() {
                            $searchResults.addClass('loading');
                        },
                        success: function(response) {
                            $searchResults.removeClass('loading');
                            if (response.success) {
                                $searchResults.html(response.data.html).addClass('active');
                            }
                        }
                    });
                }, 300);
            });

            // Close on outside click
            $(document).on('click', function(e) {
                if (!$(e.target).closest('.tb-search-form').length) {
                    $searchResults.removeClass('active');
                }
            });

            // Close on escape
            $searchInput.on('keydown', function(e) {
                if (e.key === 'Escape') {
                    $searchResults.removeClass('active');
                }
            });
        },

        /**
         * View Toggle (Grid/List)
         */
        viewToggle: function() {
            const $toggleBtns = $('.tb-view-toggle button');
            const $wrapper = $('.tb-products-wrapper');

            $toggleBtns.on('click', function() {
                const view = $(this).data('view');

                $toggleBtns.removeClass('active');
                $(this).addClass('active');

                $wrapper
                    .removeClass('tb-products-grid tb-products-list')
                    .addClass('tb-products-' + view);

                // Save preference
                document.cookie = 'terrabyt_view_type=' + view + '; path=/; max-age=31536000';
            });
        },

        /**
         * Back to Top
         */
        backToTop: function() {
            const $backToTop = $('.tb-back-to-top');

            if (!$backToTop.length) {
                // Create button if not exists
                $('body').append('<button class="tb-back-to-top" aria-label="Back to top"><i class="fas fa-chevron-up"></i></button>');
            }

            $(window).on('scroll', function() {
                if ($(this).scrollTop() > 500) {
                    $('.tb-back-to-top').addClass('visible');
                } else {
                    $('.tb-back-to-top').removeClass('visible');
                }
            });

            $(document).on('click', '.tb-back-to-top', function() {
                $('html, body').animate({ scrollTop: 0 }, 500);
            });
        },

        /**
         * Quantity Buttons
         */
        quantityButtons: function() {
            // Add +/- buttons to quantity inputs
            $(document).on('click', '.quantity .minus, .quantity .plus', function(e) {
                e.preventDefault();

                const $btn = $(this);
                const $qty = $btn.closest('.quantity').find('.qty');
                const currentVal = parseFloat($qty.val()) || 0;
                const max = parseFloat($qty.attr('max')) || '';
                const min = parseFloat($qty.attr('min')) || 0;
                const step = parseFloat($qty.attr('step')) || 1;

                if ($btn.hasClass('plus')) {
                    if (max && currentVal >= max) {
                        $qty.val(max);
                    } else {
                        $qty.val(currentVal + step);
                    }
                } else {
                    if (currentVal <= min) {
                        $qty.val(min);
                    } else {
                        $qty.val(currentVal - step);
                    }
                }

                $qty.trigger('change');
            });

            // Wrap quantity inputs with buttons
            $('.quantity:not(.buttons-added)').each(function() {
                const $this = $(this);
                $this.addClass('buttons-added');
                $this.prepend('<button type="button" class="minus" aria-label="Decrease quantity">-</button>');
                $this.append('<button type="button" class="plus" aria-label="Increase quantity">+</button>');
            });
        },

        /**
         * Product Tabs
         */
        productTabs: function() {
            const $tabs = $('.tb-product-tabs, .woocommerce-tabs');

            $tabs.each(function() {
                const $tabNav = $(this).find('.tabs li a, .tb-tabs-nav li a');
                const $tabPanels = $(this).find('.panel, .tb-tab-panel');

                $tabNav.on('click', function(e) {
                    e.preventDefault();

                    const target = $(this).attr('href');

                    $tabNav.parent().removeClass('active');
                    $(this).parent().addClass('active');

                    $tabPanels.removeClass('active').hide();
                    $(target).addClass('active').show();
                });

                // Show first tab by default
                $tabNav.first().trigger('click');
            });
        },

        /**
         * Filter Sidebar (Mobile)
         */
        filterSidebar: function() {
            const $filterToggle = $('.tb-filter-toggle');
            const $sidebar = $('.sidebar-shop');
            const $closeBtn = $('.tb-filter-close');
            const $overlay = $('.tb-mobile-overlay');

            $filterToggle.on('click', function() {
                $sidebar.addClass('active');
                $overlay.addClass('active');
                $('body').addClass('filter-open');
            });

            const closeFilter = function() {
                $sidebar.removeClass('active');
                $overlay.removeClass('active');
                $('body').removeClass('filter-open');
            };

            $closeBtn.on('click', closeFilter);

            $(document).on('click', '.tb-mobile-overlay', function() {
                if ($('body').hasClass('filter-open')) {
                    closeFilter();
                }
            });
        },

        /**
         * Account Sidebar (Mobile)
         */
        accountSidebar: function() {
            const $menuToggle = $('.tb-account-menu-toggle');
            const $sidebar = $('.tb-account-sidebar');
            const $overlay = $('.tb-mobile-overlay');

            $menuToggle.on('click', function() {
                $sidebar.addClass('active');
                $overlay.addClass('active');
                $('body').addClass('account-menu-open');
            });

            $(document).on('click', '.tb-mobile-overlay', function() {
                if ($('body').hasClass('account-menu-open')) {
                    $sidebar.removeClass('active');
                    $overlay.removeClass('active');
                    $('body').removeClass('account-menu-open');
                }
            });
        },

        /**
         * Lazy Load Images
         */
        lazyLoad: function() {
            if ('IntersectionObserver' in window) {
                const lazyImages = document.querySelectorAll('img[data-src]');

                const imageObserver = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            img.src = img.dataset.src;
                            img.classList.remove('lazy');
                            imageObserver.unobserve(img);
                        }
                    });
                });

                lazyImages.forEach(function(img) {
                    imageObserver.observe(img);
                });
            }
        },

        /**
         * Initialize Sliders
         */
        initSliders: function() {
            // Hero Slider
            if ($('.tb-hero-slider .swiper').length) {
                new Swiper('.tb-hero-slider .swiper', {
                    slidesPerView: 1,
                    loop: true,
                    autoplay: {
                        delay: 5000,
                        disableOnInteraction: false
                    },
                    pagination: {
                        el: '.tb-hero-slider .swiper-pagination',
                        clickable: true
                    },
                    navigation: {
                        nextEl: '.tb-hero-slider .swiper-button-next',
                        prevEl: '.tb-hero-slider .swiper-button-prev'
                    }
                });
            }

            // Products Carousel
            if ($('.tb-products-carousel .swiper').length) {
                $('.tb-products-carousel .swiper').each(function() {
                    new Swiper(this, {
                        slidesPerView: 2,
                        spaceBetween: 15,
                        loop: false,
                        navigation: {
                            nextEl: $(this).closest('.tb-products-carousel').find('.swiper-button-next')[0],
                            prevEl: $(this).closest('.tb-products-carousel').find('.swiper-button-prev')[0]
                        },
                        breakpoints: {
                            576: {
                                slidesPerView: 3
                            },
                            768: {
                                slidesPerView: 4
                            },
                            992: {
                                slidesPerView: 5
                            },
                            1200: {
                                slidesPerView: 6,
                                spaceBetween: 20
                            }
                        }
                    });
                });
            }

            // Brands Slider
            if ($('.tb-brands-slider .swiper').length) {
                new Swiper('.tb-brands-slider .swiper', {
                    slidesPerView: 3,
                    spaceBetween: 20,
                    loop: true,
                    autoplay: {
                        delay: 3000,
                        disableOnInteraction: false
                    },
                    breakpoints: {
                        576: {
                            slidesPerView: 4
                        },
                        768: {
                            slidesPerView: 5
                        },
                        992: {
                            slidesPerView: 6
                        },
                        1200: {
                            slidesPerView: 8
                        }
                    }
                });
            }
        },

        /**
         * Handle Window Resize
         */
        handleResize: function() {
            // Close mobile menu on resize to desktop
            if (window.matchMedia('(min-width: 992px)').matches) {
                $('.tb-mobile-nav, .tb-mobile-overlay').removeClass('active');
                $('body').removeClass('menu-open filter-open account-menu-open');
            }
        },

        /**
         * Handle Window Scroll
         */
        handleScroll: function() {
            // Add class to body when scrolled
            if ($(window).scrollTop() > 50) {
                $('body').addClass('is-scrolled');
            } else {
                $('body').removeClass('is-scrolled');
            }
        },

        /**
         * Debounce Function
         */
        debounce: function(func, wait) {
            let timeout;
            return function executedFunction(...args) {
                const later = () => {
                    clearTimeout(timeout);
                    func(...args);
                };
                clearTimeout(timeout);
                timeout = setTimeout(later, wait);
            };
        },

        /**
         * Throttle Function
         */
        throttle: function(func, limit) {
            let inThrottle;
            return function(...args) {
                if (!inThrottle) {
                    func.apply(this, args);
                    inThrottle = true;
                    setTimeout(() => inThrottle = false, limit);
                }
            };
        }
    };

    /**
     * Quick View Functionality
     */
    const QuickView = {

        init: function() {
            this.bindEvents();
        },

        bindEvents: function() {
            $(document).on('click', '.quick-view-btn', this.openQuickView.bind(this));
            $(document).on('click', '.tb-quick-view-close, .tb-quick-view-overlay', this.closeQuickView);
            $(document).on('keydown', this.handleKeydown.bind(this));
        },

        openQuickView: function(e) {
            e.preventDefault();
            const productId = $(e.currentTarget).data('product-id');

            $.ajax({
                url: terrabyt_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'terrabyt_quick_view',
                    nonce: terrabyt_ajax.nonce,
                    product_id: productId
                },
                beforeSend: function() {
                    $('body').append('<div class="tb-loading-overlay"><div class="tb-spinner"></div></div>');
                },
                success: function(response) {
                    $('.tb-loading-overlay').remove();
                    if (response.success) {
                        $('body').append(response.data.html);
                        $('.tb-quick-view-modal').addClass('active');
                        $('body').addClass('quick-view-open');
                    }
                },
                error: function() {
                    $('.tb-loading-overlay').remove();
                }
            });
        },

        closeQuickView: function() {
            $('.tb-quick-view-modal').removeClass('active');
            setTimeout(function() {
                $('.tb-quick-view-modal').remove();
            }, 300);
            $('body').removeClass('quick-view-open');
        },

        handleKeydown: function(e) {
            if (e.key === 'Escape' && $('.tb-quick-view-modal.active').length) {
                this.closeQuickView();
            }
        }
    };

    /**
     * Wishlist Functionality
     */
    const Wishlist = {

        init: function() {
            this.bindEvents();
        },

        bindEvents: function() {
            $(document).on('click', '.add-to-wishlist', this.toggleWishlist.bind(this));
        },

        toggleWishlist: function(e) {
            e.preventDefault();
            const $btn = $(e.currentTarget);
            const productId = $btn.data('product-id');

            $btn.addClass('loading');

            // For now, just toggle active class
            // Full wishlist functionality requires additional plugin or custom implementation
            setTimeout(function() {
                $btn.removeClass('loading').toggleClass('active');

                if ($btn.hasClass('active')) {
                    $btn.find('i').removeClass('far').addClass('fas');
                } else {
                    $btn.find('i').removeClass('fas').addClass('far');
                }
            }, 500);
        }
    };

    /**
     * Compare Functionality
     */
    const Compare = {

        init: function() {
            this.bindEvents();
        },

        bindEvents: function() {
            $(document).on('click', '.add-to-compare', this.toggleCompare.bind(this));
        },

        toggleCompare: function(e) {
            e.preventDefault();
            const $btn = $(e.currentTarget);
            const productId = $btn.data('product-id');

            $btn.addClass('loading');

            // Basic toggle functionality
            setTimeout(function() {
                $btn.removeClass('loading').toggleClass('active');
            }, 500);
        }
    };

    /**
     * Document Ready
     */
    $(function() {
        Terrabyt.init();
        QuickView.init();
        Wishlist.init();
        Compare.init();
    });

})(jQuery);
