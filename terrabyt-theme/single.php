<?php
/**
 * The single post template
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
        <div class="tb-single-layout">
            <div class="tb-single-content">
                <?php
                while ( have_posts() ) :
                    the_post();
                    get_template_part( 'template-parts/content/content', 'single' );

                    the_post_navigation( array(
                        'prev_text' => '<span class="nav-subtitle">' . esc_html__( 'Previous:', 'terrabyt' ) . '</span> <span class="nav-title">%title</span>',
                        'next_text' => '<span class="nav-subtitle">' . esc_html__( 'Next:', 'terrabyt' ) . '</span> <span class="nav-title">%title</span>',
                    ) );

                    if ( comments_open() || get_comments_number() ) :
                        comments_template();
                    endif;
                endwhile;
                ?>
            </div>
            <?php get_sidebar(); ?>
        </div>
    </div>
</main>

<?php
get_footer();
