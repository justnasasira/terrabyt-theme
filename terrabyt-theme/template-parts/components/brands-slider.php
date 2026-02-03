<?php
/**
 * Brands Slider template
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'WooCommerce' ) ) {
    return;
}

// Get brands from custom taxonomy
$brands = get_terms( array(
    'taxonomy'   => 'product_brand',
    'hide_empty' => true,
    'number'     => 20,
) );

if ( empty( $brands ) || is_wp_error( $brands ) ) {
    return;
}
?>

<section class="tb-brands-slider">
    <div class="tb-container">
        <div class="tb-section-title">
            <h2><?php esc_html_e( 'Our Brands', 'terrabyt' ); ?></h2>
        </div>

        <div class="swiper" id="brandsSlider">
            <div class="swiper-wrapper">
                <?php foreach ( $brands as $brand ) : ?>
                    <?php
                    $thumbnail_id = get_term_meta( $brand->term_id, 'thumbnail_id', true );
                    if ( ! $thumbnail_id ) {
                        continue;
                    }
                    $image_url = wp_get_attachment_url( $thumbnail_id );
                    ?>
                    <div class="swiper-slide">
                        <a href="<?php echo esc_url( get_term_link( $brand ) ); ?>">
                            <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $brand->name ); ?>">
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    new Swiper('#brandsSlider', {
        slidesPerView: 2,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 3000,
            disableOnInteraction: false,
        },
        breakpoints: {
            480: { slidesPerView: 3 },
            768: { slidesPerView: 4 },
            992: { slidesPerView: 6 },
            1200: { slidesPerView: 8 },
        }
    });
});
</script>
