<?php
/**
 * The template for displaying Comments.
 *
 * @package The_Liminal_Stairs
 * @since THELIMINALSTAIRS 1.0
 */

/*
 * If the current post is protected by a password and
 * the visitor has not yet entered the password we will
 * return early without loading the comments.
 */
if ( post_password_required() ) {
    return;
}
?>

<div id="comments" class="comments-area mt-5 pt-4 border-top">

<?php if ( have_comments() ) : ?>
<h2 class="comments-title h4 fw-bold mb-4">
<?php
$theliminalstairs_comment_count = get_comments_number();
if ( '1' === $theliminalstairs_comment_count ) {
    printf(
        /* translators: 1: title. */
        esc_html__( 'One thought on &ldquo;%1$s&rdquo;',
                    'theliminalstairs' ),
           '<span>' . wp_kses_post( get_the_title() ) . '</span>'
    );
} else {
    printf(
        /* translators: 1: comment count number, 2: title. */
        esc_html( _nx( '%1$s thought on &ldquo;%2$s&rdquo;', '%1$s
        thoughts on &ldquo;%2$s&rdquo;', $theliminalstairs_comment_count,
        'comments title', 'theliminalstairs' ) ),
        number_format_i18n( $theliminalstairs_comment_count ), //
           phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
           '<span>' . wp_kses_post( get_the_title() ) . '</span>'
    );
}
?>
</h2><!-- .comments-title -->

<?php the_comments_navigation(); ?>

<ol class="comment-list commentlist list-unstyled d-flex flex-column
gap-3 my-4">
<?php
wp_list_comments(
    array(
        'style'       => 'ol',
        'short_ping'  => true,
        'avatar_size' => 48,
    )
);
?>
</ol><!-- .comment-list -->

<?php
the_comments_navigation();

// If comments are closed and there are comments, let's leave a little
note, shall we?
if ( ! comments_open() && '0' !== (string)
    $theliminalstairs_comment_count && post_type_supports(
get_post_type(),
                                                          'comments' ) ) :
                                                          ?>
                                                           <p class="no-comments
                                                           nocomments alert
                                                           alert-secondary mt-3"
                                                           role="alert">
                                                           <?php esc_html_e(
                                                           'Comments are
                                                           closed.',
                                                           'theliminalstairs' );
                                                           ?>
                                                           </p>
                                                           <?php
                                                           endif;

                                                           endif; //
                                                           have_comments().

                                                           comment_form(
                                                               array(
			'class_form'         => 'comment-form card card-body
bg-body-tertiary border-0 mt-4',
			'title_reply_before' => '<h3 id="reply-title"
class="comment-reply-title h5 fw-bold mb-3">',
			'title_reply_after'  => '</h3>',
			'comment_field'      => sprintf(
				'<div class="mb-3"><label for="comment"
class="form-label">%s</label><textarea id="comment" name="comment"
class="form-control" rows="5" maxlength="65525" required></textarea></div>',
				esc_html_x( 'Comment', 'noun', 'theliminalstairs' )
			),
			'submit_button'      => '<button name="%1$s" type="submit" id="%2$s"
class="%3$s">%4$s</button>',
			'class_submit'       => 'btn btn-primary',
			'submit_field'       => '<div class="form-submit mt-3">%1$s
%2$s</div>',
		)
	);
	?>

</div><!-- #comments .comments-area -->
