<?php
/**
 * What happens to a post's words on the way to the page. Nothing here
 * changes what is saved: switch the theme off and the posts are as they were.
 *
 * @package reginas-reel
 */

defined( 'ABSPATH' ) || exit;

/** Links and photos that still point at the address IONOS gave the site while it was being moved. */
function rr_fix_old_address( $html ) {
	return is_string( $html ) ? str_replace( [ 'https://reginasreel5554.live-website.com', 'http://reginasreel5554.live-website.com' ], untrailingslashit( home_url() ), $html ) : $html;
}
add_filter( 'the_content', 'rr_fix_old_address', 99 );
add_filter( 'widget_text', 'rr_fix_old_address', 99 );
add_filter( 'widget_block_content', 'rr_fix_old_address', 99 );
add_filter( 'nav_menu_link_attributes', function ( $atts ) {
	$atts['href'] = rr_fix_old_address( $atts['href'] ?? '' );
	return $atts;
} );

/** Is this post a list to tick off? */
function rr_is_checklist( $post_id ) {
	$set = get_post_meta( $post_id, 'rr_checklist', true );
	return '' === $set ? 'packing-list-for-women' === get_post_field( 'post_name', $post_id ) : '1' === $set;
}

/**
 * Put a * after every link to a site that pays commission. The list of sites
 * is in The Reel > Settings. A link that already has one is left alone.
 */
function rr_star_links( $html ) {
	$sites = implode( '|', array_map( fn( $s ) => preg_quote( $s, '~' ), preg_split( '/[\s,]+/', strtolower( (string) rr_opt( 'ad_sites' ) ), -1, PREG_SPLIT_NO_EMPTY ) ) );
	if ( ! $sites ) {
		return $html;
	}
	return preg_replace( '~<a\b[^>]*\bhref=["\']https?://(?:[^/"\']*\.)?(?:' . $sites . ')(?=[/:?#"\'])[^>]*>(?:(?!</a>).)*+</a>(?!\s*(?:</(?:strong|em|b)>\s*)*(?:\*|<sup class="ad"))~isu', '$0<sup class="ad"><span aria-hidden="true">*</span><span class="sr-only"> (ad)</span></sup>', $html ) ?? $html;
}

/** Does this post show the affiliate line? Travel posts do unless told not to. */
function rr_is_affiliate( $post_id ) {
	$set = get_post_meta( $post_id, 'rr_affiliate', true );
	return '' === $set ? has_category( 'travel', $post_id ) : '1' === $set;
}

/** How far down the top photo is cropped, in percent. '' is the usual place. */
function rr_focus( $post_id ) {
	$set = get_post_meta( $post_id, 'rr_focus', true );
	if ( '' !== $set ) {
		return (int) $set;
	}
	$known = [
		'9-fun-things-to-do-in-osaka-that-arent-just-eating' => 68,
		'is-marrakech-worth-visiting'                        => 45,
		'top-3-destinations-remote-year'                     => 62,
	];
	return $known[ get_post_field( 'post_name', $post_id ) ] ?? '';
}

add_action( 'add_meta_boxes_post', function () {
	add_meta_box( 'rr-post', 'Regina’s Reel', function ( $post ) {
		wp_nonce_field( 'rr_post', 'rr_post_nonce' );
		?>
		<p><label><input type="checkbox" name="rr_checklist" value="1" <?php checked( rr_is_checklist( $post->ID ) ); ?>> Readers can tick off the lists</label></p>
		<p><label><input type="checkbox" name="rr_affiliate" value="1" <?php checked( rr_is_affiliate( $post->ID ) ); ?>> Star my affiliate links and show the ad line</label></p>
		<p><label>Top photo: which part to show<br><select name="rr_focus" class="widefat">
			<?php $rr_now = get_post_meta( $post->ID, 'rr_focus', true ); ?>
			<?php foreach ( [ '' => 'The usual', '5' => 'The top', '25' => 'Above the middle', '50' => 'The middle', '70' => 'Below the middle', '95' => 'The bottom' ] as $rr_at => $rr_word ) : ?>
				<option value="<?php echo esc_attr( $rr_at ); ?>" <?php selected( (string) $rr_now, (string) $rr_at ); ?>><?php echo esc_html( $rr_word ); ?></option>
			<?php endforeach; ?>
		</select></label></p>
		<p><label>Pinterest pin link<br><input type="text" name="rr_pin" class="widefat" value="<?php echo esc_attr( get_post_meta( $post->ID, 'rr_pin', true ) ); ?>"></label></p>
		<?php
	}, 'post', 'side' );
} );
add_action( 'save_post_post', function ( $id ) {
	if ( ! isset( $_POST['rr_post_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['rr_post_nonce'] ), 'rr_post' ) || ! current_user_can( 'edit_post', $id ) || wp_is_post_autosave( $id ) ) {
		return;
	}
	update_post_meta( $id, 'rr_checklist', isset( $_POST['rr_checklist'] ) ? '1' : '0' );
	update_post_meta( $id, 'rr_affiliate', isset( $_POST['rr_affiliate'] ) ? '1' : '0' );
	$at = sanitize_text_field( wp_unslash( $_POST['rr_focus'] ?? '' ) );
	update_post_meta( $id, 'rr_focus', is_numeric( $at ) ? (string) min( 100, max( 0, (int) $at ) ) : '' );
	update_post_meta( $id, 'rr_pin', esc_url_raw( wp_unslash( $_POST['rr_pin'] ?? '' ) ) );
} );

/** The "In this guide" list for the post being shown. */
function rr_toc( $add = null ) {
	static $toc = [];
	if ( null !== $add ) {
		$toc = $add;
	}
	return $toc;
}

/** Day labels, time-of-day labels, pro tips and the packing list box. */
add_filter( 'the_content', function ( $html ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $html;
	}
	$days  = [];
	$heads = [];
	$n     = 0;
	$check = rr_is_checklist( get_the_ID() );

	// The facts box waits outside so its own headings are left alone.
	$facts = rr_facts_box( get_the_ID() );
	$html  = rr_place_facts( $html, get_the_ID(), $facts ? '<!--rr-facts-->' : '' );
	if ( $facts ) {
		$heads[2][] = [ 'quick-facts', '', 'Quick facts' ];
	}

	$html = preg_replace_callback( '~<h([2-5])([^>]*)>(.*?)</h\1>~su', function ( $m ) use ( &$days, &$heads, &$n, $check ) {
		$text = trim( html_entity_decode( wp_strip_all_tags( $m[3] ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		if ( '' === $text ) {
			return false === stripos( $m[3], '<img' ) ? '' : $m[3]; // A photo saved as a heading stays.
		}
		// A whole sentence saved as a small heading is an opening line, not a heading.
		if ( (int) $m[1] >= 4 && mb_strlen( $text ) > 80 ) {
			return '<p class="intro">' . $m[3] . '</p>';
		}
		$n++;
		$id    = 'part-' . $n;
		if ( '2' === $m[1] && preg_match( '~Quick Facts~i', $text ) ) {
			$heads[2][] = [ $id, '', $text ];
			return '<h2 id="' . $id . '">' . rr_get_tape( $text, 'clamp(18px, 2vw, 25px)', 'span', -1.4 ) . '</h2>';
		}
		$attrs = preg_match( '/\sid=["\']([^"\']+)/', $m[2], $has ) ? $m[2] : $m[2] . ' id="' . $id . '"';
		$id    = $has[1] ?? $id;

		if ( preg_match( '~^Days?\s+(\d+(?:\s*(?:-|–|to)\s*\d+)?)\s*[:–—-]\s*(.+)$~u', $text, $d ) ) {
			$label = ( preg_match( '/\D/', $d[1] ) ? 'Days ' : 'Day ' ) . preg_replace( '/\s*(?:-|–)\s*/u', ' to ', $d[1] );
			if ( (int) $m[1] < 4 ) {
				$days[] = [ $id, $label, $d[2] ];
			}
			return '<div class="day day--' . $m[1] . '">' . rr_get_tape( $label, (int) $m[1] < 4 ? '22px' : '16px', 'span', $n % 2 ? -1.6 : 1.3 ) . "<h{$m[1]}{$attrs}>" . esc_html( $d[2] ) . "</h{$m[1]}></div>";
		}
		if ( $check && preg_match( '~(Personal Item|Carry-On Essentials|Checked Luggage)~i', $text, $b ) ) {
			$bag     = [ 'personal item' => 'Bag 1', 'carry-on essentials' => 'Bag 2', 'checked luggage' => 'Bag 3' ][ strtolower( $b[1] ) ];
			$days[]  = [ $id, $bag, rtrim( $text, ': ' ) ];
			return '<div class="day">' . rr_get_tape( $bag, '22px', 'span', -1.6 ) . "<h2{$attrs}>" . esc_html( rtrim( $text, ': ' ) ) . '</h2></div>';
		}
		// "Morning:", "Late Lunch (After the Tour):" and other short labels.
		if ( '4' === $m[1] && ':' === substr( $text, -1 ) && mb_strlen( $text ) <= 30 ) {
			return '<h4 class="time" id="' . esc_attr( $id ) . '">' . rr_get_tape( rtrim( $text, ': ' ), '15px', 'span', -1 ) . '</h4>';
		}
		if ( (int) $m[1] < 4 ) {
			$heads[ $m[1] ][] = [ $id, '', rtrim( $text, ': ' ) ];
		}
		return "<h{$m[1]}{$attrs}>" . $m[3] . "</h{$m[1]}>";
	}, $html ) ?? $html;

	$toc = $days;
	if ( count( $toc ) < 3 ) {
		$toc = count( $heads['2'] ?? [] ) >= 3 ? $heads['2'] : ( $heads['3'] ?? [] );
	}
	rr_toc( count( $toc ) >= 3 ? $toc : [] );

	// A time of day followed by a list sits beside it.
	$html = preg_replace( '~(<h4 class="time"(?:(?!</h4>).)*+</h4>)\s*(<ul\b[^>]*>(?:(?!</?ul\b).|(?2))*+</ul>)~su', '<div class="when">$1$2</div>', $html ) ?? $html;

	// "Pro Tip: ..." paragraphs become the tip box.
	$html = preg_replace_callback( '~<p[^>]*>\s*(?:<(?:strong|em|b)>\s*)+Pro[ -]tip:?\s*(?:</(?:strong|em|b)>\s*)+:?(.*?)</p>~isu', function ( $m ) {
		return '<div class="tip">' . rr_get_tape( 'Pro tip', '16px', 'span', -1.5, 'margin:0 0 8px' ) . '<p>' . ltrim( $m[1] ) . '</p></div>';
	}, $html ) ?? $html;

	// The old "Ultimate Packing List" link opened a picture. It's now the box from the design.
	$html = preg_replace_callback( '~<p[^>]*>(?:(?!</p>).)*Budget-Travel-Blog-Pinterest(?:(?!</p>).)*</p>~su', function () {
		return '<div class="pack-box"><p>Not sure how to pack? Always forgetting something?</p><a class="btn btn--dark" href="' . esc_url( rr_url( 'packing' ) ) . '">My packing list</a></div>';
	}, $html, 1 ) ?? $html;

	// On lists, a short line all in bold is the name of the list under it.
	if ( $check ) {
		$html = preg_replace( '~<p[^>]*>\s*<strong>((?:(?!</?(?:strong|p)\b).){1,60})</strong>\s*</p>(?=\s*<ul)~su', '<h3>$1</h3>', $html ) ?? $html;
	}

	// Empty paragraphs left over from the old layout.
	$html = preg_replace( '~<p[^>]*>(?:\s|&nbsp;)*</p>~u', '', $html ) ?? $html;

	$html = str_replace( '<!--rr-facts-->', $facts, $html );

	return rr_is_affiliate( get_the_ID() ) ? rr_star_links( $html ) : $html;
}, 98 );

add_filter( 'excerpt_length', fn() => 26 );
add_filter( 'excerpt_more', fn() => '…' );
