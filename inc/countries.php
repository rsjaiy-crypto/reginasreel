<?php
/**
 * Countries on the "Where I've been" map. Steph adds them in The Reel >
 * Countries: pick a country, add a photo, fill in the boxes.
 *
 * Shapes are in assets/map (Natural Earth, public domain).
 *
 * @package reginas-reel
 */

defined( 'ABSPATH' ) || exit;

function rr_world() {
	static $world = null;
	if ( null === $world ) {
		$world = json_decode( (string) file_get_contents( get_template_directory() . '/assets/map/world.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	return $world;
}

function rr_country_fields() {
	return [
		'moment'     => [ 'One little moment you still think about', 'area' ],
		'read'       => [ 'Read (the book you had with you)', 'text' ],
		'played'     => [ 'Played (the song that takes you back)', 'text' ],
		'play_url'   => [ 'Link for what you played (optional, a song or playlist)', 'url' ],
		'stayed'     => [ 'Stayed (where you stayed)', 'text' ],
		'stay_url'   => [ 'Link for where you stayed (optional, can be an affiliate link)', 'url' ],
		'guide_text' => [ 'Guide button wording (optional)', 'text' ],
		'guide_url'  => [ 'Guide link (optional; empty finds your posts by itself)', 'url' ],
	];
}

function rr_register_country_type() {
	register_post_type( 'rr_country', [
		'labels'              => [
			'name'               => 'Countries',
			'singular_name'      => 'Country',
			'add_new'            => 'Add a country',
			'add_new_item'       => 'Add a country',
			'edit_item'          => 'Edit country',
			'featured_image'     => 'Photo to fill the country with',
			'set_featured_image' => 'Choose a photo',
			'not_found'          => 'No countries yet.',
		],
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => 'the-reel',
		'exclude_from_search' => true,
		'supports'            => [ 'thumbnail', 'page-attributes' ],
	] );
}
add_action( 'init', 'rr_register_country_type' );

add_action( 'add_meta_boxes_rr_country', function () {
	add_meta_box( 'rr-country', 'The country', 'rr_country_box', 'rr_country', 'normal', 'high' );
} );

function rr_country_box( $post ) {
	wp_nonce_field( 'rr_country', 'rr_country_nonce' );
	$now = get_post_meta( $post->ID, 'rr_id', true );
	?>
	<p><label for="rr-id"><strong>Which country?</strong></label><br>
	<select id="rr-id" name="rr_c[id]" style="min-width:280px">
		<option value="">Choose…</option>
		<?php foreach ( rr_world()['c'] as $c ) : ?>
			<option value="<?php echo esc_attr( $c['id'] ); ?>" <?php selected( $now, $c['id'] ); ?>><?php echo esc_html( $c['n'] ); ?></option>
		<?php endforeach; ?>
	</select></p>
	<?php foreach ( rr_country_fields() as $key => $f ) : ?>
		<p><label for="rr-<?php echo esc_attr( $key ); ?>"><strong><?php echo esc_html( $f[0] ); ?></strong></label><br>
		<?php if ( 'area' === $f[1] ) : ?>
			<textarea id="rr-<?php echo esc_attr( $key ); ?>" name="rr_c[<?php echo esc_attr( $key ); ?>]" rows="3" class="large-text"><?php echo esc_textarea( get_post_meta( $post->ID, 'rr_' . $key, true ) ); ?></textarea>
		<?php else : ?>
			<input id="rr-<?php echo esc_attr( $key ); ?>" name="rr_c[<?php echo esc_attr( $key ); ?>]" type="text" class="large-text" value="<?php echo esc_attr( get_post_meta( $post->ID, 'rr_' . $key, true ) ); ?>">
		<?php endif; ?></p>
	<?php endforeach; ?>
	<p><strong>Second photo (optional). Shows as an instant photo beside the words.</strong></p>
	<?php rr_photo_picker( 'rr_c[second]', (int) get_post_meta( $post->ID, 'rr_second', true ) ); ?>
	<p class="description">Leave a box empty and it won’t show. The country lights up on the map when you press Publish.</p>
	<?php
}

add_action( 'save_post_rr_country', function ( $post_id ) {
	if ( ! isset( $_POST['rr_country_nonce'], $_POST['rr_c'] ) || ! wp_verify_nonce( sanitize_key( $_POST['rr_country_nonce'] ), 'rr_country' ) || ! current_user_can( 'edit_post', $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	$in = wp_unslash( (array) $_POST['rr_c'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- cleaned per field below.
	$id = sanitize_title( $in['id'] ?? '' );
	update_post_meta( $post_id, 'rr_id', $id );
	foreach ( rr_country_fields() as $key => $f ) {
		$v = (string) ( $in[ $key ] ?? '' );
		$v = 'url' === $f[1] ? esc_url_raw( trim( $v ) ) : ( 'area' === $f[1] ? sanitize_textarea_field( $v ) : sanitize_text_field( $v ) );
		update_post_meta( $post_id, 'rr_' . $key, $v );
	}
	update_post_meta( $post_id, 'rr_second', absint( $in['second'] ?? 0 ) );
	// The country's name is its title, so the list in the dashboard reads well.
	$name = rr_country_name( $id );
	if ( $name && get_post_field( 'post_title', $post_id ) !== $name ) {
		wp_update_post( [ 'ID' => $post_id, 'post_title' => $name ] );
	}
} );

/** A new country goes to the end of the row. "Order" on the right moves it. */
add_filter( 'wp_insert_post_data', function ( $data, $post ) {
	if ( 'rr_country' === $data['post_type'] && 'publish' === $data['post_status'] && ! $data['menu_order'] ) {
		$last = get_posts( [ 'post_type' => 'rr_country', 'posts_per_page' => 1, 'orderby' => 'menu_order', 'order' => 'DESC', 'exclude' => [ (int) ( $post['ID'] ?? 0 ) ] ] );
		$data['menu_order'] = $last ? $last[0]->menu_order + 1 : 1;
	}
	return $data;
}, 10, 2 );

function rr_country_name( $id ) {
	foreach ( rr_world()['c'] as $c ) {
		if ( $c['id'] === $id ) {
			return $c['n'];
		}
	}
	return '';
}

/** A country from the name someone would type, or null. */
function rr_find_country( $name ) {
	$slug = sanitize_title( remove_accents( trim( $name ) ) );
	$also = [ 'cape-verde' => 'cabo-verde', 'uae' => 'united-arab-emirates', 'usa' => 'united-states', 'uk' => 'united-kingdom', 'turkiye' => 'turkey', 'czechia' => 'czech-republic' ];
	$slug = $also[ $slug ] ?? $slug;
	foreach ( rr_world()['c'] as $c ) {
		if ( $slug === $c['id'] || $slug === sanitize_title( remove_accents( $c['n'] ) ) ) {
			return $c;
		}
	}
	return null;
}

/** The wish list from Settings, as id => the name she typed. Places she has been drop off. */
function rr_wish_list( $been ) {
	$out = [];
	foreach ( rr_rows( 'wish_list', 1 ) as $row ) {
		$c = rr_find_country( $row[0] );
		if ( $c && ! isset( $been[ $c['id'] ] ) ) {
			$out[ $c['id'] ] = wp_strip_all_tags( $row[0] );
		}
	}
	return $out;
}

/** Everything the map page needs about each country, in order. */
function rr_countries() {
	$out = [];
	foreach ( get_posts( [ 'post_type' => 'rr_country', 'posts_per_page' => -1, 'orderby' => [ 'menu_order' => 'ASC', 'title' => 'ASC' ] ] ) as $p ) {
		$id = get_post_meta( $p->ID, 'rr_id', true );
		if ( ! $id || isset( $out[ $id ] ) || ! preg_match( '/^[a-z0-9-]+$/', $id ) ) {
			continue;
		}
		$c = [ 'id' => $id, 'name' => $p->post_title ];
		foreach ( array_keys( rr_country_fields() ) as $key ) {
			$c[ $key ] = (string) get_post_meta( $p->ID, 'rr_' . $key, true );
		}
		$photo    = get_the_post_thumbnail_url( $p, 'large' );
		$usual    = get_post_meta( $p->ID, 'rr_usual_photo', true );
		$own      = '/assets/img/m_' . $id;
		$has_own  = file_exists( get_template_directory() . $own . '.jpg' );
		$c['img'] = $photo ? $photo : ( $has_own ? get_template_directory_uri() . $own . '.jpg' : ( $usual ? rr_img( $usual ) : '' ) );
		// The second photo, shown as an instant photo beside the words.
		$second    = (int) get_post_meta( $p->ID, 'rr_second', true );
		$c['snap'] = $second ? (string) wp_get_attachment_image_url( $second, 'large' ) : '';
		if ( ! $c['snap'] && file_exists( get_template_directory() . $own . '-2.jpg' ) ) {
			$c['snap'] = get_template_directory_uri() . $own . '-2.jpg';
		}
		$file       = get_template_directory() . '/assets/map/' . $id . '.txt';
		$c['shape'] = is_readable( $file ) ? (string) file_get_contents( $file ) : ''; // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( ! $c['guide_url'] ) {
			$term = get_term_by( 'slug', 'united-arab-emirates' === $id ? 'uae' : $id, 'category' );
			if ( $term && $term->count > 0 ) {
				$c['guide_url']  = get_term_link( $term );
				$c['guide_text'] = $c['guide_text'] ? $c['guide_text'] : 'Your guide to ' . $c['name'];
			}
		} elseif ( ! $c['guide_text'] ) {
			$c['guide_text'] = 'Read the guide';
		}
		$out[ $id ] = $c;
	}
	return $out;
}

/**
 * Everywhere Steph has been, from her Pangea map (December 2026). Runs once,
 * and only adds countries that aren't there yet.
 */
function rr_seed_countries() {
	if ( (int) get_option( 'rr_seeded' ) >= 6 ) {
		return;
	}
	$first = [
		'morocco'              => [ 'madrasa', [ 'stayed' => 'Dar Zelda, Marrakech', 'guide_text' => 'Marrakech and the Sahara in 10 days', 'guide_url' => home_url( '/is-marrakech-worth-visiting/' ) ] ],
		'peru'                 => [ '' ],
		'spain'                => [ 'seville' ],
		'indonesia'            => [ 'bali' ],
		'japan'                => [ 'osaka' ],
		'mexico'               => [ '' ],
		'colombia'             => [ '' ],
		'vietnam'              => [ 'bike' ],
		'france'               => [ 'nice' ],
		'italy'                => [ '' ],
		'nigeria'              => [ '' ],
		'united-states'        => [ '' ],
		'united-kingdom'       => [ '' ],
		'argentina'            => [ '' ],
		'brazil'               => [ '' ],
		'cyprus'               => [ '' ],
		'denmark'              => [ '' ],
		'germany'              => [ '' ],
		'greece'               => [ '' ],
		'hungary'              => [ '' ],
		'malaysia'             => [ '' ],
		'poland'               => [ '' ],
		'portugal'             => [ '' ],
		'thailand'             => [ '' ],
		'turkey'               => [ '' ],
		'united-arab-emirates' => [ '' ],
		'uruguay'              => [ '' ],
	];
	$have = [];
	foreach ( get_posts( [ 'post_type' => 'rr_country', 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids' ] ) as $p ) {
		$have[] = get_post_meta( $p, 'rr_id', true );
	}
	$n = 0;
	foreach ( $first as $id => $c ) {
		$n++;
		if ( in_array( $id, $have, true ) || ! rr_country_name( $id ) ) {
			continue;
		}
		$post = wp_insert_post( [ 'post_type' => 'rr_country', 'post_status' => 'publish', 'post_title' => rr_country_name( $id ), 'menu_order' => $n ] );
		if ( ! $post || is_wp_error( $post ) ) {
			continue;
		}
		update_post_meta( $post, 'rr_id', $id );
		update_post_meta( $post, 'rr_usual_photo', $c[0] );
		foreach ( $c[1] ?? [] as $key => $v ) {
			update_post_meta( $post, 'rr_' . $key, $v );
		}
	}
	// Steph's own words, only where the box is still empty.
	$moments = [
		'peru'      => 'Peru is my favourite. The landscape is vast and it never stops changing: desert, then coast, then the Amazon. The people are so kind, and the food! Ceviche, causa, lomo saltado and a pisco sour. It’s criminally underrated as a food capital of the world, and I really wish more people knew.',
		'mexico'    => 'Mexico is just good vibes. It’s vibrant, it’s fun, there’s always something to do and the food is amazing. It’s even better once you’ve made friends there.',
		'colombia'  => 'Colombians are some of the warmest people I’ve come across. Kind, joyful and so soulful. I went to Comuna 13, went clubbing with the locals and just had fun. I found amazing food and a country full of colour. The women in my group arrived wary and left feeling so safe and seen. Still, keep your wits about you, men especially.',
		'argentina' => 'I didn’t really love Argentina, if I’m honest with you. But I did love Iguazu Falls. It makes you see yourself as small and insignificant, really and truly, and it’s beautiful. This was my first introduction to Latin America, and Iguazu showed me the warmth I didn’t get from Buenos Aires.',
		'thailand'  => 'The land of smiles, and a nomad’s paradise. I was up north in Chiang Mai, which has amazing temples and is great for artisans. Go to Baan Kang Wat, an artists’ village where you can eat, wander and even make your own book.',
	];
	$old_colombia = 'Colombians are some of the warmest people I’ve come across. Kind, joyful and so soulful. I went to Comuna 13, went clubbing with the locals and just had fun. People used to be scared to come here. I found amazing food and a country full of colour.';
	$more = [
		'vietnam' => [ 'read' => 'Truth or Dare by Danielle Allen, the book that got me reading again', 'played' => 'Sounds of Pessin, the playlist we made in Hanoi', 'play_url' => 'https://open.spotify.com/playlist/7t5h8OC0REsQayhDlGKuOx' ],
		'greece'  => [ 'played' => 'Shakin Ass on a Yacht', 'play_url' => 'https://open.spotify.com/playlist/4kMvlXMInuCzrgkBMq2VdR' ],
		'morocco' => [ 'played' => 'Sahara Vibes, my desert playlist', 'play_url' => 'https://open.spotify.com/playlist/4XxBobb3x7GJbTPCN2YPqe' ],
		'nigeria' => [ 'played' => 'Hall party', 'play_url' => 'https://open.spotify.com/playlist/188jM1Pf6I3fJ1PkdElAW3' ],
		'germany' => [ 'played' => 'Berlin Carnival', 'play_url' => 'https://open.spotify.com/playlist/4PZfSrRCJHtKOWPRd0AXp2' ],
		'spain'   => [ 'played' => 'SEVILLA, my playlist from living there', 'play_url' => 'https://open.spotify.com/playlist/5F6sszhxyN8OvkY8mPHU6h' ],
	];
	foreach ( get_posts( [ 'post_type' => 'rr_country', 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids' ] ) as $p ) {
		$id = get_post_meta( $p, 'rr_id', true );
		$now = (string) get_post_meta( $p, 'rr_moment', true );
		if ( isset( $moments[ $id ] ) && ( '' === $now || ( 'colombia' === $id && $old_colombia === $now ) ) ) {
			update_post_meta( $p, 'rr_moment', $moments[ $id ] );
		}
		// Skip the lot if she has written her own, so a link never sits on the wrong words.
		foreach ( [ [ 'read' ], [ 'played', 'play_url' ] ] as $set ) {
			if ( ! isset( $more[ $id ][ $set[0] ] ) || get_post_meta( $p, 'rr_' . $set[0], true ) || ( isset( $set[1] ) && get_post_meta( $p, 'rr_' . $set[1], true ) ) ) {
				continue;
			}
			foreach ( $set as $key ) {
				update_post_meta( $p, 'rr_' . $key, $more[ $id ][ $key ] );
			}
		}
	}
	// Her new playlist, if Settings was already saved with the old one.
	$saved = get_option( 'rr_options' );
	if ( is_array( $saved ) && false !== strpos( (string) ( $saved['spotify'] ?? '' ), '5kTjk9L78IZjLviMNOh2D5' ) ) {
		$saved['spotify'] = 'https://open.spotify.com/playlist/3bBZxK3XIam2SzwH94oRIP';
		update_option( 'rr_options', $saved );
	}
	update_option( 'rr_seeded', 6 );
}
// Catches a theme update as well as a first switch-on.
add_action( 'admin_init', 'rr_seed_countries' );
