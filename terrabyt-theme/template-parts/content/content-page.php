<?php
/**
 * Template part for displaying page content
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'tb-page-content' ); ?>>
    <?php if ( has_post_thumbnail() && ! is_front_page() ) : ?>
        <div class="tb-page-thumbnail">
            <?php the_post_thumbnail( 'full' ); ?>
        </div>
    <?php endif; ?>

    <header class="entry-header">
        <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
    </header>

    <div class="entry-content">
        <?php
        the_content();

        wp_link_pages(
            array(
                'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'terrabyt' ),
                'after'  => '</div>',
            )
        );
        ?>
    </div>

    <?php if ( get_edit_post_link() ) : ?>
        <footer class="entry-footer">
            <?php terrabyt_edit_link(); ?>
        </footer>
    <?php endif; ?>
</article>
