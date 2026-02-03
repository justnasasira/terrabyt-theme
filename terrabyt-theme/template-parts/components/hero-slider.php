<?php
/**
 * Hero Slider template
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Get slider images from customizer
$slides = array();
for ( $i = 1; $i <= 5; $i++ ) {
    $image = get_theme_mod( "terrabyt_slider_image_{$i}" );
    $link = get_theme_mod( "terrabyt_slider_link_{$i}", '#' );
    if ( $image ) {
        $slides[] = array(
            'image' => $image,
            'link'  => $link,
        );
    }
}

// If no slides configured, show placeholder
if ( empty( $slides ) ) {
    $slides = array(
        array(
            'image' => TERRABYT_URI . '/assets/images/slider-placeholder.jpg',
            'link'  => '#',
        ),
    );
}
?>

<section class="tb-hero-slider">
    <div class="swiper" id="heroSlider">
        <div class="swiper-wrapper">
            <?php foreach ( $slides as $slide ) : ?>
                <div class="swiper-slide">
                    <a href="<?php echo esc_url( $slide['link'] ); ?>">
                        <img src="<?php echo esc_url( $slide['image'] ); ?>" alt="<?php esc_attr_e( 'Promotional Banner', 'terrabyt' ); ?>">
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ( count( $slides ) > 1 ) : ?>
            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        <?php endif; ?>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    new Swiper('#heroSlider', {
        slidesPerView: 1,
        spaceBetween: 0,
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '#heroSlider .swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '#heroSlider .swiper-button-next',
            prevEl: '#heroSlider .swiper-button-prev',
        },
        effect: 'fade',
        fadeEffect: {
            crossFade: true
        }
    });
});
</script>
