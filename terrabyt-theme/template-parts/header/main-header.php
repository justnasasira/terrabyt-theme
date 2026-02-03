<?php
/**
 * Main Header template
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<header id="topsearch" class="tb-header<?php echo get_theme_mod( 'terrabyt_sticky_header', true ) ? ' tb-sticky-header' : ''; ?>">
    <div class="tb-container">
        <div class="tb-header-inner">
            <!-- Mobile Menu Toggle -->
            <button class="tb-mobile-menu-toggle" id="mobileMenuToggle" aria-label="<?php esc_attr_e( 'Toggle menu', 'terrabyt' ); ?>">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <!-- Logo -->
            <div class="tb-logo">
                <?php
                if ( has_custom_logo() ) :
                    the_custom_logo();
                else :
                    ?>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                        <img src="<?php echo esc_url( TERRABYT_URI . '/assets/images/logo.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>">
                    </a>
                <?php endif; ?>
            </div>

            <!-- Search Form -->
            <div class="tb-search-form">
                <form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <input type="search"
                           id="search_query"
                           name="s"
                           placeholder="<?php esc_attr_e( 'What are you looking for?', 'terrabyt' ); ?>"
                           value="<?php echo get_search_query(); ?>"
                           autocomplete="off"
                           aria-label="<?php esc_attr_e( 'Search', 'terrabyt' ); ?>">
                    <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                        <input type="hidden" name="post_type" value="product">
                    <?php endif; ?>
                    <button type="submit" aria-label="<?php esc_attr_e( 'Search', 'terrabyt' ); ?>">
                        <i class="fas fa-search"></i>
                    </button>
                </form>

                <!-- Search Autocomplete Dropdown -->
                <div class="tb-search-autocomplete" id="searchAutocomplete"></div>
            </div>

            <!-- Header Icons -->
            <div class="tb-header-icons">
                <!-- Account -->
                <div class="tb-account-dropdown">
                    <a href="<?php echo class_exists( 'WooCommerce' ) ? esc_url( wc_get_page_permalink( 'myaccount' ) ) : '#'; ?>" class="tb-header-icon">
                        <i class="fas fa-user"></i>
                        <span><?php esc_html_e( 'Your Account', 'terrabyt' ); ?></span>
                    </a>
                    <ul class="dropdown-menu">
                        <?php if ( is_user_logged_in() ) : ?>
                            <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                                <li>
                                    <a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="dropdown-item">
                                        <i class="fas fa-user"></i> <?php esc_html_e( 'My Account', 'terrabyt' ); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>" class="dropdown-item">
                                        <i class="fas fa-box"></i> <?php esc_html_e( 'My Orders', 'terrabyt' ); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-address' ) ); ?>" class="dropdown-item">
                                        <i class="fas fa-map-marker-alt"></i> <?php esc_html_e( 'Addresses', 'terrabyt' ); ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                            <li>
                                <a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt"></i> <?php esc_html_e( 'Logout', 'terrabyt' ); ?>
                                </a>
                            </li>
                        <?php else : ?>
                            <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                                <li>
                                    <a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="dropdown-item">
                                        <i class="fas fa-sign-in-alt"></i> <?php esc_html_e( 'Login', 'terrabyt' ); ?>
                                    </a>
                                </li>
                                <li>
                                    <a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="dropdown-item">
                                        <i class="fas fa-user-plus"></i> <?php esc_html_e( 'Register', 'terrabyt' ); ?>
                                    </a>
                                </li>
                            <?php else : ?>
                                <li>
                                    <a href="<?php echo esc_url( wp_login_url() ); ?>" class="dropdown-item">
                                        <i class="fas fa-sign-in-alt"></i> <?php esc_html_e( 'Login', 'terrabyt' ); ?>
                                    </a>
                                </li>
                            <?php endif; ?>
                        <?php endif; ?>
                    </ul>
                </div>

                <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                    <!-- Mini Cart -->
                    <div class="tb-mini-cart">
                        <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="tb-header-icon">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="count" id="cartCount"><?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?></span>
                            <span><?php esc_html_e( 'Your Cart', 'terrabyt' ); ?></span>
                        </a>

                        <!-- Mini Cart Dropdown -->
                        <div class="tb-mini-cart-dropdown">
                            <div class="tb-mini-cart-header">
                                <h4><?php esc_html_e( 'Shopping Cart', 'terrabyt' ); ?></h4>
                                <span class="tb-mini-cart-count"><?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?> <?php esc_html_e( 'items', 'terrabyt' ); ?></span>
                            </div>

                            <div class="tb-mini-cart-content" id="miniCartContent">
                                <?php if ( WC()->cart->get_cart_contents_count() > 0 ) : ?>
                                    <div class="tb-mini-cart-items">
                                        <?php
                                        foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
                                            $product = $cart_item['data'];
                                            $product_id = $cart_item['product_id'];
                                            $quantity = $cart_item['quantity'];
                                            $product_price = WC()->cart->get_product_price( $product );
                                            $product_permalink = $product->is_visible() ? $product->get_permalink( $cart_item ) : '';
                                            ?>
                                            <div class="tb-mini-cart-item" data-key="<?php echo esc_attr( $cart_item_key ); ?>">
                                                <?php if ( $product_permalink ) : ?>
                                                    <a href="<?php echo esc_url( $product_permalink ); ?>">
                                                        <?php echo wp_kses_post( $product->get_image( 'thumbnail' ) ); ?>
                                                    </a>
                                                <?php else : ?>
                                                    <?php echo wp_kses_post( $product->get_image( 'thumbnail' ) ); ?>
                                                <?php endif; ?>

                                                <div class="tb-mini-cart-item-info">
                                                    <h5 class="tb-mini-cart-item-name">
                                                        <?php if ( $product_permalink ) : ?>
                                                            <a href="<?php echo esc_url( $product_permalink ); ?>">
                                                                <?php echo wp_kses_post( $product->get_name() ); ?>
                                                            </a>
                                                        <?php else : ?>
                                                            <?php echo wp_kses_post( $product->get_name() ); ?>
                                                        <?php endif; ?>
                                                    </h5>
                                                    <p class="tb-mini-cart-item-price">
                                                        <?php echo esc_html( $quantity ); ?> x <?php echo wp_kses_post( $product_price ); ?>
                                                    </p>
                                                </div>

                                                <button class="tb-mini-cart-item-remove" data-key="<?php echo esc_attr( $cart_item_key ); ?>" aria-label="<?php esc_attr_e( 'Remove item', 'terrabyt' ); ?>">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <div class="tb-mini-cart-footer">
                                        <div class="tb-mini-cart-total">
                                            <span><?php esc_html_e( 'Subtotal:', 'terrabyt' ); ?></span>
                                            <span class="amount"><?php echo wp_kses_post( WC()->cart->get_cart_subtotal() ); ?></span>
                                        </div>
                                        <div class="tb-mini-cart-buttons">
                                            <a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="btn btn-view-cart">
                                                <?php esc_html_e( 'View Cart', 'terrabyt' ); ?>
                                            </a>
                                            <a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="btn btn-checkout">
                                                <?php esc_html_e( 'Checkout', 'terrabyt' ); ?>
                                            </a>
                                        </div>
                                    </div>
                                <?php else : ?>
                                    <div class="tb-mini-cart-empty">
                                        <i class="fas fa-shopping-cart"></i>
                                        <p><?php esc_html_e( 'Your cart is empty.', 'terrabyt' ); ?></p>
                                        <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="tb-btn tb-btn-primary tb-btn-sm">
                                            <?php esc_html_e( 'Start Shopping', 'terrabyt' ); ?>
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>
