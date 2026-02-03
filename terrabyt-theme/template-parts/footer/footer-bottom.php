<?php
/**
 * Footer Bottom template
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$copyright_text = get_theme_mod( 'terrabyt_copyright_text', sprintf(
    /* translators: %1$s: year, %2$s: site name */
    esc_html__( '© %1$s %2$s, All Rights Reserved', 'terrabyt' ),
    date( 'Y' ),
    get_bloginfo( 'name' )
) );
?>

<div class="tb-footer-bottom-wrapper">
    <div class="tb-container">
        <div class="tb-footer-bottom">
            <div class="tb-footer-copyright">
                <?php echo wp_kses_post( $copyright_text ); ?>
            </div>

            <div class="tb-payment-icons">
                <img src="<?php echo esc_url( TERRABYT_URI . '/assets/images/payment-icons/visa.png' ); ?>" alt="Visa">
                <img src="<?php echo esc_url( TERRABYT_URI . '/assets/images/payment-icons/mastercard.png' ); ?>" alt="Mastercard">
                <img src="<?php echo esc_url( TERRABYT_URI . '/assets/images/payment-icons/amex.png' ); ?>" alt="American Express">
                <img src="<?php echo esc_url( TERRABYT_URI . '/assets/images/payment-icons/apple-pay.png' ); ?>" alt="Apple Pay">
                <img src="<?php echo esc_url( TERRABYT_URI . '/assets/images/payment-icons/samsung-pay.png' ); ?>" alt="Samsung Pay">
                <img src="<?php echo esc_url( TERRABYT_URI . '/assets/images/payment-icons/tabby.png' ); ?>" alt="Tabby">
            </div>
        </div>
    </div>
</div>
