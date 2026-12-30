<?php
/**
 * The contact form and The BTS Reel List sign-up.
 *
 * Every contact message is saved in The Reel > Messages as well as emailed,
 * so nothing is lost if an email goes missing. Sign-ups go to Klaviyo when
 * its two IDs are set, and are saved here when they aren't or Klaviyo says no.
 *
 * @package reginas-reel
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'rr_message', [
		'labels'              => [ 'name' => 'Messages', 'singular_name' => 'Message', 'edit_item' => 'Message', 'not_found' => 'No messages yet.' ],
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => 'the-reel',
		'exclude_from_search' => true,
		'supports'            => [ 'title', 'editor' ],
		// Messages hold people's email addresses, so only administrators see them.
		'capabilities'        => array_fill_keys( [ 'edit_post', 'read_post', 'delete_post', 'edit_posts', 'edit_others_posts', 'publish_posts', 'read_private_posts', 'delete_posts', 'delete_others_posts', 'delete_private_posts', 'delete_published_posts', 'edit_private_posts', 'edit_published_posts' ], 'manage_options' ) + [ 'create_posts' => 'do_not_allow' ],
		'map_meta_cap'        => false,
	] );
} );

/** Hidden fields every form needs. The "website" box is a trap for bots. */
function rr_form_fields( $form ) {
	?>
	<input type="hidden" name="rr_form" value="<?php echo esc_attr( $form ); ?>">
	<div class="trap" aria-hidden="true"><label>Website <input type="text" name="rr_website" tabindex="-1" autocomplete="off"></label></div>
	<?php if ( rr_form_failed( $form ) ) : ?>
		<p class="form-error" role="alert">Something didn’t send. Check your email address and try again<?php echo 'contact' === $form ? ', or message me on Instagram' : ''; ?>.</p>
	<?php endif; ?>
	<?php
}

function rr_form_sent( $form ) {
	return isset( $_GET['sent'] ) && $form === $_GET['sent']; // phpcs:ignore WordPress.Security
}
function rr_form_failed( $form ) {
	return isset( $_GET['unsent'] ) && $form === $_GET['unsent']; // phpcs:ignore WordPress.Security
}

function rr_signup_form( $where ) {
	if ( rr_form_sent( 'signup' ) ) {
		echo '<p class="signup__done" id="signup" role="status" tabindex="-1">You’re on the list. Talk soon!</p>';
		return;
	}
	?>
	<form method="post" class="signup signup--<?php echo esc_attr( $where ); ?>" id="signup">
		<label for="em-<?php echo esc_attr( $where ); ?>">Email address</label>
		<input id="em-<?php echo esc_attr( $where ); ?>" name="rr_email" type="email" autocomplete="email" required>
		<?php rr_form_fields( 'signup' ); ?>
		<button type="submit">Join the list</button>
		<p class="signup__small">Unsubscribe whenever you like. <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a></p>
	</form>
	<?php
}

function rr_save_message( $title, $body ) {
	return wp_insert_post( [ 'post_type' => 'rr_message', 'post_status' => 'private', 'post_title' => $title, 'post_content' => $body ] );
}

/** Add someone to the Klaviyo list with the public ID. True if Klaviyo took it. */
function rr_klaviyo_subscribe( $email ) {
	$company = trim( (string) rr_opt( 'klaviyo_company' ) );
	$list    = trim( (string) rr_opt( 'klaviyo_list' ) );
	if ( ! $company || ! $list ) {
		return false;
	}
	$res = wp_remote_post( 'https://a.klaviyo.com/client/subscriptions?company_id=' . rawurlencode( $company ), [
		'timeout' => 10,
		'headers' => [ 'Content-Type' => 'application/vnd.api+json', 'Accept' => 'application/vnd.api+json', 'revision' => '2024-10-15' ],
		'body'    => wp_json_encode( [ 'data' => [
			'type'          => 'subscription',
			'attributes'    => [
				'custom_source' => 'Regina’s Reel blog',
				'profile'       => [ 'data' => [ 'type' => 'profile', 'attributes' => [ 'email' => $email ] ] ],
			],
			'relationships' => [ 'list' => [ 'data' => [ 'type' => 'list', 'id' => $list ] ] ],
		] ] ),
	] );
	return ! is_wp_error( $res ) && wp_remote_retrieve_response_code( $res ) < 300;
}

add_action( 'template_redirect', function () {
	// phpcs:disable WordPress.Security.NonceVerification -- public forms; a cached page would hold a stale nonce.
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || empty( $_POST['rr_form'] ) ) {
		return;
	}
	$form = 'contact' === $_POST['rr_form'] ? 'contact' : 'signup';
	$back = remove_query_arg( [ 'sent', 'unsent' ] );
	$go   = function ( $ok ) use ( $form, $back ) {
		wp_safe_redirect( add_query_arg( $ok ? 'sent' : 'unsent', $form, $back ) . ( 'contact' === $form ? ( $ok ? '#sent' : '' ) : '#signup' ), 303 );
		exit;
	};

	if ( ! empty( $_POST['rr_website'] ) ) {
		$go( true ); // A bot. Say thanks and keep nothing.
	}
	$key  = 'rr_f_' . md5( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) . wp_salt() );
	$sent = (int) get_transient( $key );
	if ( $sent >= 8 ) {
		$go( false );
	}
	$email = sanitize_email( wp_unslash( $_POST['rr_email'] ?? '' ) );
	if ( ! is_email( $email ) ) {
		$go( false );
	}
	set_transient( $key, $sent + 1, HOUR_IN_SECONDS );
	$to = rr_opt( 'email_to' );
	$to = is_email( $to ) ? $to : get_option( 'admin_email' );

	if ( 'signup' === $form ) {
		$ok = rr_klaviyo_subscribe( $email );
		if ( ! $ok ) {
			$ok = (bool) rr_save_message( 'Sign-up: ' . $email, 'The BTS Reel List: ' . $email );
		}
		$go( $ok );
	}

	$name = mb_substr( sanitize_text_field( wp_unslash( $_POST['rr_name'] ?? '' ) ), 0, 120 );
	$text = mb_substr( sanitize_textarea_field( wp_unslash( $_POST['rr_message'] ?? '' ) ), 0, 8000 );
	if ( ! $name || ! $text ) {
		$go( false );
	}
	$body   = "From: {$name} <{$email}>\n\n{$text}";
	$saved  = rr_save_message( 'Message from ' . $name, esc_html( $body ) );
	$mailed = wp_mail( $to, 'Regina’s Reel: message from ' . $name, $body, [ 'Reply-To: ' . $email ] );
	$go( $saved || $mailed );
	// phpcs:enable
} );
