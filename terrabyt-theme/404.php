<?php
/**
 * The 404 template
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="main" class="site-main">
    <div class="tb-container">
        <section class="tb-404-page">
            <h1>404</h1>
            <h2><?php esc_html_e( 'Oops! Page Not Found', 'terrabyt' ); ?></h2>
            <p><?php esc_html_e( 'The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.', 'terrabyt' ); ?></p>

            <div class="tb-404-actions">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="tb-btn tb-btn-primary">
                    <i class="fas fa-home"></i> <?php esc_html_e( 'Go to Homepage', 'terrabyt' ); ?>
                </a>

                <?php if ( class_exists( 'WooCommerce' ) ) : ?>
                    <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="tb-btn tb-btn-secondary">
                        <i class="fas fa-shopping-bag"></i> <?php esc_html_e( 'Browse Products', 'terrabyt' ); ?>
                    </a>
                <?php endif; ?>
            </div>

            <div class="tb-404-search">
                <h3><?php esc_html_e( 'Try searching for what you need:', 'terrabyt' ); ?></h3>
                <?php
                if ( class_exists( 'WooCommerce' ) ) :
                    ?>
                    <form role="search" method="get" class="tb-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <input type="search" name="s" placeholder="<?php esc_attr_e( 'Search products...', 'terrabyt' ); ?>" value="">
                        <input type="hidden" name="post_type" value="product">
                        <button type="submit"><i class="fas fa-search"></i></button>
                    </form>
                <?php else : ?>
                    <?php get_search_form(); ?>
                <?php endif; ?>
            </div>
        </section>
    </div>
</main>

<?php
get_footer();
