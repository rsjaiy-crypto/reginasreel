<?php
/**
 * Top of every page.
 *
 * @package reginas-reel
 */

$rr_items = [
	'The Reel'     => rr_url( 'categories' ),
	'Destinations' => rr_url( 'destinations' ),
	'Map'          => rr_url( 'map' ),
	'About'        => rr_url( 'about' ),
	'Contact'      => rr_url( 'contact' ),
];
// Shows by itself once the page is published.
$rr_plan = get_page_by_path( 'plan-with-me' );
if ( $rr_plan && 'publish' === $rr_plan->post_status ) {
	$rr_items = array_slice( $rr_items, 0, 3 ) + [ 'Plan with me' => rr_url( 'plan-with-me' ) ] + $rr_items;
}
$rr_here  = is_page() ? get_permalink() : '';
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
<noscript><style>.menu-btn{display:none!important}.top__menu{display:block!important}</style></noscript>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to the page</a>
<header class="top">
	<a class="top__name" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php rr_tape( 'Regina’s Reel', 'clamp(21px, 2vw, 27px)', 'span', -1.6, '', 'o' ); ?></a>
	<button type="button" class="menu-btn" aria-expanded="false" aria-controls="top-menu"><svg viewBox="0 0 24 24" aria-hidden="true"><path class="bars" d="M3 6h18M3 12h18M3 18h18"/><path class="cross" d="M5 5l14 14M19 5L5 19"/></svg><span>Menu</span></button>
	<div class="top__menu" id="top-menu">
	<nav aria-label="Main">
		<?php if ( has_nav_menu( 'rr-a' ) ) : ?>
			<?php wp_nav_menu( [ 'theme_location' => 'rr-a', 'container' => '', 'depth' => 1 ] ); ?>
		<?php else : ?>
			<ul>
				<?php foreach ( $rr_items as $rr_name => $rr_link ) : ?>
					<li<?php echo 'Destinations' === $rr_name ? ' class="has-drop"' : ''; ?>><a href="<?php echo esc_url( $rr_link ); ?>"<?php echo $rr_here === $rr_link ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $rr_name ); ?></a><?php if ( 'Destinations' === $rr_name ) { rr_destinations_drop(); } ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</nav>
	<div class="top__social">
		<?php foreach ( [ 'instagram' => 'Instagram', 'tiktok' => 'TikTok', 'pinterest' => 'Pinterest' ] as $rr_key => $rr_name ) : ?>
			<?php if ( rr_opt( $rr_key ) ) : ?><a href="<?php echo esc_url( rr_opt( $rr_key ) ); ?>"><?php echo esc_html( $rr_name ); ?></a><?php endif; ?>
		<?php endforeach; ?>
	</div>
	</div>
</header>
