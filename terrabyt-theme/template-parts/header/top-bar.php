<?php
/**
 * Top Bar template
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Check if top bar is enabled
if ( ! get_theme_mod( 'terrabyt_show_top_bar', true ) ) {
    return;
}

$phone = get_theme_mod( 'terrabyt_phone', '+971 4 238 0921' );
$email = get_theme_mod( 'terrabyt_email', 'sales@terrabyt.com' );
$whatsapp = get_theme_mod( 'terrabyt_whatsapp_number', '+97142380921' );
$location_text = get_theme_mod( 'terrabyt_location_text', 'Our Location' );
$location_link = get_theme_mod( 'terrabyt_location_link', '#' );
$free_shipping_text = get_theme_mod( 'terrabyt_free_shipping_text', '*Free Shipping' );
$delivery_text = get_theme_mod( 'terrabyt_delivery_text', '*Instant Delivery' );
?>

<nav id="top" class="tb-top-bar">
    <div class="tb-container">
        <div class="tb-top-bar-inner">
            <div class="tb-top-bar-left">
                <?php
                // Currency Switcher (if WooCommerce multi-currency is active)
                if ( function_exists( 'wcml_is_multi_currency_on' ) && wcml_is_multi_currency_on() ) :
                    ?>
                    <div class="tb-currency-switcher">
                        <?php do_action( 'wcml_currency_switcher' ); ?>
                    </div>
                <?php endif; ?>

                <?php if ( $free_shipping_text ) : ?>
                    <div class="tb-top-bar-item">
                        <i class="fas fa-rocket"></i>
                        <span><?php echo esc_html( $free_shipping_text ); ?></span>
                    </div>
                <?php endif; ?>

                <?php if ( $location_text ) : ?>
                    <div class="tb-top-bar-item">
                        <a href="<?php echo esc_url( $location_link ); ?>">
                            <i class="fas fa-map-marker-alt" style="color: #e52626;"></i>
                            <span><?php echo esc_html( $location_text ); ?></span>
                        </a>
                    </div>
                <?php endif; ?>

                <?php if ( $delivery_text ) : ?>
                    <div class="tb-top-bar-item">
                        <a href="<?php echo esc_url( get_permalink( get_page_by_path( 'delivery' ) ) ); ?>">
                            <i class="fas fa-truck"></i>
                            <span><?php echo esc_html( $delivery_text ); ?></span>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <div class="tb-top-bar-right">
                <?php if ( $email ) : ?>
                    <div class="tb-top-bar-item">
                        <a href="mailto:<?php echo esc_attr( $email ); ?>">
                            <i class="fas fa-envelope"></i>
                            <span><strong><?php echo esc_html( $email ); ?></strong></span>
                        </a>
                    </div>
                <?php endif; ?>

                <?php if ( $whatsapp && $phone ) : ?>
                    <div class="tb-top-bar-item">
                        <a href="https://api.whatsapp.com/send?phone=<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $whatsapp ) ); ?>&text=Hi" target="_blank" class="tb-phone-link">
                            <span><?php esc_html_e( 'Need Help?', 'terrabyt' ); ?></span>
                            <?php echo esc_html( $phone ); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
