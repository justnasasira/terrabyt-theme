<?php
/**
 * The search results template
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

            <header class="page-header tb-search-header">
                <h1 class="page-title">
                    <?php
                    printf(
                        /* translators: %s: search query. */
                        esc_html__( 'Search Results for: %s', 'terrabyt' ),
                        '<span>' . get_search_query() . '</span>'
                    );
                    ?>
                </h1>
                <p class="tb-result-count">
                    <?php
                    printf(
                        /* translators: %d: number of results. */
                        esc_html( _n( '%d result found', '%d results found', $wp_query->found_posts, 'terrabyt' ) ),
                        esc_html( number_format_i18n( $wp_query->found_posts ) )
                    );
                    ?>
                </p>
            </header>

            <div class="tb-search-layout">
                <div class="tb-search-content">
                    <?php
                    // Check if WooCommerce search
                    if ( class_exists( 'WooCommerce' ) && isset( $_GET['post_type'] ) && $_GET['post_type'] === 'product' ) :
                        ?>
                        <div class="tb-products-grid">
                            <?php
                            while ( have_posts() ) :
                                the_post();
                                wc_get_template_part( 'content', 'product' );
                            endwhile;
                            ?>
                        </div>
                    <?php else : ?>
                        <div class="tb-posts-grid">
                            <?php
                            while ( have_posts() ) :
                                the_post();
                                get_template_part( 'template-parts/content/content', 'search' );
                            endwhile;
                            ?>
                        </div>
                    <?php endif; ?>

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

            <header class="page-header tb-search-header">
                <h1 class="page-title">
                    <?php
                    printf(
                        /* translators: %s: search query. */
                        esc_html__( 'Search Results for: %s', 'terrabyt' ),
                        '<span>' . get_search_query() . '</span>'
                    );
                    ?>
                </h1>
            </header>

            <div class="tb-no-results">
                <div class="tb-no-results-icon">
                    <i class="fas fa-search"></i>
                </div>
                <h2><?php esc_html_e( 'Nothing Found', 'terrabyt' ); ?></h2>
                <p><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'terrabyt' ); ?></p>
                <?php get_search_form(); ?>
            </div>

        <?php endif; ?>
    </div>
</main>

<?php
get_footer();
