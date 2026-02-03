<?php
/**
 * Template Tags
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Display post date
 */
function terrabyt_posted_on() {
    $time_string = '<time class="entry-date published updated" datetime="%1$s">%2$s</time>';

    if ( get_the_time( 'U' ) !== get_the_modified_time( 'U' ) ) {
        $time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time><time class="updated" datetime="%3$s">%4$s</time>';
    }

    $time_string = sprintf(
        $time_string,
        esc_attr( get_the_date( DATE_W3C ) ),
        esc_html( get_the_date() ),
        esc_attr( get_the_modified_date( DATE_W3C ) ),
        esc_html( get_the_modified_date() )
    );

    echo '<span class="posted-on"><i class="far fa-calendar-alt"></i> ' . $time_string . '</span>';
}

/**
 * Display post author
 */
function terrabyt_posted_by() {
    echo '<span class="byline"><i class="far fa-user"></i> ';
    echo '<span class="author vcard"><a class="url fn n" href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a></span>';
    echo '</span>';
}

/**
 * Display post categories
 */
function terrabyt_posted_in() {
    if ( 'post' === get_post_type() ) {
        $categories_list = get_the_category_list( ', ' );
        if ( $categories_list ) {
            echo '<span class="cat-links"><i class="far fa-folder-open"></i> ' . $categories_list . '</span>';
        }
    }
}

/**
 * Display post tags
 */
function terrabyt_posted_tags() {
    if ( 'post' === get_post_type() ) {
        $tags_list = get_the_tag_list( '', ', ' );
        if ( $tags_list ) {
            echo '<span class="tags-links"><i class="fas fa-tags"></i> ' . $tags_list . '</span>';
        }
    }
}

/**
 * Display comments link
 */
function terrabyt_comments_link() {
    if ( ! post_password_required() && ( comments_open() || get_comments_number() ) ) {
        echo '<span class="comments-link"><i class="far fa-comment"></i> ';
        comments_popup_link(
            __( 'Leave a comment', 'terrabyt' ),
            __( '1 Comment', 'terrabyt' ),
            __( '% Comments', 'terrabyt' )
        );
        echo '</span>';
    }
}

/**
 * Display entry meta
 */
function terrabyt_entry_meta() {
    echo '<div class="entry-meta">';
    terrabyt_posted_on();
    terrabyt_posted_by();
    terrabyt_posted_in();
    echo '</div>';
}

/**
 * Display entry footer
 */
function terrabyt_entry_footer() {
    echo '<footer class="entry-footer">';
    terrabyt_posted_tags();
    terrabyt_comments_link();
    echo '</footer>';
}

/**
 * Display post thumbnail
 *
 * @param string $size Image size.
 */
function terrabyt_post_thumbnail( $size = 'post-thumbnail' ) {
    if ( post_password_required() || is_attachment() || ! has_post_thumbnail() ) {
        return;
    }
    ?>
    <div class="post-thumbnail">
        <?php if ( is_singular() ) : ?>
            <?php the_post_thumbnail( $size ); ?>
        <?php else : ?>
            <a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                <?php
                the_post_thumbnail(
                    $size,
                    array( 'alt' => the_title_attribute( array( 'echo' => false ) ) )
                );
                ?>
            </a>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Display reading time
 *
 * @param int $post_id Post ID.
 * @return string
 */
function terrabyt_reading_time( $post_id = null ) {
    $post_id = $post_id ?: get_the_ID();
    $content = get_post_field( 'post_content', $post_id );
    $word_count = str_word_count( strip_tags( $content ) );
    $reading_time = ceil( $word_count / 200 );

    return sprintf(
        /* translators: %d: reading time in minutes */
        _n( '%d min read', '%d min read', $reading_time, 'terrabyt' ),
        $reading_time
    );
}

/**
 * Display excerpt with custom length
 *
 * @param int $length Excerpt length.
 */
function terrabyt_excerpt( $length = 30 ) {
    $excerpt = get_the_excerpt();
    $excerpt = wp_trim_words( $excerpt, $length, '...' );
    echo '<p class="entry-excerpt">' . esc_html( $excerpt ) . '</p>';
}

/**
 * Display star rating HTML
 *
 * @param float $rating Rating value.
 * @param int   $count  Review count.
 * @return string
 */
function terrabyt_star_rating_html( $rating, $count = 0 ) {
    $html = '<div class="tb-star-rating">';

    for ( $i = 1; $i <= 5; $i++ ) {
        if ( $i <= floor( $rating ) ) {
            $html .= '<i class="fas fa-star filled"></i>';
        } elseif ( $i - 0.5 <= $rating ) {
            $html .= '<i class="fas fa-star-half-alt filled"></i>';
        } else {
            $html .= '<i class="far fa-star"></i>';
        }
    }

    if ( $count > 0 ) {
        $html .= '<span class="count">(' . esc_html( $count ) . ')</span>';
    }

    $html .= '</div>';

    return $html;
}

/**
 * Display logo with fallback
 */
function terrabyt_logo() {
    if ( has_custom_logo() ) {
        the_custom_logo();
    } else {
        ?>
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="custom-logo-link" rel="home">
            <?php if ( file_exists( TERRABYT_DIR . '/assets/images/logo.png' ) ) : ?>
                <img src="<?php echo esc_url( TERRABYT_URI . '/assets/images/logo.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="custom-logo">
            <?php else : ?>
                <span class="site-title"><?php bloginfo( 'name' ); ?></span>
            <?php endif; ?>
        </a>
        <?php
    }
}

/**
 * Display breadcrumbs
 */
function terrabyt_breadcrumbs() {
    if ( function_exists( 'woocommerce_breadcrumb' ) && terrabyt_is_shop_page() ) {
        woocommerce_breadcrumb();
        return;
    }

    if ( is_front_page() ) {
        return;
    }

    echo '<nav class="tb-breadcrumbs"><div class="tb-container">';
    echo '<ol class="tb-breadcrumbs-list">';
    echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'terrabyt' ) . '</a></li>';

    if ( is_category() || is_single() ) {
        $category = get_the_category();
        if ( $category ) {
            echo '<li><a href="' . esc_url( get_category_link( $category[0]->term_id ) ) . '">' . esc_html( $category[0]->name ) . '</a></li>';
        }

        if ( is_single() ) {
            echo '<li class="current">' . esc_html( get_the_title() ) . '</li>';
        }
    } elseif ( is_page() ) {
        echo '<li class="current">' . esc_html( get_the_title() ) . '</li>';
    } elseif ( is_search() ) {
        echo '<li class="current">' . esc_html__( 'Search Results', 'terrabyt' ) . '</li>';
    } elseif ( is_archive() ) {
        echo '<li class="current">' . esc_html( get_the_archive_title() ) . '</li>';
    }

    echo '</ol>';
    echo '</div></nav>';
}

/**
 * Display edit post link for admins
 */
function terrabyt_edit_link() {
    edit_post_link(
        sprintf(
            /* translators: %s: Post title */
            esc_html__( 'Edit %s', 'terrabyt' ),
            '<span class="screen-reader-text">' . get_the_title() . '</span>'
        ),
        '<span class="edit-link"><i class="fas fa-edit"></i> ',
        '</span>'
    );
}

/**
 * Display pagination links
 */
function terrabyt_pagination_links() {
    the_posts_pagination( array(
        'mid_size'  => 2,
        'prev_text' => '<i class="fas fa-chevron-left"></i> ' . __( 'Previous', 'terrabyt' ),
        'next_text' => __( 'Next', 'terrabyt' ) . ' <i class="fas fa-chevron-right"></i>',
    ) );
}

/**
 * Check if post has video embed
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function terrabyt_has_video( $post_id = null ) {
    $post_id = $post_id ?: get_the_ID();
    $content = get_post_field( 'post_content', $post_id );

    return preg_match( '/(youtube|vimeo|dailymotion)\.com/', $content );
}

/**
 * Display author bio
 */
function terrabyt_author_bio() {
    if ( ! get_the_author_meta( 'description' ) ) {
        return;
    }
    ?>
    <div class="tb-author-bio">
        <div class="author-avatar">
            <?php echo get_avatar( get_the_author_meta( 'ID' ), 100 ); ?>
        </div>
        <div class="author-info">
            <h4 class="author-name"><?php the_author(); ?></h4>
            <p class="author-description"><?php the_author_meta( 'description' ); ?></p>
            <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>" class="author-link">
                <?php esc_html_e( 'View all posts', 'terrabyt' ); ?> <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
    <?php
}
