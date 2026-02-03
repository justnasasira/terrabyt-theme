<?php
/**
 * Displayed when no products are found matching the current query
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

?>
<div class="tb-no-products-found">
    <div class="tb-empty-state">
        <div class="empty-icon">
            <i class="fas fa-search"></i>
        </div>
        <h2><?php esc_html_e( 'No products found', 'terrabyt' ); ?></h2>
        <p><?php esc_html_e( 'Sorry, but no products matched your search criteria. Please try again with different keywords.', 'terrabyt' ); ?></p>

        <?php if ( wc_get_page_permalink( 'shop' ) ) : ?>
            <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="tb-btn tb-btn-primary">
                <i class="fas fa-arrow-left"></i> <?php esc_html_e( 'Return to Shop', 'terrabyt' ); ?>
            </a>
        <?php endif; ?>
    </div>
</div>
