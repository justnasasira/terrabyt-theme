<?php
/**
 * The main template file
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

            <?php if ( is_home() && ! is_front_page() ) : ?>
                <header class="page-header">
                    <h1 class="page-title"><?php single_post_title(); ?></h1>
                </header>
            <?php endif; ?>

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

        <?php else : ?>

            <?php get_template_part( 'template-parts/content/content', 'none' ); ?>

        <?php endif; ?>
    </div>
</main>

<?php
get_sidebar();
get_footer();
