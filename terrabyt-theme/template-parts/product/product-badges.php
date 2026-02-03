<?php
/**
 * Product Badges template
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

$is_on_sale = $product->is_on_sale();
$in_stock = $product->is_in_stock();

// Calculate sale percentage
$sale_percentage = 0;
if ( $is_on_sale ) {
    $sale_percentage = terrabyt_get_sale_percentage( $product );
}

// Check if product is new (within last 30 days)
$is_new = ( time() - strtotime( $product->get_date_created() ) ) < ( 30 * DAY_IN_SECONDS );
?>

<div class="tb-product-badges">
    <?php if ( $is_on_sale && $sale_percentage > 0 ) : ?>
        <span class="tb-product-badge tb-product-badge-sale">
            -<?php echo esc_html( $sale_percentage ); ?>%
        </span>
    <?php endif; ?>

    <?php if ( $is_new ) : ?>
        <span class="tb-product-badge tb-product-badge-new">
            <?php esc_html_e( 'New', 'terrabyt' ); ?>
        </span>
    <?php endif; ?>

    <?php if ( ! $in_stock ) : ?>
        <span class="tb-product-badge tb-product-badge-outofstock">
            <?php esc_html_e( 'Out of Stock', 'terrabyt' ); ?>
        </span>
    <?php endif; ?>

    <?php if ( $product->is_featured() ) : ?>
        <span class="tb-product-badge tb-product-badge-hot">
            <?php esc_html_e( 'Hot', 'terrabyt' ); ?>
        </span>
    <?php endif; ?>

    <?php
    // Custom badge from product meta
    $custom_badge = get_post_meta( $product->get_id(), '_custom_badge', true );
    if ( $custom_badge ) :
        ?>
        <span class="tb-product-badge tb-product-badge-custom">
            <?php echo esc_html( $custom_badge ); ?>
        </span>
    <?php endif; ?>
</div>
