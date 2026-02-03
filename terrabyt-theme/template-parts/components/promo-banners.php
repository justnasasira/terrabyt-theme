<?php
/**
 * Promotional Banners template
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Passed args
$columns = isset( $args['columns'] ) ? absint( $args['columns'] ) : 2;
$banners = isset( $args['banners'] ) ? $args['banners'] : array();

// If no banners passed, try to get from customizer
if ( empty( $banners ) ) {
    for ( $i = 1; $i <= $columns; $i++ ) {
        $image = get_theme_mod( "terrabyt_promo_banner_{$i}" );
        $link = get_theme_mod( "terrabyt_promo_banner_{$i}_link", '#' );
        if ( $image ) {
            $banners[] = array(
                'image' => $image,
                'link'  => $link,
            );
        }
    }
}

if ( empty( $banners ) ) {
    return;
}
?>

<section class="tb-promo-section">
    <div class="tb-container">
        <div class="tb-promo-banners cols-<?php echo esc_attr( $columns ); ?>">
            <?php foreach ( $banners as $banner ) : ?>
                <a href="<?php echo esc_url( $banner['link'] ); ?>" class="tb-promo-banner">
                    <img src="<?php echo esc_url( $banner['image'] ); ?>" alt="<?php esc_attr_e( 'Promotional Banner', 'terrabyt' ); ?>">
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
