<?php
/**
 * Products Carousel template
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'WooCommerce' ) ) {
    return;
}

// Passed args
$title = isset( $args['title'] ) ? $args['title'] : __( 'Products', 'terrabyt' );
$products = isset( $args['products'] ) ? $args['products'] : array();
$view_all_link = isset( $args['view_all_link'] ) ? $args['view_all_link'] : '';
$carousel_id = isset( $args['carousel_id'] ) ? $args['carousel_id'] : 'productsCarousel' . wp_rand( 1000, 9999 );

if ( empty( $products ) ) {
    return;
}
?>

<section class="tb-products-section">
    <div class="tb-section-title">
        <h2><?php echo esc_html( $title ); ?></h2>
        <?php if ( $view_all_link ) : ?>
            <a href="<?php echo esc_url( $view_all_link ); ?>" class="view-all">
                <?php esc_html_e( 'View All', 'terrabyt' ); ?> <i class="fas fa-arrow-right"></i>
            </a>
        <?php endif; ?>
    </div>

    <div class="tb-products-carousel swiper" id="<?php echo esc_attr( $carousel_id ); ?>">
        <div class="swiper-wrapper">
            <?php
            foreach ( $products as $product_item ) :
                $GLOBALS['product'] = wc_get_product( $product_item );
                if ( ! $GLOBALS['product'] ) {
                    continue;
                }
                ?>
                <div class="swiper-slide">
                    <?php get_template_part( 'template-parts/product/product-card' ); ?>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="swiper-pagination"></div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if (document.getElementById('<?php echo esc_js( $carousel_id ); ?>')) {
        new Swiper('#<?php echo esc_js( $carousel_id ); ?>', {
            slidesPerView: 1,
            spaceBetween: 20,
            pagination: {
                el: '#<?php echo esc_js( $carousel_id ); ?> .swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '#<?php echo esc_js( $carousel_id ); ?> .swiper-button-next',
                prevEl: '#<?php echo esc_js( $carousel_id ); ?> .swiper-button-prev',
            },
            breakpoints: {
                480: { slidesPerView: 2 },
                768: { slidesPerView: 3 },
                992: { slidesPerView: 4 },
                1200: { slidesPerView: 5 },
            }
        });
    }
});
</script>
