<?php
/**
 * Product Card List View template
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
$product_image = $product->get_image( 'terrabyt-product-thumb' );
$short_description = $product->get_short_description();
$average_rating = $product->get_average_rating();
$review_count = $product->get_review_count();
$is_on_sale = $product->is_on_sale();
$in_stock = $product->is_in_stock();

// Get brand
$brands = wp_get_post_terms( $product_id, 'product_brand', array( 'fields' => 'names' ) );
$brand = ! empty( $brands ) && ! is_wp_error( $brands ) ? $brands[0] : '';

// Calculate sale percentage
$sale_percentage = 0;
if ( $is_on_sale ) {
    $sale_percentage = terrabyt_get_sale_percentage( $product );
}
?>

<div class="tb-product-card tb-product-card-list" data-product-id="<?php echo esc_attr( $product_id ); ?>">
    <div class="tb-product-card-image">
        <!-- Product Badges -->
        <div class="tb-product-badges">
            <?php if ( $is_on_sale && $sale_percentage > 0 ) : ?>
                <span class="tb-product-badge tb-product-badge-sale">-<?php echo esc_html( $sale_percentage ); ?>%</span>
            <?php endif; ?>

            <?php if ( ! $in_stock ) : ?>
                <span class="tb-product-badge tb-product-badge-outofstock"><?php esc_html_e( 'Out of Stock', 'terrabyt' ); ?></span>
            <?php endif; ?>
        </div>

        <!-- Product Image -->
        <a href="<?php echo esc_url( $product_url ); ?>">
            <?php echo wp_kses_post( $product_image ); ?>
        </a>
    </div>

    <div class="tb-product-card-content">
        <div class="tb-product-card-info">
            <?php if ( $brand ) : ?>
                <span class="tb-product-brand"><?php echo esc_html( $brand ); ?></span>
            <?php endif; ?>

            <h3 class="tb-product-title">
                <a href="<?php echo esc_url( $product_url ); ?>"><?php echo esc_html( $product_title ); ?></a>
            </h3>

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
                    <span class="count">(<?php echo esc_html( $review_count ); ?>)</span>
                <?php endif; ?>
            </div>

            <?php if ( $short_description ) : ?>
                <div class="tb-product-description">
                    <?php echo wp_kses_post( wp_trim_words( $short_description, 30 ) ); ?>
                </div>
            <?php endif; ?>

            <!-- Product Meta -->
            <div class="tb-product-meta-list">
                <span class="tb-product-sku">
                    <?php esc_html_e( 'SKU:', 'terrabyt' ); ?> <?php echo esc_html( $product->get_sku() ?: 'N/A' ); ?>
                </span>
                <span class="tb-product-stock <?php echo $in_stock ? 'in-stock' : 'out-of-stock'; ?>">
                    <?php echo $in_stock ? esc_html__( 'In Stock', 'terrabyt' ) : esc_html__( 'Out of Stock', 'terrabyt' ); ?>
                </span>
            </div>
        </div>

        <div class="tb-product-card-actions">
            <!-- Price -->
            <div class="tb-product-price">
                <?php if ( $product->get_price() ) : ?>
                    <?php if ( $is_on_sale ) : ?>
                        <span class="price-current"><?php echo wp_kses_post( wc_price( $product->get_sale_price() ) ); ?></span>
                        <span class="price-old"><?php echo wp_kses_post( wc_price( $product->get_regular_price() ) ); ?></span>
                    <?php else : ?>
                        <span class="price-current"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
                    <?php endif; ?>

                    <?php
                    if ( wc_tax_enabled() && get_theme_mod( 'terrabyt_show_ex_tax', true ) ) :
                        ?>
                        <span class="price-tax"><?php esc_html_e( 'Ex Tax:', 'terrabyt' ); ?> <?php echo wp_kses_post( wc_price( wc_get_price_excluding_tax( $product ) ) ); ?></span>
                    <?php endif; ?>
                <?php else : ?>
                    <span class="price-current"><?php esc_html_e( 'Contact for Price', 'terrabyt' ); ?></span>
                <?php endif; ?>
            </div>

            <!-- Add to Cart Button -->
            <div class="tb-product-add-to-cart">
                <?php if ( $product->get_price() && $in_stock ) : ?>
                    <?php if ( $product->is_type( 'simple' ) ) : ?>
                        <button class="btn tb-add-to-cart-ajax" data-product-id="<?php echo esc_attr( $product_id ); ?>">
                            <i class="fas fa-shopping-cart"></i> <?php esc_html_e( 'Add to Cart', 'terrabyt' ); ?>
                        </button>
                    <?php else : ?>
                        <a href="<?php echo esc_url( $product_url ); ?>" class="btn">
                            <i class="fas fa-eye"></i> <?php esc_html_e( 'Select Options', 'terrabyt' ); ?>
                        </a>
                    <?php endif; ?>
                <?php elseif ( ! $product->get_price() ) : ?>
                    <?php
                    $whatsapp_number = get_theme_mod( 'terrabyt_whatsapp_number', '+97142380921' );
                    $whatsapp_message = urlencode( $product_title . ', ' . $product_url );
                    ?>
                    <a href="https://api.whatsapp.com/send?phone=<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $whatsapp_number ) ); ?>&text=<?php echo esc_attr( $whatsapp_message ); ?>" class="btn btn-chat" target="_blank" rel="noopener noreferrer">
                        <i class="fab fa-whatsapp"></i> <?php esc_html_e( 'Chat for Price', 'terrabyt' ); ?>
                    </a>
                <?php endif; ?>
            </div>

            <!-- Quick Actions -->
            <div class="tb-product-quick-actions">
                <button class="tb-quick-view-btn" data-product-id="<?php echo esc_attr( $product_id ); ?>" title="<?php esc_attr_e( 'Quick View', 'terrabyt' ); ?>">
                    <i class="fas fa-eye"></i>
                </button>
                <button class="wishlist" data-product-id="<?php echo esc_attr( $product_id ); ?>" title="<?php esc_attr_e( 'Add to Wishlist', 'terrabyt' ); ?>">
                    <i class="far fa-heart"></i>
                </button>
                <button class="compare" data-product-id="<?php echo esc_attr( $product_id ); ?>" title="<?php esc_attr_e( 'Compare', 'terrabyt' ); ?>">
                    <i class="fas fa-exchange-alt"></i>
                </button>
            </div>
        </div>
    </div>
</div>
