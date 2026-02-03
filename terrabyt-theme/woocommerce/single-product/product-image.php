<?php
/**
 * Single Product Image
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

global $product;

$columns           = apply_filters( 'woocommerce_product_thumbnails_columns', 4 );
$post_thumbnail_id = $product->get_image_id();
$wrapper_classes   = apply_filters(
    'woocommerce_single_product_image_gallery_classes',
    array(
        'woocommerce-product-gallery',
        'woocommerce-product-gallery--' . ( $post_thumbnail_id ? 'with-images' : 'without-images' ),
        'woocommerce-product-gallery--columns-' . absint( $columns ),
        'images',
        'tb-product-gallery-wrapper',
    )
);
?>
<div class="<?php echo esc_attr( implode( ' ', array_map( 'sanitize_html_class', $wrapper_classes ) ) ); ?>" data-columns="<?php echo esc_attr( $columns ); ?>" style="opacity: 0; transition: opacity .25s ease-in-out;">
    <div class="woocommerce-product-gallery__wrapper tb-gallery-main">
        <?php
        if ( $post_thumbnail_id ) {
            $html = wc_get_gallery_image_html( $post_thumbnail_id, true );
        } else {
            $html  = '<div class="woocommerce-product-gallery__image--placeholder">';
            $html .= sprintf( '<img src="%s" alt="%s" class="wp-post-image" />', esc_url( wc_placeholder_img_src( 'woocommerce_single' ) ), esc_html__( 'Awaiting product image', 'terrabyt' ) );
            $html .= '</div>';
        }

        echo apply_filters( 'woocommerce_single_product_image_thumbnail_html', $html, $post_thumbnail_id );

        do_action( 'woocommerce_product_thumbnails' );
        ?>
    </div>

    <?php
    $attachment_ids = $product->get_gallery_image_ids();

    if ( $attachment_ids && $post_thumbnail_id ) :
        ?>
        <div class="tb-gallery-thumbnails">
            <div class="tb-thumbnails-slider">
                <div class="tb-thumbnail-item <?php echo $post_thumbnail_id ? 'active' : ''; ?>" data-image-id="<?php echo esc_attr( $post_thumbnail_id ); ?>">
                    <?php echo wp_get_attachment_image( $post_thumbnail_id, 'woocommerce_gallery_thumbnail' ); ?>
                </div>
                <?php foreach ( $attachment_ids as $attachment_id ) : ?>
                    <div class="tb-thumbnail-item" data-image-id="<?php echo esc_attr( $attachment_id ); ?>">
                        <?php echo wp_get_attachment_image( $attachment_id, 'woocommerce_gallery_thumbnail' ); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
