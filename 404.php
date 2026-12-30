<?php
/**
 * Page not found.
 *
 * @package reginas-reel
 */

get_header();
?>
<main id="main">
	<section class="page-head" style="padding-bottom:110px">
		<?php rr_tape( 'Well, this isn’t on the map', 'clamp(20px, 3vw, 42px)', 'h1', -1.2, 'text-align:center' ); ?>
		<p class="page-head__intro">That page has moved or never existed. Search for it, or see where I’ve been.</p>
		<?php rr_search( 'nq', 'Where to next?' ); ?>
		<p style="margin:34px 0 0"><a class="btn btn--dark" href="<?php echo esc_url( rr_url( 'map' ) ); ?>">Open the map</a></p>
	</section>
</main>
<?php
get_footer();
