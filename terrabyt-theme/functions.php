<?php
/**
 * Terrabyt Theme Functions
 *
 * @package Terrabyt
 * @version 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Define Constants
 */
define( 'TERRABYT_VERSION', '1.0.0' );
define( 'TERRABYT_DIR', get_template_directory() );
define( 'TERRABYT_URI', get_template_directory_uri() );

/**
 * Theme Setup
 */
function terrabyt_setup() {
    // Make theme available for translation
    load_theme_textdomain( 'terrabyt', TERRABYT_DIR . '/languages' );

    // Add default posts and comments RSS feed links
    add_theme_support( 'automatic-feed-links' );

    // Let WordPress manage the document title
    add_theme_support( 'title-tag' );

    // Enable support for Post Thumbnails
    add_theme_support( 'post-thumbnails' );

    // Custom image sizes
    add_image_size( 'terrabyt-product-thumb', 300, 300, false );
    add_image_size( 'terrabyt-product-large', 600, 600, false );
    add_image_size( 'terrabyt-category', 400, 400, true );
    add_image_size( 'terrabyt-banner', 1400, 500, true );

    // Register navigation menus
    register_nav_menus( array(
        'primary'       => esc_html__( 'Primary Menu', 'terrabyt' ),
        'categories'    => esc_html__( 'Categories Menu', 'terrabyt' ),
        'footer'        => esc_html__( 'Footer Menu', 'terrabyt' ),
        'footer-links'  => esc_html__( 'Footer Quick Links', 'terrabyt' ),
        'mobile'        => esc_html__( 'Mobile Menu', 'terrabyt' ),
    ) );

    // HTML5 support
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );

    // Custom logo support
    add_theme_support( 'custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ) );

    // Add support for responsive embedded content
    add_theme_support( 'responsive-embeds' );

    // Add support for block styles
    add_theme_support( 'wp-block-styles' );

    // Add support for wide alignment
    add_theme_support( 'align-wide' );

    // Selective refresh for widgets
    add_theme_support( 'customize-selective-refresh-widgets' );
}
add_action( 'after_setup_theme', 'terrabyt_setup' );

/**
 * Set content width
 */
function terrabyt_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'terrabyt_content_width', 1140 );
}
add_action( 'after_setup_theme', 'terrabyt_content_width', 0 );

/**
 * Register widget areas
 */
function terrabyt_widgets_init() {
    register_sidebar( array(
        'name'          => esc_html__( 'Main Sidebar', 'terrabyt' ),
        'id'            => 'sidebar-1',
        'description'   => esc_html__( 'Add widgets here to appear in the main sidebar.', 'terrabyt' ),
        'before_widget' => '<div id="%1$s" class="tb-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="tb-widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Shop Sidebar', 'terrabyt' ),
        'id'            => 'sidebar-shop',
        'description'   => esc_html__( 'Add widgets here to appear in the shop sidebar.', 'terrabyt' ),
        'before_widget' => '<div id="%1$s" class="tb-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="tb-widget-title">',
        'after_title'   => '</h3>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 1', 'terrabyt' ),
        'id'            => 'footer-1',
        'description'   => esc_html__( 'Add widgets here for footer column 1.', 'terrabyt' ),
        'before_widget' => '<div id="%1$s" class="tb-footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h5>',
        'after_title'   => '</h5>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 2', 'terrabyt' ),
        'id'            => 'footer-2',
        'description'   => esc_html__( 'Add widgets here for footer column 2.', 'terrabyt' ),
        'before_widget' => '<div id="%1$s" class="tb-footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h5>',
        'after_title'   => '</h5>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 3', 'terrabyt' ),
        'id'            => 'footer-3',
        'description'   => esc_html__( 'Add widgets here for footer column 3.', 'terrabyt' ),
        'before_widget' => '<div id="%1$s" class="tb-footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h5>',
        'after_title'   => '</h5>',
    ) );

    register_sidebar( array(
        'name'          => esc_html__( 'Footer Column 4', 'terrabyt' ),
        'id'            => 'footer-4',
        'description'   => esc_html__( 'Add widgets here for footer column 4.', 'terrabyt' ),
        'before_widget' => '<div id="%1$s" class="tb-footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h5>',
        'after_title'   => '</h5>',
    ) );
}
add_action( 'widgets_init', 'terrabyt_widgets_init' );

/**
 * Enqueue scripts and styles
 */
function terrabyt_scripts() {
    // Google Fonts
    wp_enqueue_style( 'terrabyt-fonts', 'https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700&display=swap', array(), null );

    // Font Awesome
    wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css', array(), '6.4.2' );

    // Swiper
    wp_enqueue_style( 'swiper', 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css', array(), '10.0.0' );
    wp_enqueue_script( 'swiper', 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js', array(), '10.0.0', true );

    // Magnific Popup
    wp_enqueue_style( 'magnific-popup', 'https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/magnific-popup.min.css', array(), '1.1.0' );
    wp_enqueue_script( 'magnific-popup', 'https://cdnjs.cloudflare.com/ajax/libs/magnific-popup.js/1.1.0/jquery.magnific-popup.min.js', array( 'jquery' ), '1.1.0', true );

    // Main stylesheet
    wp_enqueue_style( 'terrabyt-style', get_stylesheet_uri(), array(), TERRABYT_VERSION );

    // Custom CSS
    wp_enqueue_style( 'terrabyt-custom', TERRABYT_URI . '/assets/css/custom.css', array( 'terrabyt-style' ), TERRABYT_VERSION );

    // WooCommerce styles
    if ( class_exists( 'WooCommerce' ) ) {
        wp_enqueue_style( 'terrabyt-woocommerce', TERRABYT_URI . '/assets/css/woocommerce.css', array( 'terrabyt-style' ), TERRABYT_VERSION );
    }

    // Responsive CSS
    wp_enqueue_style( 'terrabyt-responsive', TERRABYT_URI . '/assets/css/responsive.css', array( 'terrabyt-style' ), TERRABYT_VERSION );

    // Main JavaScript
    wp_enqueue_script( 'terrabyt-main', TERRABYT_URI . '/assets/js/main.js', array( 'jquery', 'swiper', 'magnific-popup' ), TERRABYT_VERSION, true );

    // AJAX Cart
    if ( class_exists( 'WooCommerce' ) ) {
        wp_enqueue_script( 'terrabyt-ajax-cart', TERRABYT_URI . '/assets/js/ajax-cart.js', array( 'jquery', 'wc-cart-fragments' ), TERRABYT_VERSION, true );

        wp_localize_script( 'terrabyt-ajax-cart', 'terrabyt_ajax', array(
            'ajax_url'    => admin_url( 'admin-ajax.php' ),
            'wc_ajax_url' => WC_AJAX::get_endpoint( '%%endpoint%%' ),
            'nonce'       => wp_create_nonce( 'terrabyt-ajax-nonce' ),
            'i18n'        => array(
                'added_to_cart'     => esc_html__( 'Product added to cart!', 'terrabyt' ),
                'view_cart'         => esc_html__( 'View Cart', 'terrabyt' ),
                'error'             => esc_html__( 'Something went wrong. Please try again.', 'terrabyt' ),
                'loading'           => esc_html__( 'Loading...', 'terrabyt' ),
                'quantity_error'    => esc_html__( 'Please enter a valid quantity.', 'terrabyt' ),
            ),
            'cart_url'    => wc_get_cart_url(),
            'checkout_url' => wc_get_checkout_url(),
        ) );

        // Product Gallery
        wp_enqueue_script( 'terrabyt-product-gallery', TERRABYT_URI . '/assets/js/product-gallery.js', array( 'jquery', 'magnific-popup' ), TERRABYT_VERSION, true );
    }

    // Comment reply script
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'terrabyt_scripts' );

/**
 * Add preconnect for external resources
 */
function terrabyt_resource_hints( $urls, $relation_type ) {
    if ( 'preconnect' === $relation_type ) {
        $urls[] = array(
            'href' => 'https://fonts.googleapis.com',
        );
        $urls[] = array(
            'href' => 'https://fonts.gstatic.com',
            'crossorigin',
        );
        $urls[] = array(
            'href' => 'https://cdnjs.cloudflare.com',
        );
    }
    return $urls;
}
add_filter( 'wp_resource_hints', 'terrabyt_resource_hints', 10, 2 );

/**
 * WooCommerce Support
 */
function terrabyt_woocommerce_support() {
    add_theme_support( 'woocommerce', array(
        'thumbnail_image_width' => 300,
        'single_image_width'    => 600,
        'product_grid'          => array(
            'default_rows'    => 4,
            'min_rows'        => 1,
            'max_rows'        => 10,
            'default_columns' => 4,
            'min_columns'     => 2,
            'max_columns'     => 6,
        ),
    ) );

    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'terrabyt_woocommerce_support' );

/**
 * Modify WooCommerce wrapper
 */
function terrabyt_woocommerce_wrapper_before() {
    echo '<div id="primary" class="tb-shop-content">';
    echo '<main id="main" class="site-main">';
}

function terrabyt_woocommerce_wrapper_after() {
    echo '</main>';
    echo '</div>';
}

remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
add_action( 'woocommerce_before_main_content', 'terrabyt_woocommerce_wrapper_before' );
add_action( 'woocommerce_after_main_content', 'terrabyt_woocommerce_wrapper_after' );

/**
 * Modify products per page
 */
function terrabyt_products_per_page( $cols ) {
    return get_theme_mod( 'terrabyt_products_per_page', 12 );
}
add_filter( 'loop_shop_per_page', 'terrabyt_products_per_page', 20 );

/**
 * Modify loop columns
 */
function terrabyt_loop_columns() {
    return get_theme_mod( 'terrabyt_products_columns', 4 );
}
add_filter( 'loop_shop_columns', 'terrabyt_loop_columns' );

/**
 * Remove default WooCommerce breadcrumbs
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

/**
 * Custom WooCommerce breadcrumbs
 */
function terrabyt_woocommerce_breadcrumbs() {
    return array(
        'delimiter'   => '',
        'wrap_before' => '<nav class="tb-breadcrumbs"><div class="tb-container"><ol class="tb-breadcrumbs-list" itemscope itemtype="https://schema.org/BreadcrumbList">',
        'wrap_after'  => '</ol></div></nav>',
        'before'      => '<li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">',
        'after'       => '</li>',
        'home'        => _x( 'Home', 'breadcrumb', 'terrabyt' ),
    );
}
add_filter( 'woocommerce_breadcrumb_defaults', 'terrabyt_woocommerce_breadcrumbs' );

/**
 * Add custom breadcrumbs position
 */
function terrabyt_output_breadcrumbs() {
    if ( function_exists( 'woocommerce_breadcrumb' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
        woocommerce_breadcrumb();
    }
}
add_action( 'terrabyt_breadcrumbs', 'terrabyt_output_breadcrumbs' );

/**
 * Include required files
 */
require TERRABYT_DIR . '/inc/template-functions.php';
require TERRABYT_DIR . '/inc/template-tags.php';
require TERRABYT_DIR . '/inc/customizer.php';

if ( class_exists( 'WooCommerce' ) ) {
    require TERRABYT_DIR . '/inc/woocommerce-functions.php';
}

// Walker classes
require TERRABYT_DIR . '/inc/walkers/class-nav-walker.php';

// Demo Importer
require TERRABYT_DIR . '/inc/class-demo-importer.php';

/**
 * AJAX Search functionality
 */
function terrabyt_ajax_search() {
    check_ajax_referer( 'terrabyt-ajax-nonce', 'nonce' );

    $search_term = isset( $_GET['term'] ) ? sanitize_text_field( wp_unslash( $_GET['term'] ) ) : '';

    if ( strlen( $search_term ) < 2 ) {
        wp_send_json_error();
    }

    $args = array(
        'post_type'      => 'product',
        'post_status'    => 'publish',
        's'              => $search_term,
        'posts_per_page' => 10,
    );

    $query = new WP_Query( $args );
    $results = array();

    if ( $query->have_posts() ) {
        while ( $query->have_posts() ) {
            $query->the_post();
            global $product;

            $results[] = array(
                'id'        => get_the_ID(),
                'name'      => get_the_title(),
                'url'       => get_permalink(),
                'image'     => get_the_post_thumbnail_url( get_the_ID(), 'thumbnail' ),
                'price'     => $product ? $product->get_price_html() : '',
            );
        }
        wp_reset_postdata();
    }

    wp_send_json_success( $results );
}
add_action( 'wp_ajax_terrabyt_search', 'terrabyt_ajax_search' );
add_action( 'wp_ajax_nopriv_terrabyt_search', 'terrabyt_ajax_search' );

/**
 * AJAX Add to cart
 */
function terrabyt_ajax_add_to_cart() {
    check_ajax_referer( 'terrabyt-ajax-nonce', 'nonce' );

    $product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
    $quantity = isset( $_POST['quantity'] ) ? absint( $_POST['quantity'] ) : 1;

    if ( ! $product_id ) {
        wp_send_json_error( array( 'message' => __( 'Invalid product.', 'terrabyt' ) ) );
    }

    $product = wc_get_product( $product_id );

    if ( ! $product ) {
        wp_send_json_error( array( 'message' => __( 'Product not found.', 'terrabyt' ) ) );
    }

    // Check stock
    if ( ! $product->is_in_stock() ) {
        wp_send_json_error( array( 'message' => __( 'Product is out of stock.', 'terrabyt' ) ) );
    }

    // Add to cart
    $cart_item_key = WC()->cart->add_to_cart( $product_id, $quantity );

    if ( $cart_item_key ) {
        wp_send_json_success( array(
            'message'      => __( 'Product added to cart!', 'terrabyt' ),
            'cart_count'   => WC()->cart->get_cart_contents_count(),
            'cart_total'   => WC()->cart->get_cart_total(),
            'cart_url'     => wc_get_cart_url(),
            'checkout_url' => wc_get_checkout_url(),
        ) );
    } else {
        wp_send_json_error( array( 'message' => __( 'Could not add to cart.', 'terrabyt' ) ) );
    }
}
add_action( 'wp_ajax_terrabyt_add_to_cart', 'terrabyt_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_terrabyt_add_to_cart', 'terrabyt_ajax_add_to_cart' );

/**
 * AJAX Update cart item quantity
 */
function terrabyt_ajax_update_cart_quantity() {
    check_ajax_referer( 'terrabyt-ajax-nonce', 'nonce' );

    $cart_item_key = isset( $_POST['cart_item_key'] ) ? sanitize_text_field( wp_unslash( $_POST['cart_item_key'] ) ) : '';
    $quantity = isset( $_POST['quantity'] ) ? absint( $_POST['quantity'] ) : 0;

    if ( ! $cart_item_key ) {
        wp_send_json_error( array( 'message' => __( 'Invalid cart item.', 'terrabyt' ) ) );
    }

    if ( $quantity === 0 ) {
        WC()->cart->remove_cart_item( $cart_item_key );
    } else {
        WC()->cart->set_quantity( $cart_item_key, $quantity );
    }

    WC()->cart->calculate_totals();

    wp_send_json_success( array(
        'message'    => __( 'Cart updated.', 'terrabyt' ),
        'cart_count' => WC()->cart->get_cart_contents_count(),
        'cart_total' => WC()->cart->get_cart_total(),
        'subtotal'   => WC()->cart->get_cart_subtotal(),
    ) );
}
add_action( 'wp_ajax_terrabyt_update_cart_quantity', 'terrabyt_ajax_update_cart_quantity' );
add_action( 'wp_ajax_nopriv_terrabyt_update_cart_quantity', 'terrabyt_ajax_update_cart_quantity' );

/**
 * AJAX Remove cart item
 */
function terrabyt_ajax_remove_cart_item() {
    check_ajax_referer( 'terrabyt-ajax-nonce', 'nonce' );

    $cart_item_key = isset( $_POST['cart_item_key'] ) ? sanitize_text_field( wp_unslash( $_POST['cart_item_key'] ) ) : '';

    if ( ! $cart_item_key ) {
        wp_send_json_error( array( 'message' => __( 'Invalid cart item.', 'terrabyt' ) ) );
    }

    WC()->cart->remove_cart_item( $cart_item_key );
    WC()->cart->calculate_totals();

    wp_send_json_success( array(
        'message'    => __( 'Item removed from cart.', 'terrabyt' ),
        'cart_count' => WC()->cart->get_cart_contents_count(),
        'cart_total' => WC()->cart->get_cart_total(),
    ) );
}
add_action( 'wp_ajax_terrabyt_remove_cart_item', 'terrabyt_ajax_remove_cart_item' );
add_action( 'wp_ajax_nopriv_terrabyt_remove_cart_item', 'terrabyt_ajax_remove_cart_item' );

/**
 * Get mini cart HTML
 */
function terrabyt_get_mini_cart_html() {
    ob_start();
    woocommerce_mini_cart();
    return ob_get_clean();
}

/**
 * AJAX Get mini cart
 */
function terrabyt_ajax_get_mini_cart() {
    wp_send_json_success( array(
        'html'       => terrabyt_get_mini_cart_html(),
        'cart_count' => WC()->cart->get_cart_contents_count(),
        'cart_total' => WC()->cart->get_cart_total(),
    ) );
}
add_action( 'wp_ajax_terrabyt_get_mini_cart', 'terrabyt_ajax_get_mini_cart' );
add_action( 'wp_ajax_nopriv_terrabyt_get_mini_cart', 'terrabyt_ajax_get_mini_cart' );

/**
 * Quick view AJAX handler
 */
function terrabyt_ajax_quick_view() {
    check_ajax_referer( 'terrabyt-ajax-nonce', 'nonce' );

    $product_id = isset( $_GET['product_id'] ) ? absint( $_GET['product_id'] ) : 0;

    if ( ! $product_id ) {
        wp_send_json_error( array( 'message' => __( 'Invalid product.', 'terrabyt' ) ) );
    }

    global $post, $product;

    $post = get_post( $product_id );
    setup_postdata( $post );
    $product = wc_get_product( $product_id );

    ob_start();
    get_template_part( 'template-parts/product/quick-view' );
    $html = ob_get_clean();

    wp_reset_postdata();

    wp_send_json_success( array( 'html' => $html ) );
}
add_action( 'wp_ajax_terrabyt_quick_view', 'terrabyt_ajax_quick_view' );
add_action( 'wp_ajax_nopriv_terrabyt_quick_view', 'terrabyt_ajax_quick_view' );

/**
 * Register Brand taxonomy for products
 */
function terrabyt_register_brand_taxonomy() {
    $labels = array(
        'name'              => _x( 'Brands', 'taxonomy general name', 'terrabyt' ),
        'singular_name'     => _x( 'Brand', 'taxonomy singular name', 'terrabyt' ),
        'search_items'      => __( 'Search Brands', 'terrabyt' ),
        'all_items'         => __( 'All Brands', 'terrabyt' ),
        'parent_item'       => __( 'Parent Brand', 'terrabyt' ),
        'parent_item_colon' => __( 'Parent Brand:', 'terrabyt' ),
        'edit_item'         => __( 'Edit Brand', 'terrabyt' ),
        'update_item'       => __( 'Update Brand', 'terrabyt' ),
        'add_new_item'      => __( 'Add New Brand', 'terrabyt' ),
        'new_item_name'     => __( 'New Brand Name', 'terrabyt' ),
        'menu_name'         => __( 'Brands', 'terrabyt' ),
    );

    $args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'brand' ),
        'show_in_rest'      => true,
    );

    register_taxonomy( 'product_brand', array( 'product' ), $args );
}
add_action( 'init', 'terrabyt_register_brand_taxonomy' );

/**
 * Add body classes
 */
function terrabyt_body_classes( $classes ) {
    // Add class for sticky header
    if ( get_theme_mod( 'terrabyt_sticky_header', true ) ) {
        $classes[] = 'has-sticky-header';
    }

    // Add class for sidebar position
    if ( is_active_sidebar( 'sidebar-shop' ) && ( is_shop() || is_product_category() || is_product_tag() ) ) {
        $classes[] = 'has-shop-sidebar';
        $classes[] = 'sidebar-' . get_theme_mod( 'terrabyt_shop_sidebar_position', 'left' );
    }

    // Add class for WooCommerce
    if ( class_exists( 'WooCommerce' ) ) {
        $classes[] = 'woocommerce-active';
    }

    return $classes;
}
add_filter( 'body_class', 'terrabyt_body_classes' );

/**
 * Calculate sale percentage
 */
function terrabyt_get_sale_percentage( $product ) {
    if ( ! $product->is_on_sale() ) {
        return 0;
    }

    if ( $product->is_type( 'variable' ) ) {
        $percentages = array();
        $prices = $product->get_variation_prices();

        foreach ( $prices['regular_price'] as $key => $regular_price ) {
            $sale_price = $prices['sale_price'][ $key ];
            if ( $regular_price > 0 && $sale_price < $regular_price ) {
                $percentages[] = round( ( ( $regular_price - $sale_price ) / $regular_price ) * 100 );
            }
        }

        return max( $percentages );
    } else {
        $regular_price = (float) $product->get_regular_price();
        $sale_price = (float) $product->get_sale_price();

        if ( $regular_price > 0 && $sale_price < $regular_price ) {
            return round( ( ( $regular_price - $sale_price ) / $regular_price ) * 100 );
        }
    }

    return 0;
}

/**
 * Disable WooCommerce default styles
 */
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

/**
 * Add async/defer to scripts
 */
function terrabyt_async_scripts( $tag, $handle, $src ) {
    $async_scripts = array( 'swiper', 'magnific-popup' );
    $defer_scripts = array( 'terrabyt-main', 'terrabyt-ajax-cart', 'terrabyt-product-gallery' );

    if ( in_array( $handle, $async_scripts, true ) ) {
        return str_replace( ' src', ' async src', $tag );
    }

    if ( in_array( $handle, $defer_scripts, true ) ) {
        return str_replace( ' src', ' defer src', $tag );
    }

    return $tag;
}
add_filter( 'script_loader_tag', 'terrabyt_async_scripts', 10, 3 );

/**
 * Add skip link
 */
function terrabyt_skip_link() {
    echo '<a class="skip-link screen-reader-text" href="#main">' . esc_html__( 'Skip to content', 'terrabyt' ) . '</a>';
}
add_action( 'wp_body_open', 'terrabyt_skip_link', 5 );

/**
 * Admin notice if WooCommerce is not active
 */
function terrabyt_woocommerce_notice() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        ?>
        <div class="notice notice-warning is-dismissible">
            <p><?php esc_html_e( 'Terrabyt theme requires WooCommerce to be installed and activated for full functionality.', 'terrabyt' ); ?></p>
        </div>
        <?php
    }
}
add_action( 'admin_notices', 'terrabyt_woocommerce_notice' );

/**
 * Theme activation hook
 */
function terrabyt_theme_activation() {
    // Set default options
    set_theme_mod( 'terrabyt_sticky_header', true );
    set_theme_mod( 'terrabyt_products_per_page', 12 );
    set_theme_mod( 'terrabyt_products_columns', 4 );
    set_theme_mod( 'terrabyt_shop_sidebar_position', 'left' );

    // Flush rewrite rules
    flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'terrabyt_theme_activation' );

/**
 * Theme deactivation hook
 */
function terrabyt_theme_deactivation() {
    flush_rewrite_rules();
}
add_action( 'switch_theme', 'terrabyt_theme_deactivation' );
