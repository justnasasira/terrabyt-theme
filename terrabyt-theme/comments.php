<?php
/**
 * The template for displaying comments
 *
 * @package Terrabyt
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/*
 * If the current post is protected by a password and
 * the visitor has not yet entered the password we will
 * return early without loading the comments.
 */
if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="comments-area tb-comments">

    <?php
    // You can start editing here -- including this comment!
    if ( have_comments() ) :
        ?>
        <h2 class="comments-title">
            <?php
            $terrabyt_comment_count = get_comments_number();
            if ( '1' === $terrabyt_comment_count ) {
                printf(
                    /* translators: 1: title. */
                    esc_html__( 'One thought on &ldquo;%1$s&rdquo;', 'terrabyt' ),
                    '<span>' . wp_kses_post( get_the_title() ) . '</span>'
                );
            } else {
                printf(
                    /* translators: 1: comment count number, 2: title. */
                    esc_html( _nx( '%1$s thought on &ldquo;%2$s&rdquo;', '%1$s thoughts on &ldquo;%2$s&rdquo;', $terrabyt_comment_count, 'comments title', 'terrabyt' ) ),
                    number_format_i18n( $terrabyt_comment_count ),
                    '<span>' . wp_kses_post( get_the_title() ) . '</span>'
                );
            }
            ?>
        </h2><!-- .comments-title -->

        <?php the_comments_navigation(); ?>

        <ol class="comment-list">
            <?php
            wp_list_comments(
                array(
                    'style'       => 'ol',
                    'short_ping'  => true,
                    'avatar_size' => 60,
                    'callback'    => 'terrabyt_comment_callback',
                )
            );
            ?>
        </ol><!-- .comment-list -->

        <?php
        the_comments_navigation();

        // If comments are closed and there are comments, let's leave a little note, shall we?
        if ( ! comments_open() ) :
            ?>
            <p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'terrabyt' ); ?></p>
            <?php
        endif;

    endif; // Check for have_comments().

    comment_form(
        array(
            'class_form'    => 'comment-form tb-comment-form',
            'class_submit'  => 'submit tb-btn tb-btn-primary',
            'title_reply'   => '<span>' . __( 'Leave a Comment', 'terrabyt' ) . '</span>',
            'comment_field' => '<p class="comment-form-comment tb-form-group"><label for="comment">' . __( 'Comment', 'terrabyt' ) . '</label><textarea id="comment" name="comment" cols="45" rows="8" class="tb-form-control" required></textarea></p>',
        )
    );
    ?>

</div><!-- #comments -->

<?php

/**
 * Custom comment callback
 *
 * @param WP_Comment $comment Comment object.
 * @param array      $args    Arguments.
 * @param int        $depth   Comment depth.
 */
function terrabyt_comment_callback( $comment, $args, $depth ) {
    $tag = ( 'div' === $args['style'] ) ? 'div' : 'li';
    ?>
    <<?php echo esc_html( $tag ); ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( empty( $args['has_children'] ) ? '' : 'parent', $comment ); ?>>
        <article id="div-comment-<?php comment_ID(); ?>" class="comment-body tb-comment">
            <footer class="comment-meta">
                <div class="comment-author vcard">
                    <?php
                    if ( 0 !== $args['avatar_size'] ) {
                        echo get_avatar( $comment, $args['avatar_size'] );
                    }
                    ?>
                    <div class="comment-author-info">
                        <?php printf( '<b class="fn">%s</b>', get_comment_author_link( $comment ) ); ?>
                        <div class="comment-metadata">
                            <a href="<?php echo esc_url( get_comment_link( $comment, $args ) ); ?>">
                                <time datetime="<?php comment_time( 'c' ); ?>">
                                    <?php
                                    printf(
                                        /* translators: 1: date, 2: time */
                                        esc_html__( '%1$s at %2$s', 'terrabyt' ),
                                        get_comment_date( '', $comment ),
                                        get_comment_time()
                                    );
                                    ?>
                                </time>
                            </a>
                            <?php edit_comment_link( esc_html__( 'Edit', 'terrabyt' ), '<span class="edit-link">', '</span>' ); ?>
                        </div>
                    </div>
                </div>
            </footer>

            <div class="comment-content">
                <?php if ( '0' === $comment->comment_approved ) : ?>
                    <p class="comment-awaiting-moderation"><?php esc_html_e( 'Your comment is awaiting moderation.', 'terrabyt' ); ?></p>
                <?php endif; ?>

                <?php comment_text(); ?>
            </div>

            <?php
            comment_reply_link(
                array_merge(
                    $args,
                    array(
                        'add_below' => 'div-comment',
                        'depth'     => $depth,
                        'max_depth' => $args['max_depth'],
                        'before'    => '<div class="reply">',
                        'after'     => '</div>',
                    )
                )
            );
            ?>
        </article>
    <?php
}
