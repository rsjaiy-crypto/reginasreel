<?php
/**
 * Search results.
 *
 * @package reginas-reel
 */

get_header();
?>
<main id="main">
	<section class="page-head">
		<?php rr_tape( 'Search the reel', 'clamp(22px, 3.1vw, 44px)', 'h1', -1.2, 'text-align:center' ); ?>
		<?php rr_search( 'sq', 'Search a place' ); ?>
	</section>
	<section class="wrap wrap--posts">
		<?php if ( have_posts() ) : ?>
			<?php rr_card_grid( $wp_query, '4 / 5', 'h2' ); ?>
			<?php the_posts_pagination( [ 'mid_size' => 1, 'prev_text' => 'Newer', 'next_text' => 'Older' ] ); ?>
		<?php else : ?>
			<p class="empty">I haven’t written about “<?php echo esc_html( get_search_query( false ) ); ?>” yet. Try somewhere else?</p>
			<p class="empty"><a class="btn" href="<?php echo esc_url( rr_url( 'destinations' ) ); ?>">See the destinations</a></p>
		<?php endif; ?>
	</section>
</main>
<?php
get_footer();
