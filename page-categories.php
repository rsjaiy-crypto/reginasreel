<?php
/**
 * The Reel: the five categories, then the newest posts.
 *
 * Template Name: Categories (Regina's Reel)
 *
 * @package reginas-reel
 */

get_header();
?>
<main id="main">
	<section class="on-dark" style="background:#0b0806;color:#fff">
		<?php rr_strip(); ?>
		<div style="padding:44px 24px 56px">
			<?php rr_tape( 'The Reel', 'clamp(24px, 3.3vw, 46px)', 'h1', -1.2, 'margin:0 0 34px;text-align:center', 'o' ); ?>
			<div style="display:flex;flex-wrap:wrap;justify-content:center;gap:30px clamp(20px,2.6vw,38px)"><?php rr_category_circles(); ?></div>
		</div>
		<?php rr_strip(); ?>
	</section>
	<section class="wrap wrap--posts">
		<?php rr_tape( 'New on the reel', 'clamp(23px, 2.5vw, 35px)', 'h2', -1.2, 'margin:0 0 30px' ); ?>
		<?php rr_card_grid( new WP_Query( [ 'posts_per_page' => 6, 'ignore_sticky_posts' => true, 'no_found_rows' => true ] ) ); ?>
		<p style="margin:56px 0 0;text-align:center"><a class="btn" href="<?php echo esc_url( rr_url( 'blog' ) ); ?>">See all posts</a></p>
	</section>
</main>
<?php
get_footer();
