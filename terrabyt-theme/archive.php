<?php
/**
 * The archive template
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
        <?php if ( have_posts() ) : ?>

            <header class="page-header tb-archive-header">
                <?php
                the_archive_title( '<h1 class="page-title">', '</h1>' );
                the_archive_description( '<div class="archive-description">', '</div>' );
                ?>
            </header>

            <div class="tb-archive-layout">
                <div class="tb-archive-content">
                    <div class="tb-posts-grid">
                        <?php
                        while ( have_posts() ) :
                            the_post();
                            get_template_part( 'template-parts/content/content', get_post_type() );
                        endwhile;
                        ?>
                    </div>

                    <?php
                    the_posts_pagination( array(
                        'prev_text' => '<i class="fas fa-chevron-left"></i> ' . __( 'Previous', 'terrabyt' ),
                        'next_text' => __( 'Next', 'terrabyt' ) . ' <i class="fas fa-chevron-right"></i>',
                    ) );
                    ?>
                </div>

                <?php get_sidebar(); ?>
            </div>

        <?php else : ?>

            <?php get_template_part( 'template-parts/content/content', 'none' ); ?>

        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
