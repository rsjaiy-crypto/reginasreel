<?php
/**
 * Comments under a post.
 *
 * @package reginas-reel
 */

if ( post_password_required() ) {
	return;
}
?>
<section class="comments" id="comments">
	<?php if ( have_comments() ) : ?>
		<?php rr_tape( 'What you said', 'clamp(20px, 2.2vw, 30px)', 'h2', -1.2, 'margin:0 0 24px' ); ?>
		<ol><?php wp_list_comments( [ 'style' => 'ol', 'format' => 'html5', 'avatar_size' => 0 ] ); ?></ol>
		<?php the_comments_pagination(); ?>
	<?php endif; ?>
	<?php
	if ( comments_open() ) {
		comment_form( [
			'title_reply'        => 'Tell me what you think',
			'title_reply_before' => '<h2 id="reply-title" style="margin:0 0 18px;font:400 36px/1.15 var(--serif)">',
			'title_reply_after'  => '</h2>',
			'label_submit'       => 'Post it',
		] );
	}
	?>
</section>
