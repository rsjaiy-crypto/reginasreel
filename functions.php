<?php
/**
 * Regina's Reel theme.
 *
 * @package reginas-reel
 */

defined( 'ABSPATH' ) || exit;

require __DIR__ . '/inc/helpers.php';
require __DIR__ . '/inc/parts.php';
require __DIR__ . '/inc/settings.php';
require __DIR__ . '/inc/countries.php';
require __DIR__ . '/inc/facts.php';
require __DIR__ . '/inc/content.php';
require __DIR__ . '/inc/forms.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );
	// Named so WordPress doesn't move the old theme's menus in here by itself.
	register_nav_menus( [ 'rr-a' => 'Menu at the top (leave empty for the usual one)' ] );
	$GLOBALS['content_width'] = 720;
} );

add_action( 'wp_enqueue_scripts', function () {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'reginas-reel', $uri . '/style.css', [], filemtime( $dir . '/style.css' ) );
	wp_enqueue_script( 'reginas-reel', $uri . '/js/site.js', [], filemtime( $dir . '/js/site.js' ), [ 'strategy' => 'defer', 'in_footer' => true ] );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
} );

add_action( 'wp_head', function () {
	echo '<link rel="preload" href="' . esc_url( get_template_directory_uri() . '/assets/fonts/oranienbaum.woff2' ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
}, 1 );

/**
 * Switching the theme on: add the map page if the blog doesn't have one, and
 * put the first countries on the map. Nothing that exists is changed.
 */
add_action( 'after_switch_theme', function () {
	if ( ! get_page_by_path( 'where-ive-been' ) ) {
		wp_insert_post( [
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_title'  => 'Where I’ve been',
			'post_name'   => 'where-ive-been',
		] );
	}
	rr_register_country_type();
	rr_seed_countries();
	flush_rewrite_rules();
} );
