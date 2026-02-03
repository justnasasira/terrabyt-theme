<?php
/**
 * WooCommerce Functions
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Remove default WooCommerce hooks
 */
function terrabyt_wc_remove_hooks() {
    // Remove default product loop item hooks
    remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
    remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
    remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
    remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
    remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );
    remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
    remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
    remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );

    // Remove default single product hooks
    remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
    remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
    remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
    remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
    remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
    remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );
}
add_action( 'init', 'terrabyt_wc_remove_hooks' );

/**
 * Custom product loop content
 */
function terrabyt_wc_custom_loop_product() {
    get_template_part( 'template-parts/product/product-card' );
}
add_action( 'woocommerce_before_shop_loop_item', 'terrabyt_wc_custom_loop_product' );

/**
 * Add custom shop toolbar
 */
function terrabyt_shop_toolbar_before() {
    ?>
    <div class="tb-shop-toolbar">
        <div class="tb-result-count">
            <?php woocommerce_result_count(); ?>
        </div>
        <div class="tb-shop-controls">
            <div class="tb-view-toggle">
                <button type="button" class="view-grid <?php echo terrabyt_get_view_type() === 'grid' ? 'active' : ''; ?>" data-view="grid" aria-label="<?php esc_attr_e( 'Grid view', 'terrabyt' ); ?>">
                    <i class="fas fa-th-large"></i>
                </button>
                <button type="button" class="view-list <?php echo terrabyt_get_view_type() === 'list' ? 'active' : ''; ?>" data-view="list" aria-label="<?php esc_attr_e( 'List view', 'terrabyt' ); ?>">
                    <i class="fas fa-list"></i>
                </button>
            </div>
            <div class="tb-sort-select">
                <label for="orderby"><?php esc_html_e( 'Sort by:', 'terrabyt' ); ?></label>
                <?php woocommerce_catalog_ordering(); ?>
            </div>
        </div>
    </div>
    <?php
}
add_action( 'woocommerce_before_shop_loop', 'terrabyt_shop_toolbar_before', 20 );

/**
 * Add wrapper classes for product grid
 */
function terrabyt_products_wrapper_start() {
    $view_type = terrabyt_get_view_type();
    $columns = get_theme_mod( 'terrabyt_products_columns', 4 );
    ?>
    <div class="tb-products-wrapper <?php echo esc_attr( $view_type === 'list' ? 'tb-products-list' : 'tb-products-grid' ); ?>" data-columns="<?php echo esc_attr( $columns ); ?>">
    <?php
}
add_action( 'woocommerce_before_shop_loop', 'terrabyt_products_wrapper_start', 30 );

/**
 * Close products wrapper
 */
function terrabyt_products_wrapper_end() {
    echo '</div>';
}
add_action( 'woocommerce_after_shop_loop', 'terrabyt_products_wrapper_end', 5 );

/**
 * Custom pagination
 */
function terrabyt_wc_pagination() {
    echo '<nav class="tb-pagination">';
    woocommerce_pagination();
    echo '</nav>';
}
remove_action( 'woocommerce_after_shop_loop', 'woocommerce_pagination', 10 );
add_action( 'woocommerce_after_shop_loop', 'terrabyt_wc_pagination', 10 );

/**
 * Shop page sidebar
 */
function terrabyt_shop_sidebar() {
    $sidebar_position = get_theme_mod( 'terrabyt_shop_sidebar_position', 'left' );

    if ( $sidebar_position === 'none' ) {
        return;
    }

    get_sidebar( 'shop' );
}

/**
 * Wrap shop content for sidebar layout
 */
function terrabyt_shop_layout_wrapper_start() {
    $sidebar_position = get_theme_mod( 'terrabyt_shop_sidebar_position', 'left' );
    $sidebar_class = $sidebar_position !== 'none' ? 'has-sidebar sidebar-' . $sidebar_position : 'no-sidebar';
    ?>
    <div class="tb-shop-page">
        <div class="tb-container">
            <div class="tb-shop-layout <?php echo esc_attr( $sidebar_class ); ?>">
                <?php
                if ( $sidebar_position === 'left' && is_active_sidebar( 'sidebar-shop' ) ) {
                    terrabyt_shop_sidebar();
                }
                ?>
                <div class="tb-shop-main">
    <?php
}
add_action( 'woocommerce_before_main_content', 'terrabyt_shop_layout_wrapper_start', 5 );

/**
 * Close shop layout wrapper
 */
function terrabyt_shop_layout_wrapper_end() {
    $sidebar_position = get_theme_mod( 'terrabyt_shop_sidebar_position', 'left' );
    ?>
                </div><!-- .tb-shop-main -->
                <?php
                if ( $sidebar_position === 'right' && is_active_sidebar( 'sidebar-shop' ) ) {
                    terrabyt_shop_sidebar();
                }
                ?>
            </div><!-- .tb-shop-layout -->
        </div><!-- .tb-container -->
    </div><!-- .tb-shop-page -->
    <?php
}
add_action( 'woocommerce_after_main_content', 'terrabyt_shop_layout_wrapper_end', 15 );

/**
 * Single product - Add custom content structure
 */
function terrabyt_single_product_layout_start() {
    ?>
    <div class="tb-single-product">
        <div class="tb-container">
            <div class="tb-product-detail">
    <?php
}
add_action( 'woocommerce_before_single_product_summary', 'terrabyt_single_product_layout_start', 5 );

/**
 * Single product - Close layout wrapper
 */
function terrabyt_single_product_layout_end() {
    ?>
            </div><!-- .tb-product-detail -->
        </div><!-- .tb-container -->
    </div><!-- .tb-single-product -->
    <?php
}
add_action( 'woocommerce_after_single_product_summary', 'terrabyt_single_product_layout_end', 5 );

/**
 * Single product - Custom gallery wrapper
 */
function terrabyt_single_product_gallery_wrapper_start() {
    echo '<div class="tb-product-gallery">';
}
add_action( 'woocommerce_before_single_product_summary', 'terrabyt_single_product_gallery_wrapper_start', 15 );

/**
 * Single product - Close gallery wrapper
 */
function terrabyt_single_product_gallery_wrapper_end() {
    echo '</div>';
}
add_action( 'woocommerce_before_single_product_summary', 'terrabyt_single_product_gallery_wrapper_end', 25 );

/**
 * Single product - Custom info wrapper
 */
function terrabyt_single_product_info_wrapper_start() {
    echo '<div class="tb-product-info">';
}
add_action( 'woocommerce_single_product_summary', 'terrabyt_single_product_info_wrapper_start', 1 );

/**
 * Single product - Close info wrapper
 */
function terrabyt_single_product_info_wrapper_end() {
    echo '</div>';
}
add_action( 'woocommerce_single_product_summary', 'terrabyt_single_product_info_wrapper_end', 60 );

/**
 * Add brand to single product
 */
function terrabyt_single_product_brand() {
    global $product;
    $brands = wp_get_post_terms( $product->get_id(), 'product_brand', array( 'fields' => 'names' ) );

    if ( ! empty( $brands ) && ! is_wp_error( $brands ) ) {
        echo '<span class="tb-product-brand">' . esc_html( $brands[0] ) . '</span>';
    }
}
add_action( 'woocommerce_single_product_summary', 'terrabyt_single_product_brand', 3 );

/**
 * Custom single product title
 */
function terrabyt_single_product_title() {
    echo '<h1 class="tb-product-title product_title entry-title">' . esc_html( get_the_title() ) . '</h1>';
}
add_action( 'woocommerce_single_product_summary', 'terrabyt_single_product_title', 5 );

/**
 * Custom single product rating
 */
function terrabyt_single_product_rating() {
    global $product;

    if ( wc_review_ratings_enabled() ) {
        $rating = $product->get_average_rating();
        $count = $product->get_review_count();

        echo terrabyt_star_rating_html( $rating, $count );
    }
}
add_action( 'woocommerce_single_product_summary', 'terrabyt_single_product_rating', 8 );

/**
 * Custom single product price
 */
function terrabyt_single_product_price() {
    global $product;
    ?>
    <div class="tb-product-price">
        <?php echo wp_kses_post( $product->get_price_html() ); ?>

        <?php
        if ( get_theme_mod( 'terrabyt_show_usd_price', true ) && $product->get_price() ) :
            $usd_rate = get_theme_mod( 'terrabyt_usd_rate', 0.27 );
            $usd_price = $product->get_price() * $usd_rate;
            ?>
            <span class="price-usd">$ <?php echo esc_html( number_format( $usd_price, 0 ) ); ?></span>
        <?php endif; ?>

        <?php if ( wc_tax_enabled() && get_theme_mod( 'terrabyt_show_ex_tax', true ) ) : ?>
            <span class="price-tax"><?php esc_html_e( 'Ex Tax:', 'terrabyt' ); ?> <?php echo wp_kses_post( wc_price( wc_get_price_excluding_tax( $product ) ) ); ?></span>
        <?php endif; ?>
    </div>
    <?php
}
add_action( 'woocommerce_single_product_summary', 'terrabyt_single_product_price', 10 );

/**
 * Stock status display
 */
function terrabyt_single_product_stock_status() {
    global $product;
    ?>
    <div class="tb-stock-status <?php echo $product->is_in_stock() ? 'in-stock' : 'out-of-stock'; ?>">
        <?php if ( $product->is_in_stock() ) : ?>
            <i class="fas fa-check-circle"></i>
            <?php
            if ( $product->get_stock_quantity() ) {
                printf(
                    /* translators: %d: stock quantity */
                    esc_html__( '%d in stock', 'terrabyt' ),
                    esc_html( $product->get_stock_quantity() )
                );
            } else {
                esc_html_e( 'In Stock', 'terrabyt' );
            }
            ?>
        <?php else : ?>
            <i class="fas fa-times-circle"></i>
            <?php esc_html_e( 'Out of Stock', 'terrabyt' ); ?>
        <?php endif; ?>
    </div>
    <?php
}
add_action( 'woocommerce_single_product_summary', 'terrabyt_single_product_stock_status', 15 );

/**
 * Custom short description
 */
function terrabyt_single_product_excerpt() {
    global $product;
    $short_description = $product->get_short_description();

    if ( $short_description ) {
        echo '<div class="tb-product-short-description">' . wp_kses_post( $short_description ) . '</div>';
    }
}
add_action( 'woocommerce_single_product_summary', 'terrabyt_single_product_excerpt', 20 );

/**
 * Product meta table
 */
function terrabyt_single_product_meta_table() {
    global $product;

    $meta_fields = array(
        'sku'          => __( 'SKU', 'terrabyt' ),
        'categories'   => __( 'Category', 'terrabyt' ),
        'tags'         => __( 'Tags', 'terrabyt' ),
    );
    ?>
    <div class="tb-product-meta">
        <dl>
            <?php if ( $product->get_sku() ) : ?>
                <div class="tb-product-meta-item">
                    <dt><?php esc_html_e( 'SKU:', 'terrabyt' ); ?></dt>
                    <dd><?php echo esc_html( $product->get_sku() ); ?></dd>
                </div>
            <?php endif; ?>

            <?php
            $categories = wc_get_product_category_list( $product->get_id(), ', ' );
            if ( $categories ) :
                ?>
                <div class="tb-product-meta-item">
                    <dt><?php esc_html_e( 'Category:', 'terrabyt' ); ?></dt>
                    <dd><?php echo wp_kses_post( $categories ); ?></dd>
                </div>
            <?php endif; ?>

            <?php
            $tags = wc_get_product_tag_list( $product->get_id(), ', ' );
            if ( $tags ) :
                ?>
                <div class="tb-product-meta-item">
                    <dt><?php esc_html_e( 'Tags:', 'terrabyt' ); ?></dt>
                    <dd><?php echo wp_kses_post( $tags ); ?></dd>
                </div>
            <?php endif; ?>

            <?php
            $brands = wp_get_post_terms( $product->get_id(), 'product_brand' );
            if ( ! empty( $brands ) && ! is_wp_error( $brands ) ) :
                ?>
                <div class="tb-product-meta-item">
                    <dt><?php esc_html_e( 'Brand:', 'terrabyt' ); ?></dt>
                    <dd>
                        <a href="<?php echo esc_url( get_term_link( $brands[0] ) ); ?>">
                            <?php echo esc_html( $brands[0]->name ); ?>
                        </a>
                    </dd>
                </div>
            <?php endif; ?>
        </dl>
    </div>
    <?php
}
add_action( 'woocommerce_single_product_summary', 'terrabyt_single_product_meta_table', 45 );

/**
 * Wishlist and compare buttons
 */
function terrabyt_single_product_secondary_actions() {
    global $product;
    ?>
    <div class="tb-product-actions-secondary">
        <a href="#" class="add-to-wishlist" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">
            <i class="far fa-heart"></i> <?php esc_html_e( 'Add to Wishlist', 'terrabyt' ); ?>
        </a>
        <a href="#" class="add-to-compare" data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">
            <i class="fas fa-exchange-alt"></i> <?php esc_html_e( 'Compare', 'terrabyt' ); ?>
        </a>
        <?php terrabyt_social_share( $product->get_id() ); ?>
    </div>
    <?php
}
add_action( 'woocommerce_single_product_summary', 'terrabyt_single_product_secondary_actions', 35 );

/**
 * Custom related products
 */
function terrabyt_related_products_args( $args ) {
    $args['posts_per_page'] = 6;
    $args['columns'] = 6;
    return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'terrabyt_related_products_args' );

/**
 * Cart table custom classes
 */
function terrabyt_cart_table_class( $class ) {
    return $class . ' tb-cart-table';
}
add_filter( 'woocommerce_cart_table_class', 'terrabyt_cart_table_class' );

/**
 * Add free shipping progress bar to cart
 */
function terrabyt_free_shipping_progress() {
    $free_shipping_threshold = get_option( 'woocommerce_free_shipping_min_amount', 0 );

    if ( $free_shipping_threshold <= 0 ) {
        return;
    }

    $cart_total = WC()->cart->get_cart_contents_total();
    $remaining = max( 0, $free_shipping_threshold - $cart_total );
    $percentage = min( 100, ( $cart_total / $free_shipping_threshold ) * 100 );
    ?>
    <div class="tb-free-shipping-progress">
        <?php if ( $remaining > 0 ) : ?>
            <p>
                <?php
                printf(
                    /* translators: %s: remaining amount for free shipping */
                    esc_html__( 'Add %s more to get FREE shipping!', 'terrabyt' ),
                    wp_kses_post( wc_price( $remaining ) )
                );
                ?>
            </p>
        <?php else : ?>
            <p><i class="fas fa-check-circle"></i> <?php esc_html_e( 'You qualify for FREE shipping!', 'terrabyt' ); ?></p>
        <?php endif; ?>
        <div class="progress-bar">
            <div class="progress-bar-fill" style="width: <?php echo esc_attr( $percentage ); ?>%;"></div>
        </div>
    </div>
    <?php
}
add_action( 'woocommerce_before_cart_totals', 'terrabyt_free_shipping_progress' );

/**
 * Checkout custom field classes
 */
function terrabyt_checkout_field_classes( $fields ) {
    foreach ( $fields as $field_group => $group_fields ) {
        foreach ( $group_fields as $field_key => $field ) {
            $fields[ $field_group ][ $field_key ]['class'][] = 'tb-form-group';
            $fields[ $field_group ][ $field_key ]['input_class'][] = 'tb-form-control';
        }
    }
    return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'terrabyt_checkout_field_classes' );

/**
 * Custom account navigation items
 */
function terrabyt_account_menu_items( $items ) {
    // Reorder or modify menu items
    $new_items = array();

    if ( isset( $items['dashboard'] ) ) {
        $new_items['dashboard'] = $items['dashboard'];
    }

    if ( isset( $items['orders'] ) ) {
        $new_items['orders'] = $items['orders'];
    }

    if ( isset( $items['downloads'] ) ) {
        $new_items['downloads'] = $items['downloads'];
    }

    if ( isset( $items['edit-address'] ) ) {
        $new_items['edit-address'] = $items['edit-address'];
    }

    if ( isset( $items['edit-account'] ) ) {
        $new_items['edit-account'] = $items['edit-account'];
    }

    if ( isset( $items['customer-logout'] ) ) {
        $new_items['customer-logout'] = $items['customer-logout'];
    }

    return ! empty( $new_items ) ? $new_items : $items;
}
add_filter( 'woocommerce_account_menu_items', 'terrabyt_account_menu_items' );

/**
 * Add icons to account menu
 */
function terrabyt_account_menu_item_classes( $classes, $endpoint ) {
    $icons = array(
        'dashboard'       => 'fa-home',
        'orders'          => 'fa-box',
        'downloads'       => 'fa-download',
        'edit-address'    => 'fa-map-marker-alt',
        'edit-account'    => 'fa-user',
        'customer-logout' => 'fa-sign-out-alt',
    );

    if ( isset( $icons[ $endpoint ] ) ) {
        $classes .= ' menu-item-' . $endpoint;
    }

    return $classes;
}
add_filter( 'woocommerce_account_menu_item_classes', 'terrabyt_account_menu_item_classes', 10, 2 );
