<?php
/**
 * Quick View Modal Content template
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

global $product;

if ( ! is_a( $product, 'WC_Product' ) ) {
    return;
}

$product_id = $product->get_id();
$product_url = get_permalink( $product_id );
$product_title = $product->get_name();
$attachment_ids = $product->get_gallery_image_ids();
$main_image = $product->get_image( 'large' );
$average_rating = $product->get_average_rating();
$review_count = $product->get_review_count();
$in_stock = $product->is_in_stock();
$short_description = $product->get_short_description();

// Get brand
$brands = wp_get_post_terms( $product_id, 'product_brand', array( 'fields' => 'names' ) );
$brand = ! empty( $brands ) && ! is_wp_error( $brands ) ? $brands[0] : '';
?>

<div class="tb-quick-view-gallery">
    <div class="tb-quick-view-main-image">
        <?php echo wp_kses_post( $main_image ); ?>
    </div>

    <?php if ( ! empty( $attachment_ids ) ) : ?>
        <div class="tb-quick-view-thumbs">
            <div class="thumb active">
                <?php echo wp_kses_post( $product->get_image( 'thumbnail' ) ); ?>
            </div>
            <?php foreach ( array_slice( $attachment_ids, 0, 4 ) as $attachment_id ) : ?>
                <div class="thumb">
                    <?php echo wp_get_attachment_image( $attachment_id, 'thumbnail' ); ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<div class="tb-quick-view-info">
    <?php if ( $brand ) : ?>
        <span class="tb-product-brand"><?php echo esc_html( $brand ); ?></span>
    <?php endif; ?>

    <h2 class="tb-product-title"><?php echo esc_html( $product_title ); ?></h2>

    <!-- Star Rating -->
    <div class="tb-star-rating">
        <?php
        for ( $i = 1; $i <= 5; $i++ ) :
            if ( $i <= floor( $average_rating ) ) :
                ?>
                <i class="fas fa-star filled"></i>
            <?php elseif ( $i - 0.5 <= $average_rating ) : ?>
                <i class="fas fa-star-half-alt filled"></i>
            <?php else : ?>
                <i class="far fa-star"></i>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ( $review_count > 0 ) : ?>
            <span class="count">(<?php echo esc_html( $review_count ); ?> <?php esc_html_e( 'reviews', 'terrabyt' ); ?>)</span>
        <?php endif; ?>
    </div>

    <!-- Price -->
    <div class="tb-product-price">
        <?php echo wp_kses_post( $product->get_price_html() ); ?>
    </div>

    <!-- Stock Status -->
    <div class="tb-stock-status <?php echo $in_stock ? 'in-stock' : 'out-of-stock'; ?>">
        <?php if ( $in_stock ) : ?>
            <i class="fas fa-check-circle"></i> <?php esc_html_e( 'In Stock', 'terrabyt' ); ?>
        <?php else : ?>
            <i class="fas fa-times-circle"></i> <?php esc_html_e( 'Out of Stock', 'terrabyt' ); ?>
        <?php endif; ?>
    </div>

    <?php if ( $short_description ) : ?>
        <div class="tb-product-short-description">
            <?php echo wp_kses_post( $short_description ); ?>
        </div>
    <?php endif; ?>

    <?php if ( $product->is_type( 'simple' ) && $in_stock && $product->get_price() ) : ?>
        <!-- Quantity Selector -->
        <div class="tb-quantity-selector">
            <label><?php esc_html_e( 'Quantity:', 'terrabyt' ); ?></label>
            <div class="tb-quantity-input">
                <button type="button" class="minus">-</button>
                <input type="number" class="qty" value="1" min="1" max="<?php echo esc_attr( $product->get_stock_quantity() ?: 99 ); ?>">
                <button type="button" class="plus">+</button>
            </div>
        </div>

        <!-- Add to Cart -->
        <div class="tb-product-actions-main">
            <button class="btn-add-to-cart tb-add-to-cart-ajax" data-product-id="<?php echo esc_attr( $product_id ); ?>">
                <i class="fas fa-shopping-cart"></i> <?php esc_html_e( 'Add to Cart', 'terrabyt' ); ?>
            </button>
        </div>
    <?php elseif ( $product->is_type( 'variable' ) || ! $product->is_type( 'simple' ) ) : ?>
        <div class="tb-product-actions-main">
            <a href="<?php echo esc_url( $product_url ); ?>" class="btn-add-to-cart">
                <i class="fas fa-eye"></i> <?php esc_html_e( 'View Options', 'terrabyt' ); ?>
            </a>
        </div>
    <?php endif; ?>

    <!-- View Full Details Link -->
    <div class="tb-quick-view-link">
        <a href="<?php echo esc_url( $product_url ); ?>">
            <?php esc_html_e( 'View Full Details', 'terrabyt' ); ?> <i class="fas fa-arrow-right"></i>
        </a>
    </div>

    <!-- Product Meta -->
    <div class="tb-product-meta-quick">
        <?php if ( $product->get_sku() ) : ?>
            <span class="sku"><?php esc_html_e( 'SKU:', 'terrabyt' ); ?> <?php echo esc_html( $product->get_sku() ); ?></span>
        <?php endif; ?>

        <?php
        $categories = wc_get_product_category_list( $product_id, ', ' );
        if ( $categories ) :
            ?>
            <span class="categories"><?php esc_html_e( 'Category:', 'terrabyt' ); ?> <?php echo wp_kses_post( $categories ); ?></span>
        <?php endif; ?>
    </div>
</div>
