<?php
/**
 * Template part for displaying single posts
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'tb-single-post' ); ?>>
    <?php if ( has_post_thumbnail() ) : ?>
        <div class="tb-post-thumbnail">
            <?php the_post_thumbnail( 'large' ); ?>
        </div>
    <?php endif; ?>

    <header class="entry-header">
        <?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
        <?php terrabyt_entry_meta(); ?>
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

    <footer class="entry-footer">
        <?php terrabyt_entry_footer(); ?>
        <?php terrabyt_social_share(); ?>
    </footer>

    <?php terrabyt_author_bio(); ?>

    <?php
    // Post navigation
    the_post_navigation(
        array(
            'prev_text' => '<span class="nav-subtitle"><i class="fas fa-chevron-left"></i> ' . esc_html__( 'Previous', 'terrabyt' ) . '</span><span class="nav-title">%title</span>',
            'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next', 'terrabyt' ) . ' <i class="fas fa-chevron-right"></i></span><span class="nav-title">%title</span>',
        )
    );
    ?>
</article>
