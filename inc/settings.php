<?php
/**
 * The Reel > Settings: everything Steph can change without code.
 *
 * @package reginas-reel
 */

defined( 'ABSPATH' ) || exit;

function rr_settings_fields() {
	$two = 'One per line. Split the parts with a | line.';
	return [
		'Right now I’m… (link in bio)' => [
			'now_playing'  => [ 'Playing', 'text' ],
			'now_reading'  => [ 'Reading', 'text' ],
			'now_dreaming' => [ 'Dreaming', 'text', 'Starts with “of”, as in “Dreaming of Cape Town”.' ],
		],
		'Link in bio' => [
			'links_intro'     => [ 'Line under your name', 'text' ],
			'tickets'         => [ 'Travel tickets', 'area', $two . ' Order: ticket stub | title | line | brand | link' ],
			'work_production' => [ 'Clapperboard: Production', 'text' ],
			'work_starring'   => [ 'Clapperboard: Starring', 'text' ],
			'work_take'       => [ 'Clapperboard: Take', 'text' ],
			'work_url'        => [ 'Clapperboard button link', 'url' ],
		],
		'About page' => [
			'about_intro' => [ 'Intro', 'area' ],
			'about_steps' => [ 'How I got here', 'area', $two . ' Order: label | story' ],
			'about_why'   => [ 'Why Regina’s Reel?', 'area', 'Each line is a new paragraph.' ],
			'about_qa'    => [ 'A little more about me', 'area', $two . ' Order: question | answer' ],
			'about_now'   => [ 'What I’m up to now', 'area', $two . ' Order: name | line | link' ],
			'spotify'     => [ 'Spotify playlist link', 'url' ],
			'author_bio'  => [ 'Short bio under each post', 'area' ],
		],
		'Homepage and destinations' => [
			'popular'      => [ 'Popular searches', 'area', $two . ' Order: name | link' ],
			'destinations' => [ 'Destination cards, in order', 'area', 'One category slug per line, such as peru. A place shows once its category exists. Its photo is set in Posts > Categories.' ],
		],
		'Map page' => [
			'map_line'  => [ 'Line above the map', 'area', '[countries] and [continents] count themselves.' ],
			'wish_list' => [ 'My wish list', 'area', 'One country per line. They show in stripes on the map. Once you add a place in The Reel > Countries, it comes off this list by itself.' ],
		],
		'Plan with me page' => [
			'plan_intro'     => [ 'Intro', 'area' ],
			'plan_hotel_url' => [ '“Book a hotel with me” link', 'url' ],
			'plan_trip_url'  => [ '“Plan my whole trip” link', 'url' ],
			'plan_two'       => [ 'Two ways to book: the line under it', 'area' ],
			'plan_me'        => [ 'Book with me', 'area', 'One point per line.' ],
			'plan_diy'       => [ 'Book it yourself', 'area', 'One point per line.' ],
			'plan_steps'     => [ 'How it works', 'area', $two . ' Order: label | what happens' ],
			'plan_qa'        => [ 'Good questions', 'area', $two . ' Order: question | answer' ],
		],
		'Quick facts' => [
			'dollar_rate' => [ 'US dollars to the pound', 'text', 'Used to show rough dollars beside your pound prices in Quick facts. Check it a few times a year. Empty turns the dollars off.' ],
		],
		'Your links' => [
			'instagram'  => [ 'Instagram', 'url' ],
			'tiktok'     => [ 'TikTok', 'url' ],
			'pinterest'  => [ 'Pinterest', 'url' ],
			'substack'   => [ 'Read, Played, Stayed (Substack)', 'url' ],
			'travel_songs' => [ 'Songs discovered on my travels (Spotify, on the map page)', 'url' ],
			'google_map' => [ 'Places I’ve loved (Google Maps)', 'url' ],
		],
		'Emails and affiliates' => [
			'email_to'            => [ 'Send contact messages to', 'email', 'Empty uses the site’s main email address.' ],
			'klaviyo_company'     => [ 'Klaviyo public ID (six characters)', 'text', 'Klaviyo > Settings > API keys. The public one only, never a private key.' ],
			'klaviyo_list'        => [ 'Klaviyo list ID for The BTS Reel List', 'text', 'Until both are filled in, sign-ups are kept in The Reel > Messages.' ],
			'disclosure'          => [ 'Ad line at the top of posts', 'text', 'Shows only when a post has a starred link in it.' ],
			'ad_sites'            => [ 'Sites that pay you commission', 'area', 'One per line, such as booking.com. Links to these get a * by themselves in posts, so you never have to type it.' ],
			'head_code'           => [ 'Stay22 and Travelpayouts code', 'code', 'Paste the scripts they give you. They load on every page.' ],
			'instagram_shortcode' => [ 'Instagram feed shortcode', 'text', 'From a feed plugin. Empty shows four photos.' ],
		],
	];
}

/** The tabs across the top of Settings: name, the groups on it, its photos. */
function rr_settings_tabs() {
	return [
		'home'  => [ 'Homepage', [ 'Homepage and destinations' ], [ 'hero', 'portrait', 'bali', 'seville', 'hands' ] ],
		'about' => [ 'About', [ 'About page' ], [ 'desert', 'bike' ] ],
		'bio'   => [ 'Link in bio', [ 'Right now I’m… (link in bio)', 'Link in bio' ], [ 'sling', 'kit' ] ],
		'plan'  => [ 'Plan with me', [ 'Plan with me page' ], [ 'madrasa', 'tea' ] ],
		'map'   => [ 'Map', [ 'Map page' ], [] ],
		'facts' => [ 'Quick facts', [ 'Quick facts' ], [] ],
		'links' => [ 'Your links and Contact', [ 'Your links' ], [ 'gate' ] ],
		'money' => [ 'Emails and affiliates', [ 'Emails and affiliates' ], [] ],
	];
}

function rr_photo_slots() {
	return [
		'hero'     => 'Homepage top photo',
		'portrait' => 'Homepage and author photo',
		'desert'   => 'About page top photo',
		'bike'     => 'About page film frame, link in bio',
		'gate'     => 'Contact page photo',
		'madrasa'  => 'Plan with me top photo',
		'tea'      => 'Plan with me second photo',
		'seville'  => 'Seville, on the homepage and About page',
		'bali'     => 'Bali, on the homepage',
		'hands'    => 'Fancy coming with me?',
		'sling'    => 'Link in bio: packing list',
		'kit'      => 'Link in bio: Read, Played, Stayed',
	];
}

add_action( 'admin_menu', function () {
	add_menu_page( 'The Reel', 'The Reel', 'edit_pages', 'the-reel', 'rr_settings_page', 'dashicons-video-alt', 3 );
	add_submenu_page( 'the-reel', 'Settings', 'Settings', 'edit_pages', 'the-reel', 'rr_settings_page' );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( 'toplevel_page_the-reel' === $hook || 'rr_country' === get_current_screen()->post_type || in_array( $hook, [ 'term.php', 'edit-tags.php' ], true ) ) {
		wp_enqueue_media();
		wp_enqueue_script( 'rr-admin', get_template_directory_uri() . '/js/admin.js', [ 'jquery' ], filemtime( get_template_directory() . '/js/admin.js' ), true );
	}
} );

/** A photo picker. */
function rr_photo_picker( $name, $id ) {
	$url = $id ? wp_get_attachment_image_url( $id, 'medium' ) : '';
	?>
	<span class="rr-photo">
		<img src="<?php echo esc_url( $url ); ?>" alt="" style="max-width:180px;max-height:140px;display:<?php echo $url ? 'block' : 'none'; ?>;margin:0 0 8px">
		<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $id ? $id : '' ); ?>">
		<button type="button" class="button rr-pick">Choose photo</button>
		<button type="button" class="button-link rr-clear" style="margin-left:8px">Use the usual one</button>
	</span>
	<?php
}

function rr_settings_page() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	$tabs = rr_settings_tabs();
	$tab  = sanitize_key( $_GET['tab'] ?? '' ); // phpcs:ignore WordPress.Security.NonceVerification -- only picks what to show.
	$tab  = isset( $tabs[ $tab ] ) ? $tab : 'home';
	if ( isset( $_POST['rr_save'] ) && check_admin_referer( 'rr_settings' ) ) {
		$in  = wp_unslash( $_POST['rr'] ?? [] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$old = (array) get_option( 'rr_options', [] );
		$new = $old;
		foreach ( rr_settings_fields() as $fields ) {
			foreach ( $fields as $key => $f ) {
				if ( ! isset( $in[ $key ] ) || ! is_string( $in[ $key ] ) ) {
					continue;
				}
				switch ( $f[1] ) {
					case 'url':
						$new[ $key ] = esc_url_raw( trim( $in[ $key ] ) );
						break;
					case 'email':
						$new[ $key ] = sanitize_email( $in[ $key ] );
						break;
					case 'area':
						$new[ $key ] = rr_text( str_replace( "\r\n", "\n", trim( $in[ $key ] ) ) );
						break;
					case 'code':
						// Only someone WordPress trusts with raw code can change this.
						if ( current_user_can( 'unfiltered_html' ) ) {
							$new[ $key ] = trim( $in[ $key ] );
						}
						break;
					default:
						$new[ $key ] = sanitize_text_field( $in[ $key ] );
				}
			}
		}
		// Only this tab's photos were sent, so the others stay as they are.
		$sent          = array_map( 'absint', array_intersect_key( (array) ( $in['photos'] ?? [] ), rr_photo_slots() ) );
		$new['photos'] = array_filter( $sent + (array) ( $old['photos'] ?? [] ) );
		update_option( 'rr_options', $new );
		echo '<div class="notice notice-success is-dismissible"><p>Saved.</p></div>';
	}
	$photos = (array) rr_opt( 'photos' );
	?>
	<div class="wrap">
		<h1>The Reel: settings</h1>
		<nav class="nav-tab-wrapper" aria-label="Settings pages" style="margin-bottom:16px">
			<?php foreach ( $tabs as $key => $t ) : ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=the-reel&tab=' . $key ) ); ?>" class="nav-tab<?php echo $key === $tab ? ' nav-tab-active' : ''; ?>"<?php echo $key === $tab ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $t[0] ); ?></a>
			<?php endforeach; ?>
		</nav>
		<p>Change the wording here and press Save. Each tab saves on its own. Links, <code>&lt;em&gt;</code> and <code>&lt;strong&gt;</code> work in the longer boxes.</p>
		<form method="post">
			<?php wp_nonce_field( 'rr_settings' ); ?>
			<?php foreach ( array_intersect_key( rr_settings_fields(), array_flip( $tabs[ $tab ][1] ) ) as $group => $fields ) : ?>
				<h2><?php echo esc_html( $group ); ?></h2>
				<table class="form-table" role="presentation">
					<?php foreach ( $fields as $key => $f ) : ?>
						<?php
						if ( 'code' === $f[1] && ! current_user_can( 'unfiltered_html' ) ) {
							continue;
						}
						$id = 'rr-' . $key;
						?>
						<tr>
							<th scope="row"><label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $f[0] ); ?></label></th>
							<td>
								<?php if ( in_array( $f[1], [ 'area', 'code' ], true ) ) : ?>
									<textarea id="<?php echo esc_attr( $id ); ?>" name="rr[<?php echo esc_attr( $key ); ?>]" rows="<?php echo 'code' === $f[1] ? 5 : 7; ?>" class="large-text<?php echo 'code' === $f[1] ? ' code' : ''; ?>"><?php echo esc_textarea( rr_opt( $key ) ); ?></textarea>
								<?php else : ?>
									<input id="<?php echo esc_attr( $id ); ?>" name="rr[<?php echo esc_attr( $key ); ?>]" type="<?php echo 'email' === $f[1] ? 'email' : 'text'; ?>" class="large-text" value="<?php echo esc_attr( rr_opt( $key ) ); ?>">
								<?php endif; ?>
								<?php if ( ! empty( $f[2] ) ) : ?><p class="description"><?php echo esc_html( $f[2] ); ?></p><?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
			<?php endforeach; ?>
			<?php if ( $tabs[ $tab ][2] ) : ?>
			<h2>Photos</h2>
			<table class="form-table" role="presentation">
				<?php foreach ( array_intersect_key( rr_photo_slots(), array_flip( $tabs[ $tab ][2] ) ) as $key => $label ) : ?>
					<tr><th scope="row"><?php echo esc_html( $label ); ?></th><td><?php rr_photo_picker( 'rr[photos][' . $key . ']', (int) ( $photos[ $key ] ?? 0 ) ); ?></td></tr>
				<?php endforeach; ?>
			</table>
			<?php endif; ?>
			<p class="submit"><button class="button button-primary button-hero" name="rr_save" value="1">Save</button></p>
		</form>
	</div>
	<?php
}

/** Stay22, Travelpayouts and the like. */
add_action( 'wp_head', function () {
	$code = (string) rr_opt( 'head_code' );
	if ( $code ) {
		echo "\n" . $code . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- saved only by users with unfiltered_html.
	}
}, 20 );

/** A photo for each destination category. */
add_action( 'category_edit_form_fields', function ( $term ) {
	?>
	<tr class="form-field"><th scope="row">Destination photo</th><td>
		<?php rr_photo_picker( 'rr_photo', (int) get_term_meta( $term->term_id, 'rr_photo', true ) ); ?>
		<p class="description">Shown on Destinations with the name written across it. No need to add writing to the photo.</p>
		<?php wp_nonce_field( 'rr_term', 'rr_term_nonce' ); ?>
	</td></tr>
	<?php
} );
add_action( 'edited_category', function ( $id ) {
	if ( isset( $_POST['rr_photo'], $_POST['rr_term_nonce'] ) && wp_verify_nonce( sanitize_key( $_POST['rr_term_nonce'] ), 'rr_term' ) && current_user_can( 'edit_term', $id ) ) {
		update_term_meta( $id, 'rr_photo', absint( $_POST['rr_photo'] ) );
	}
} );
