<?php
/**
 * Destinations. Which places show, and their order, is set in The Reel >
 * Settings.
 *
 * Template Name: Destinations (Regina's Reel)
 *
 * @package reginas-reel
 */

get_header();
$rr_guides = [];
foreach ( [ 'ultimate-travel-guide-to-bali', 'is-marrakech-worth-visiting', '3-reasons-you-must-visit-seville-spain' ] as $rr_slug ) {
	$rr_p = get_page_by_path( $rr_slug, OBJECT, 'post' );
	if ( $rr_p && 'publish' === $rr_p->post_status ) {
		$rr_guides[] = $rr_p->ID;
	}
}
?>
<main id="main">
	<section class="page-head">
		<?php rr_tape( 'Where do you want to go?', 'clamp(24px, 3.3vw, 46px)', 'h1', -1.2, 'text-align:center' ); ?>
		<?php rr_search( 'dq', 'Search a place' ); ?>
	</section>
	<section class="wrap" style="padding-top:70px;padding-bottom:96px">
		<div class="dests">
			<?php
			// Two across, then threes, ending in pairs so no card is left on its own.
			$rr_terms = rr_destination_terms();
			$rr_n     = count( $rr_terms );
			$rr_pairs = $rr_n > 4 ? [ 0 => 0, 1 => 4, 2 => 2 ][ ( $rr_n - 2 ) % 3 ] : ( 3 === $rr_n ? -9 : 9 );
			foreach ( $rr_terms as $rr_i => $rr_term ) {
				$rr_big = -9 !== $rr_pairs && ( $rr_i < 2 || $rr_i >= $rr_n - $rr_pairs );
				rr_destination_card( $rr_term, $rr_big ? '44%' : '28%' );
			}
			?>
		</div>
	</section>
	<?php if ( $rr_guides ) : ?>
		<section class="on-dark" style="background:#0b0806;color:#fff">
			<?php rr_strip(); ?>
			<div class="wrap" style="padding-top:52px;padding-bottom:64px">
				<?php rr_tape( 'Start with these guides', 'clamp(23px, 2.5vw, 35px)', 'h2', -1.2, 'margin:0 0 30px', 'o' ); ?>
				<?php rr_card_grid( new WP_Query( [ 'post__in' => $rr_guides, 'orderby' => 'post__in', 'ignore_sticky_posts' => true, 'no_found_rows' => true ] ), '4 / 3' ); ?>
			</div>
		</section>
	<?php endif; ?>
</main>
<?php
get_footer();
