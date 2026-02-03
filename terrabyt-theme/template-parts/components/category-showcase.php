<?php
/**
 * Category Showcase template
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'WooCommerce' ) ) {
    return;
}

// Get featured categories
$featured_categories = get_theme_mod( 'terrabyt_featured_categories', '' );

if ( $featured_categories ) {
    $category_ids = array_map( 'absint', explode( ',', $featured_categories ) );
    $categories = get_terms( array(
        'taxonomy'   => 'product_cat',
        'include'    => $category_ids,
        'hide_empty' => false,
    ) );
} else {
    // Default: get top 6 categories by count
    $categories = get_terms( array(
        'taxonomy'   => 'product_cat',
        'orderby'    => 'count',
        'order'      => 'DESC',
        'number'     => 6,
        'parent'     => 0,
        'hide_empty' => true,
    ) );
}

if ( empty( $categories ) || is_wp_error( $categories ) ) {
    return;
}
?>

<section class="tb-category-showcase">
    <div class="tb-container">
        <div class="tb-category-grid">
            <?php foreach ( $categories as $category ) : ?>
                <?php
                $thumbnail_id = get_term_meta( $category->term_id, 'thumbnail_id', true );
                $image_url = $thumbnail_id ? wp_get_attachment_url( $thumbnail_id ) : wc_placeholder_img_src();
                ?>
                <a href="<?php echo esc_url( get_term_link( $category ) ); ?>" class="tb-category-card">
                    <div class="tb-category-card-image">
                        <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $category->name ); ?>">
                    </div>
                    <div class="tb-category-card-content">
                        <h4 class="tb-category-card-title"><?php echo esc_html( $category->name ); ?></h4>
                        <span class="tb-category-card-count">
                            <?php
                            printf(
                                /* translators: %d: product count */
                                esc_html( _n( '%d Product', '%d Products', $category->count, 'terrabyt' ) ),
                                esc_html( $category->count )
                            );
                            ?>
                        </span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
