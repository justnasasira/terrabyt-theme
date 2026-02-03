<?php
/**
 * Footer Info Bar template (Pre-footer services section)
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$phone = get_theme_mod( 'terrabyt_phone', '+97142380921' );
$email_wholesale = get_theme_mod( 'terrabyt_email_wholesale', 'sales@terrabyt.com' );
?>

<section id="before-footer" class="tb-service-bar">
    <div class="tb-container">
        <div class="tb-service-items">
            <div class="tb-service-item">
                <i class="fas fa-comments" style="color: #3cb7e7;"></i>
                <div class="tb-service-info">
                    <h4 style="color: #3cb7e7;"><?php esc_html_e( 'Customer Care', 'terrabyt' ); ?></h4>
                    <p><?php echo esc_html( $phone ); ?></p>
                </div>
            </div>

            <div class="tb-service-item">
                <i class="fas fa-location-dot" style="color: #ea3a3c;"></i>
                <div class="tb-service-info">
                    <h4 style="color: #ea3a3c;"><?php esc_html_e( 'Store Location 1', 'terrabyt' ); ?></h4>
                    <p><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'contact' ) ) ); ?>"><?php esc_html_e( 'View Location', 'terrabyt' ); ?></a></p>
                </div>
            </div>

            <div class="tb-service-item">
                <i class="fas fa-reply" style="color: #e67e22;"></i>
                <div class="tb-service-info">
                    <h4 style="color: #e67e22;"><?php esc_html_e( 'Wholesale / Corporate', 'terrabyt' ); ?></h4>
                    <p><a href="mailto:<?php echo esc_attr( $email_wholesale ); ?>"><?php echo esc_html( $email_wholesale ); ?></a></p>
                </div>
            </div>

            <div class="tb-service-item">
                <i class="fas fa-location-dot"></i>
                <div class="tb-service-info">
                    <h4><?php esc_html_e( 'Store Location 2', 'terrabyt' ); ?></h4>
                    <p><a href="<?php echo esc_url( get_permalink( get_page_by_path( 'contact' ) ) ); ?>"><?php esc_html_e( 'View Location', 'terrabyt' ); ?></a></p>
                </div>
            </div>

            <div class="tb-service-item">
                <i class="fas fa-sack-dollar" style="color: green;"></i>
                <div class="tb-service-info">
                    <h4 style="color: green;"><?php esc_html_e( 'Inclusive VAT', 'terrabyt' ); ?></h4>
                    <p><?php esc_html_e( 'All Prices Include VAT', 'terrabyt' ); ?></p>
                </div>
            </div>
        </div>
    </div>
</section>
