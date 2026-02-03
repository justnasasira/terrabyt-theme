<?php
/**
 * Template Functions
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Get product categories with hierarchy
 *
 * @param int $parent Parent term ID.
 * @param int $depth  Current depth.
 * @return array
 */
function terrabyt_get_product_categories_hierarchical( $parent = 0, $depth = 0 ) {
    $categories = get_terms( array(
        'taxonomy'   => 'product_cat',
        'hide_empty' => true,
        'parent'     => $parent,
    ) );

    $result = array();

    if ( ! empty( $categories ) && ! is_wp_error( $categories ) ) {
        foreach ( $categories as $category ) {
            $category->depth = $depth;
            $result[] = $category;

            $children = terrabyt_get_product_categories_hierarchical( $category->term_id, $depth + 1 );
            $result = array_merge( $result, $children );
        }
    }

    return $result;
}

/**
 * Get breadcrumb separator
 *
 * @return string
 */
function terrabyt_get_breadcrumb_separator() {
    return apply_filters( 'terrabyt_breadcrumb_separator', '<span class="separator">/</span>' );
}

/**
 * Display custom pagination
 *
 * @param WP_Query $query Query object.
 * @param array    $args  Pagination arguments.
 */
function terrabyt_pagination( $query = null, $args = array() ) {
    global $wp_query;

    $query = $query ?: $wp_query;

    $defaults = array(
        'range'           => 4,
        'show_all'        => false,
        'prev_text'       => '<i class="fas fa-chevron-left"></i>',
        'next_text'       => '<i class="fas fa-chevron-right"></i>',
        'type'            => 'plain',
        'add_args'        => false,
        'add_fragment'    => '',
    );

    $args = wp_parse_args( $args, $defaults );
    $total_pages = $query->max_num_pages;

    if ( $total_pages <= 1 ) {
        return;
    }

    $current_page = max( 1, get_query_var( 'paged' ) );

    echo '<nav class="tb-pagination">';

    // Previous link
    if ( $current_page > 1 ) {
        echo '<a href="' . esc_url( get_pagenum_link( $current_page - 1 ) ) . '" class="prev">' . wp_kses_post( $args['prev_text'] ) . '</a>';
    }

    // Page numbers
    for ( $i = 1; $i <= $total_pages; $i++ ) {
        if ( $args['show_all'] || ( $i <= $args['range'] || $i > $total_pages - $args['range'] || abs( $i - $current_page ) < $args['range'] ) ) {
            if ( $i === $current_page ) {
                echo '<span class="current">' . esc_html( $i ) . '</span>';
            } else {
                echo '<a href="' . esc_url( get_pagenum_link( $i ) ) . '">' . esc_html( $i ) . '</a>';
            }
        } elseif ( $i === $args['range'] + 1 || $i === $total_pages - $args['range'] ) {
            echo '<span class="dots">...</span>';
        }
    }

    // Next link
    if ( $current_page < $total_pages ) {
        echo '<a href="' . esc_url( get_pagenum_link( $current_page + 1 ) ) . '" class="next">' . wp_kses_post( $args['next_text'] ) . '</a>';
    }

    echo '</nav>';
}

/**
 * Get view type from URL or cookie
 *
 * @return string
 */
function terrabyt_get_view_type() {
    if ( isset( $_GET['view'] ) ) {
        return sanitize_text_field( wp_unslash( $_GET['view'] ) );
    }

    if ( isset( $_COOKIE['terrabyt_view_type'] ) ) {
        return sanitize_text_field( wp_unslash( $_COOKIE['terrabyt_view_type'] ) );
    }

    return get_theme_mod( 'terrabyt_default_view', 'grid' );
}

/**
 * Display social share buttons
 *
 * @param int    $post_id Post ID.
 * @param string $title   Optional title.
 */
function terrabyt_social_share( $post_id = null, $title = '' ) {
    $post_id = $post_id ?: get_the_ID();
    $url = urlencode( get_permalink( $post_id ) );
    $title = $title ?: urlencode( get_the_title( $post_id ) );
    ?>
    <div class="tb-social-share">
        <span><?php esc_html_e( 'Share:', 'terrabyt' ); ?></span>
        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_attr( $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
            <i class="fab fa-facebook-f"></i>
        </a>
        <a href="https://twitter.com/intent/tweet?url=<?php echo esc_attr( $url ); ?>&text=<?php echo esc_attr( $title ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Twitter">
            <i class="fab fa-twitter"></i>
        </a>
        <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo esc_attr( $url ); ?>&title=<?php echo esc_attr( $title ); ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
            <i class="fab fa-linkedin-in"></i>
        </a>
        <a href="https://api.whatsapp.com/send?text=<?php echo esc_attr( $title . ' ' . $url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
            <i class="fab fa-whatsapp"></i>
        </a>
        <a href="mailto:?subject=<?php echo esc_attr( $title ); ?>&body=<?php echo esc_attr( $url ); ?>" aria-label="Email">
            <i class="fas fa-envelope"></i>
        </a>
    </div>
    <?php
}

/**
 * Get formatted price with currency
 *
 * @param float  $price    Price amount.
 * @param string $currency Currency code.
 * @return string
 */
function terrabyt_format_price( $price, $currency = '' ) {
    if ( ! class_exists( 'WooCommerce' ) ) {
        return number_format( $price, 2 );
    }

    return wc_price( $price, array( 'currency' => $currency ) );
}

/**
 * Check if current page is shop related
 *
 * @return bool
 */
function terrabyt_is_shop_page() {
    if ( ! class_exists( 'WooCommerce' ) ) {
        return false;
    }

    return is_shop() || is_product_category() || is_product_tag() || is_product();
}

/**
 * Get SVG icon
 *
 * @param string $icon Icon name.
 * @param array  $args Optional arguments.
 * @return string
 */
function terrabyt_get_svg_icon( $icon, $args = array() ) {
    $defaults = array(
        'class' => '',
        'width' => 24,
        'height' => 24,
    );

    $args = wp_parse_args( $args, $defaults );

    $icons = array(
        'cart' => '<svg xmlns="http://www.w3.org/2000/svg" width="%1$s" height="%2$s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="%3$s"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>',
        'user' => '<svg xmlns="http://www.w3.org/2000/svg" width="%1$s" height="%2$s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="%3$s"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>',
        'search' => '<svg xmlns="http://www.w3.org/2000/svg" width="%1$s" height="%2$s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="%3$s"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
        'heart' => '<svg xmlns="http://www.w3.org/2000/svg" width="%1$s" height="%2$s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="%3$s"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg>',
        'menu' => '<svg xmlns="http://www.w3.org/2000/svg" width="%1$s" height="%2$s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="%3$s"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>',
        'close' => '<svg xmlns="http://www.w3.org/2000/svg" width="%1$s" height="%2$s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="%3$s"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>',
    );

    if ( ! isset( $icons[ $icon ] ) ) {
        return '';
    }

    return sprintf( $icons[ $icon ], esc_attr( $args['width'] ), esc_attr( $args['height'] ), esc_attr( $args['class'] ) );
}

/**
 * Truncate text to specific length
 *
 * @param string $text   Text to truncate.
 * @param int    $length Max length.
 * @param string $more   More text.
 * @return string
 */
function terrabyt_truncate_text( $text, $length = 100, $more = '...' ) {
    if ( strlen( $text ) <= $length ) {
        return $text;
    }

    return substr( $text, 0, $length ) . $more;
}

/**
 * Get transient with expiration
 *
 * @param string $key      Transient key.
 * @param mixed  $callback Callback function.
 * @param int    $expiration Expiration in seconds.
 * @return mixed
 */
function terrabyt_get_cached_data( $key, $callback, $expiration = 3600 ) {
    $data = get_transient( $key );

    if ( false === $data ) {
        $data = call_user_func( $callback );
        set_transient( $key, $data, $expiration );
    }

    return $data;
}

/**
 * Clear theme transients
 */
function terrabyt_clear_transients() {
    delete_transient( 'terrabyt_featured_products' );
    delete_transient( 'terrabyt_best_sellers' );
    delete_transient( 'terrabyt_new_arrivals' );
    delete_transient( 'terrabyt_on_sale' );
}
add_action( 'woocommerce_product_set_visibility', 'terrabyt_clear_transients' );
add_action( 'woocommerce_product_set_stock_status', 'terrabyt_clear_transients' );
add_action( 'save_post_product', 'terrabyt_clear_transients' );

/**
 * Add custom body classes based on page
 */
function terrabyt_custom_body_classes( $classes ) {
    if ( is_front_page() ) {
        $classes[] = 'tb-front-page';
    }

    if ( terrabyt_is_shop_page() ) {
        $classes[] = 'tb-shop';
    }

    if ( is_user_logged_in() ) {
        $classes[] = 'tb-logged-in';
    }

    return $classes;
}
add_filter( 'body_class', 'terrabyt_custom_body_classes' );
