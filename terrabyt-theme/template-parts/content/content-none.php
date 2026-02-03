<?php
/**
 * Template part for displaying a message that posts cannot be found
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<section class="no-results not-found tb-no-results">
    <div class="tb-empty-state">
        <?php if ( is_search() ) : ?>
            <div class="empty-icon">
                <i class="fas fa-search"></i>
            </div>
            <h1 class="page-title"><?php esc_html_e( 'Nothing Found', 'terrabyt' ); ?></h1>
            <p><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'terrabyt' ); ?></p>
            <div class="tb-search-again">
                <?php get_search_form(); ?>
            </div>
        <?php elseif ( is_home() && current_user_can( 'publish_posts' ) ) : ?>
            <div class="empty-icon">
                <i class="fas fa-edit"></i>
            </div>
            <h1 class="page-title"><?php esc_html_e( 'Nothing Here Yet', 'terrabyt' ); ?></h1>
            <p>
                <?php
                printf(
                    wp_kses(
                        /* translators: %s: Link to create new post */
                        __( 'Ready to publish your first post? <a href="%s">Get started here</a>.', 'terrabyt' ),
                        array(
                            'a' => array(
                                'href' => array(),
                            ),
                        )
                    ),
                    esc_url( admin_url( 'post-new.php' ) )
                );
                ?>
            </p>
        <?php else : ?>
            <div class="empty-icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <h1 class="page-title"><?php esc_html_e( 'Nothing Found', 'terrabyt' ); ?></h1>
            <p><?php esc_html_e( 'It seems we can\'t find what you\'re looking for. Perhaps searching can help.', 'terrabyt' ); ?></p>
            <div class="tb-search-again">
                <?php get_search_form(); ?>
            </div>
        <?php endif; ?>
    </div>
</section>
