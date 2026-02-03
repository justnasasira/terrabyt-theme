<?php
/**
 * The footer template
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
    </div><!-- #content -->

    <?php
    // Pre-Footer Service Bar
    get_template_part( 'template-parts/footer/footer-info-bar' );

    // Footer Widgets
    get_template_part( 'template-parts/footer/footer-widgets' );

    // Footer Bottom
    get_template_part( 'template-parts/footer/footer-bottom' );
    ?>

</div><!-- #page -->

<?php
// Back to top button
?>
<a href="#" class="tb-back-to-top" id="backToTop" aria-label="<?php esc_attr_e( 'Back to top', 'terrabyt' ); ?>">
    <i class="fas fa-chevron-up"></i>
</a>

<?php
// WhatsApp float button
$whatsapp_number = get_theme_mod( 'terrabyt_whatsapp_number', '' );
if ( $whatsapp_number ) :
    ?>
    <a href="https://api.whatsapp.com/send?phone=<?php echo esc_attr( preg_replace( '/[^0-9]/', '', $whatsapp_number ) ); ?>&text=<?php echo esc_attr( urlencode( get_bloginfo( 'url' ) ) ); ?>"
       class="tb-whatsapp-float"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="<?php esc_attr_e( 'Contact us on WhatsApp', 'terrabyt' ); ?>">
        <i class="fab fa-whatsapp"></i>
    </a>
<?php endif; ?>

<?php
// Quick View Modal
?>
<div class="tb-modal-backdrop" id="quickViewBackdrop"></div>
<div class="tb-modal" id="quickViewModal">
    <button class="tb-modal-close" id="quickViewClose" aria-label="<?php esc_attr_e( 'Close', 'terrabyt' ); ?>">
        <i class="fas fa-times"></i>
    </button>
    <div class="tb-quick-view-content" id="quickViewContent">
        <div class="tb-spinner"></div>
    </div>
</div>

<?php
// Toast Container
?>
<div class="tb-toast-container" id="toastContainer"></div>

<?php
// Mobile Menu Overlay
?>
<div class="tb-mobile-menu-overlay" id="mobileMenuOverlay"></div>

<?php wp_footer(); ?>
</body>
</html>
