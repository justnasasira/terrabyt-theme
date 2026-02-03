/**
 * AJAX Cart JavaScript
 *
 * @package Terrabyt
 */

(function($) {
    'use strict';

    /**
     * AJAX Cart Object
     */
    const AjaxCart = {

        /**
         * Initialize
         */
        init: function() {
            this.bindEvents();
        },

        /**
         * Bind Events
         */
        bindEvents: function() {
            // Add to cart from product loop
            $(document).on('click', '.tb-add-to-cart-btn', this.addToCart.bind(this));

            // Add to cart from single product
            $(document).on('submit', '.single_add_to_cart_button', this.singleAddToCart.bind(this));

            // Update cart quantity
            $(document).on('change', '.woocommerce-cart-form .qty', this.updateCartItem.bind(this));

            // Remove from cart
            $(document).on('click', '.remove_from_cart_button', this.removeFromCart.bind(this));

            // Mini cart toggle
            $(document).on('click', '.tb-cart-toggle', this.toggleMiniCart.bind(this));

            // Close mini cart
            $(document).on('click', '.tb-mini-cart-close, .tb-mini-cart-overlay', this.closeMiniCart);
        },

        /**
         * Add to Cart (Loop)
         */
        addToCart: function(e) {
            e.preventDefault();

            const $btn = $(e.currentTarget);
            const productId = $btn.data('product-id');
            const quantity = $btn.data('quantity') || 1;

            if ($btn.hasClass('loading')) return;

            $btn.addClass('loading');

            $.ajax({
                url: terrabyt_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'terrabyt_add_to_cart',
                    nonce: terrabyt_ajax.nonce,
                    product_id: productId,
                    quantity: quantity
                },
                success: function(response) {
                    $btn.removeClass('loading');

                    if (response.success) {
                        // Update cart count
                        AjaxCart.updateCartCount(response.data.cart_count);

                        // Show success message
                        AjaxCart.showNotification('success', response.data.message);

                        // Update mini cart
                        AjaxCart.refreshMiniCart();

                        // Add "added" class
                        $btn.addClass('added');
                        setTimeout(function() {
                            $btn.removeClass('added');
                        }, 2000);

                        // Trigger WooCommerce event
                        $(document.body).trigger('added_to_cart', [response.data.fragments, response.data.cart_hash, $btn]);
                    } else {
                        AjaxCart.showNotification('error', response.data.message);
                    }
                },
                error: function() {
                    $btn.removeClass('loading');
                    AjaxCart.showNotification('error', 'An error occurred. Please try again.');
                }
            });
        },

        /**
         * Single Product Add to Cart
         */
        singleAddToCart: function(e) {
            // Let WooCommerce handle the default submission
            // This is for additional functionality if needed
        },

        /**
         * Update Cart Item Quantity
         */
        updateCartItem: function(e) {
            const $qty = $(e.currentTarget);
            const cartItemKey = $qty.closest('tr').data('cart-item-key') || $qty.attr('name').match(/cart\[([^\]]+)\]/)?.[1];
            const quantity = $qty.val();

            if (!cartItemKey) return;

            $.ajax({
                url: terrabyt_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'terrabyt_update_cart',
                    nonce: terrabyt_ajax.nonce,
                    cart_item_key: cartItemKey,
                    quantity: quantity
                },
                beforeSend: function() {
                    $qty.closest('tr').addClass('loading');
                },
                success: function(response) {
                    if (response.success) {
                        // Update cart totals
                        if (response.data.cart_totals) {
                            $('.cart_totals').html(response.data.cart_totals);
                        }

                        // Update cart count
                        AjaxCart.updateCartCount(response.data.cart_count);

                        // Update fragments
                        if (response.data.fragments) {
                            $.each(response.data.fragments, function(key, value) {
                                $(key).replaceWith(value);
                            });
                        }

                        // Trigger WooCommerce event
                        $(document.body).trigger('updated_cart_totals');
                    }
                    $qty.closest('tr').removeClass('loading');
                },
                error: function() {
                    $qty.closest('tr').removeClass('loading');
                }
            });
        },

        /**
         * Remove Cart Item
         */
        removeFromCart: function(e) {
            e.preventDefault();

            const $btn = $(e.currentTarget);
            const cartItemKey = $btn.data('cart_item_key');

            if (!cartItemKey) return;

            $.ajax({
                url: terrabyt_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'terrabyt_remove_cart_item',
                    nonce: terrabyt_ajax.nonce,
                    cart_item_key: cartItemKey
                },
                beforeSend: function() {
                    $btn.closest('.mini_cart_item, tr').addClass('removing');
                },
                success: function(response) {
                    if (response.success) {
                        // Remove item from DOM
                        $btn.closest('.mini_cart_item, tr').fadeOut(300, function() {
                            $(this).remove();

                            // Check if cart is empty
                            if (response.data.cart_count === 0) {
                                AjaxCart.refreshMiniCart();
                                if ($('.woocommerce-cart-form').length) {
                                    location.reload();
                                }
                            }
                        });

                        // Update cart count
                        AjaxCart.updateCartCount(response.data.cart_count);

                        // Update cart totals
                        if (response.data.cart_totals) {
                            $('.cart_totals').html(response.data.cart_totals);
                        }

                        // Trigger WooCommerce event
                        $(document.body).trigger('removed_from_cart', [response.data.fragments, response.data.cart_hash, $btn]);
                    }
                },
                error: function() {
                    $btn.closest('.mini_cart_item, tr').removeClass('removing');
                }
            });
        },

        /**
         * Toggle Mini Cart
         */
        toggleMiniCart: function(e) {
            e.preventDefault();
            e.stopPropagation();

            const $miniCart = $('.tb-mini-cart');

            if ($miniCart.hasClass('active')) {
                AjaxCart.closeMiniCart();
            } else {
                $miniCart.addClass('active');
                $('body').addClass('mini-cart-open');

                // Refresh mini cart content
                AjaxCart.refreshMiniCart();
            }
        },

        /**
         * Close Mini Cart
         */
        closeMiniCart: function() {
            $('.tb-mini-cart').removeClass('active');
            $('body').removeClass('mini-cart-open');
        },

        /**
         * Refresh Mini Cart
         */
        refreshMiniCart: function() {
            $.ajax({
                url: terrabyt_ajax.ajax_url,
                type: 'POST',
                data: {
                    action: 'terrabyt_get_mini_cart',
                    nonce: terrabyt_ajax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $('.tb-mini-cart-content').html(response.data.html);
                    }
                }
            });
        },

        /**
         * Update Cart Count
         */
        updateCartCount: function(count) {
            const $cartCount = $('.tb-cart-count');

            if ($cartCount.length) {
                $cartCount.text(count);

                // Add animation
                $cartCount.addClass('pulse');
                setTimeout(function() {
                    $cartCount.removeClass('pulse');
                }, 500);
            }
        },

        /**
         * Show Notification
         */
        showNotification: function(type, message) {
            // Remove existing notifications
            $('.tb-notification').remove();

            // Create notification
            const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            const $notification = $(`
                <div class="tb-notification tb-notification-${type}">
                    <i class="fas ${icon}"></i>
                    <span>${message}</span>
                    <button class="tb-notification-close"><i class="fas fa-times"></i></button>
                </div>
            `);

            // Add to body
            $('body').append($notification);

            // Show notification
            setTimeout(function() {
                $notification.addClass('active');
            }, 100);

            // Auto hide after 5 seconds
            setTimeout(function() {
                $notification.removeClass('active');
                setTimeout(function() {
                    $notification.remove();
                }, 300);
            }, 5000);

            // Close button
            $notification.on('click', '.tb-notification-close', function() {
                $notification.removeClass('active');
                setTimeout(function() {
                    $notification.remove();
                }, 300);
            });
        }
    };

    /**
     * Document Ready
     */
    $(function() {
        AjaxCart.init();

        // Listen for WooCommerce events
        $(document.body).on('added_to_cart', function(e, fragments, cart_hash, $button) {
            // Update fragments
            if (fragments) {
                $.each(fragments, function(key, value) {
                    $(key).replaceWith(value);
                });
            }
        });

        $(document.body).on('removed_from_cart', function(e, fragments, cart_hash, $button) {
            // Update fragments
            if (fragments) {
                $.each(fragments, function(key, value) {
                    $(key).replaceWith(value);
                });
            }
        });

        // Close mini cart on escape
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' && $('.tb-mini-cart.active').length) {
                AjaxCart.closeMiniCart();
            }
        });

        // Close mini cart on outside click
        $(document).on('click', function(e) {
            if (!$(e.target).closest('.tb-mini-cart, .tb-cart-toggle').length) {
                if ($('.tb-mini-cart.active').length) {
                    AjaxCart.closeMiniCart();
                }
            }
        });
    });

})(jQuery);

/**
 * Notification Styles (injected dynamically)
 */
(function() {
    const style = document.createElement('style');
    style.textContent = `
        .tb-notification {
            position: fixed;
            top: 100px;
            right: 20px;
            max-width: 350px;
            padding: 15px 20px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 9999;
            transform: translateX(120%);
            transition: transform 0.3s ease;
        }

        .tb-notification.active {
            transform: translateX(0);
        }

        .tb-notification i {
            font-size: 20px;
        }

        .tb-notification-success i {
            color: #28a745;
        }

        .tb-notification-error i {
            color: #dc3545;
        }

        .tb-notification span {
            flex: 1;
            font-size: 14px;
        }

        .tb-notification-close {
            background: none;
            border: none;
            cursor: pointer;
            padding: 5px;
            color: #999;
            transition: color 0.3s ease;
        }

        .tb-notification-close:hover {
            color: #333;
        }

        .tb-cart-count.pulse {
            animation: pulse 0.5s ease;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.3); }
        }

        .mini_cart_item.removing,
        tr.removing {
            opacity: 0.5;
            pointer-events: none;
        }

        tr.loading {
            position: relative;
        }

        tr.loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.7);
        }
    `;
    document.head.appendChild(style);
})();
