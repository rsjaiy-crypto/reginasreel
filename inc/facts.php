<?php
/**
 * Quick facts & must-knows. Steph fills in a form under the post and the
 * theme draws the box. Empty boxes don't show.
 *
 * The basics for each country (assets/map/facts.json) are only a starting
 * point: they fill the form, and what she saves is what readers see.
 *
 * @package reginas-reel
 */

defined( 'ABSPATH' ) || exit;

/** Every fact: group, name, hint, and whether it's in the quick version. */
function rr_fact_fields() {
	return [
		'where'     => [ 'The basics', 'Where it is', 'Bali is an island in Indonesia, between Java and Lombok.', 1 ],
		'time'      => [ 'The basics', 'Time zone', 'GMT+8', 1 ],
		'best'      => [ 'The basics', 'Best time to go', 'April to October, the dry season.', 1 ],
		'climate'   => [ 'The basics', 'Climate', '', 0 ],
		'people'    => [ 'The basics', 'Population', '', 0 ],
		'language'  => [ 'The basics', 'Language', '', 1 ],
		'plugs'     => [ 'The basics', 'Plugs', 'Type C and F, 230V.', 1 ],
		'currency'  => [ 'Money', 'Currency', '', 1 ],
		'budget'    => [ 'Money', 'Daily budget', "Budget: £25 to £40\nMid-range: £40 to £120\nLuxury: £160 and up", 0 ],
		'cash'      => [ 'Money', 'Cash or card', '', 0 ],
		'tipping'   => [ 'Money', 'Tipping', '', 0 ],
		'visa'      => [ 'Before you go', 'Visas', 'Link the official site.', 1 ],
		'health'    => [ 'Before you go', 'Health', '', 0 ],
		'safety'    => [ 'Before you go', 'Safety', '', 1 ],
		'emergency' => [ 'Before you go', 'Emergency numbers', "Police: 110\nAmbulance: 118", 0 ],
		'holidays'  => [ 'Before you go', 'Public holidays', '', 0 ],
		'sim'       => [ 'Staying connected', 'SIM and eSIM', '', 0 ],
		'wifi'      => [ 'Staying connected', 'Wi-Fi', '', 0 ],
		'apps'      => [ 'Staying connected', 'Apps to download', '', 1 ],
		'phrases'   => [ 'While you’re there', 'Handy phrases', "Hello: Halo\nThank you: Terima kasih", 0 ],
		'manners'   => [ 'While you’re there', 'Culture and etiquette', '', 0 ],
	];
}

/** Line icons, drawn for this theme on a 24 by 24 grid. */
function rr_fact_icon( $key ) {
	$i = [
		'where'     => 'M12 21s7-6.6 7-11.5A7 7 0 0 0 5 9.500C5 14.4 12 21 12 21zM12 12a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5z',
		'time'      => 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM12 7v5l3.5 2',
		'best'      => 'M4 6h16v14H4zM4 10h16M8 3v4M16 3v4M9 15l2 2 4-4',
		'climate'   => 'M12 16a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM12 2v2.500M12 19.500V22M2 12h2.500M19.5 12H22M5 5l1.7 1.700M17.3 17.3 19 19M19 5l-1.7 1.700M6.7 17.3 5 19',
		'people'    => 'M9 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7zM2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6M16 4.500a3.5 3.5 0 0 1 0 6.200M18 14.500c2.2.8 3.5 2.8 3.5 5.5',
		'language'  => 'M4 5h16v11h-8l-4.5 4v-4H4zM8 9h8M8 12h5',
		'plugs'     => 'M9 3v5M15 3v5M6 8h12v3a6 6 0 0 1-12 0zM12 17v4',
		'currency'  => 'M3 6h18v12H3zM12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM6 9v.010M18 15v.01',
		'budget'    => 'M4 7h14a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4zM4 7V5.500L15 4v3M16 13.500h.01',
		'cash'      => 'M3 5h18v14H3zM3 9.500h18M7 15h4',
		'tipping'   => 'M12 20s-8-4.7-8-10.500A4.5 4.5 0 0 1 12 7a4.5 4.5 0 0 1 8 2.500C20 15.3 12 20 12 20z',
		'visa'      => 'M5 3h14v18H5zM12 14a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7zM8.5 10.500h7M9 18h6',
		'health'    => 'M9 3h6v6h6v6h-6v6H9v-6H3V9h6z',
		'safety'    => 'M12 3l8 3v6c0 4.5-3.3 7.8-8 9-4.7-1.2-8-4.5-8-9V6zM9 12l2 2 4-4',
		'emergency' => 'M5 4h4l2 5-2.5 1.500a11 11 0 0 0 5 5L15 13l5 2v4a1.5 1.5 0 0 1-1.5 1.500C10.5 20.5 3.5 13.5 3.5 5.500A1.5 1.5 0 0 1 5 4z',
		'holidays'  => 'M4 6h16v14H4zM4 10h16M8 3v4M16 3v4M12 12.500l.9 1.7 1.9.3-1.4 1.3.3 1.9-1.7-.9-1.7.9.3-1.9-1.4-1.3 1.9-.300z',
		'sim'       => 'M6 3h8l4 4v14H6zM9 12h6v6H9zM12 12v6M9 15h6',
		'wifi'      => 'M2.5 9.500a14 14 0 0 1 19 0M5.7 13a9.2 9.2 0 0 1 12.6 0M9 16.500a4.5 4.5 0 0 1 6 0M12 20h.01',
		'apps'      => 'M7 2.500h10v19H7zM11 18.500h2',
		'phrases'   => 'M3 4h12v8H9l-3 3v-3H3zM18 9h3v8h-2v3l-3-3h-5v-2',
		'manners'   => 'M12 3 4 8h16zM5 8v10M9.7 8v10M14.3 8v10M19 8v10M3 21h18M4 18h16',
	];
	return '<svg class="fact__icon" viewBox="0 0 24 24" aria-hidden="true"><path d="' . ( $i[ $key ] ?? $i['where'] ) . '"/></svg>';
}

function rr_country_basics() {
	static $all = null;
	if ( null === $all ) {
		$all = json_decode( (string) file_get_contents( get_template_directory() . '/assets/map/facts.json' ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	return (array) $all;
}

/** What's saved for a post, with only the facts that are filled in. */
function rr_facts( $post_id ) {
	$f = get_post_meta( $post_id, 'rr_facts', true );
	return is_array( $f ) ? $f : [];
}

/** The map country for a post: the one picked in the form, else its category. */
function rr_facts_country( $post_id ) {
	$id = rr_facts( $post_id )['country'] ?? '';
	if ( ! $id ) {
		$place = rr_post_place( $post_id );
		$id    = $place && rr_term_continent( $place ) ? $place->slug : '';
	}
	return rr_country_name( $id ) ? $id : '';
}

/** A world map with one country in orange and a pin on it. */
function rr_locator( $id ) {
	$world = rr_world();
	foreach ( $world['c'] as $c ) {
		if ( $c['id'] === $id ) {
			return sprintf(
				'<div class="locator"><img src="%s" alt="" loading="lazy" width="%d" height="%d"><svg viewBox="0 0 %d %d" role="img" aria-label="%s on a map of the world"><path d="%s"/></svg><span class="locator__pin" style="left:%s%%;top:%s%%"></span></div>',
				esc_url( get_template_directory_uri() . '/assets/map/world.svg' ),
				$world['w'], $world['h'], $world['w'], $world['h'],
				esc_attr( $c['n'] ),
				esc_attr( $c['d'] ),
				round( 100 * $c['x'] / $world['w'], 2 ),
				round( 100 * $c['y'] / $world['h'], 2 )
			);
		}
	}
	return '';
}

/** Her words: links work, new lines stay, and "Police: 110" gets a bold start. */
function rr_fact_text( $text ) {
	$out = [];
	foreach ( preg_split( '/\R/', trim( $text ) ) as $line ) {
		$line = preg_replace( '~^([^:<>]{2,28}): (?=\S)~u', '<strong>$1:</strong> ', rr_add_dollars( trim( $line ) ) );
		if ( '' !== $line ) {
			// A pasted link shows as the site's name, not the whole address.
			$out[] = preg_replace( '~>https?://(?:www\.)?([^/<]+)[^<]*</a>~', '>$1</a>', make_clickable( rr_text( $line ) ) );
		}
	}
	return implode( '<br>', $out );
}

/** £25 to £40 becomes £25 to £40 ($30 to $50), unless she typed the dollars. */
function rr_add_dollars( $line ) {
	$rate = (float) rr_opt( 'dollar_rate' );
	if ( $rate <= 0 || false !== strpos( $line, '$' ) ) {
		return $line;
	}
	$usd = function ( $n ) use ( $rate ) {
		$n = (float) str_replace( ',', '', $n ) * $rate;
		if ( $n < 10 ) {
			return '$' . number_format( round( $n, 1 ), 2 );
		}
		$step = $n < 20 ? 1 : ( $n < 200 ? 5 : ( $n < 2000 ? 10 : 100 ) );
		return '$' . number_format( round( $n / $step ) * $step );
	};
	$num = '((?:\d{1,3}(?:,\d{3})+|\d+)(?:\.\d+)?)(?![\d,.]*\d)(?!\s?(?:k|m|bn|million|billion)\b)';
	return preg_replace_callback(
		'~£\s?' . $num . '(\+)?(?:(\s*(?:to|-|–|—)\s*)£?\s?' . $num . '(\+)?)?~iu',
		fn( $m ) => $m[0] . ' (' . $usd( $m[1] ) . ( $m[2] ?? '' ) . ( isset( $m[4] ) ? str_replace( ' ', "\u{a0}", $m[3] ) . $usd( $m[4] ) . ( $m[5] ?? '' ) : '' ) . ')',
		$line
	) ?? $line;
}

/** Pictures of the plugs named in the box: "Type C and F" draws both. */
function rr_plugs( $text ) {
	$c    = fn( $x, $y, $r = 2.6 ) => "<circle class=\"prong\" cx=\"$x\" cy=\"$y\" r=\"$r\"/>";
	$b    = fn( $x, $y, $w, $h, $turn = 0 ) => '<rect class="prong" x="' . ( $x - $w / 2 ) . '" y="' . ( $y - $h / 2 ) . "\" width=\"$w\" height=\"$h\" rx=\".6\"" . ( $turn ? " transform=\"rotate($turn $x $y)\"" : '' ) . '/>';
	$box  = '<rect x="7" y="7" width="34" height="34" rx="8"/>';
	$disc = '<circle cx="24" cy="24" r="18"/>';
	$hex  = '<path d="M13 13h22l8 11-8 11H13L5 24z"/>';
	$all  = [
		'A' => '<rect x="8" y="12" width="32" height="24" rx="6"/>' . $b( 18, 24, 2.6, 11 ) . $b( 30, 24, 2.6, 11 ),
		'B' => $box . $b( 17.5, 19, 2.6, 10 ) . $b( 30.5, 19, 2.6, 10 ) . $c( 24, 32.5, 3 ),
		'C' => '<path d="M12 15h24l7 9-7 9H12l-7-9z"/>' . $c( 16, 24 ) . $c( 32, 24 ),
		'D' => $disc . $c( 24, 14, 3.6 ) . $c( 15.5, 29 ) . $c( 32.5, 29 ),
		'E' => $disc . $c( 16, 26 ) . $c( 32, 26 ) . '<circle class="hole" cx="24" cy="14" r="2.8"/>',
		'F' => $disc . $c( 16, 24 ) . $c( 32, 24 ) . $b( 24, 7.5, 7, 3 ) . $b( 24, 40.5, 7, 3 ),
		'G' => '<path d="M11 9h26l4 28a4 4 0 0 1-4 4H11a4 4 0 0 1-4-4z"/>' . $b( 24, 17, 3.6, 9 ) . $b( 15.5, 32, 7, 3.6 ) . $b( 32.5, 32, 7, 3.6 ),
		'H' => $disc . $c( 15.5, 19 ) . $c( 32.5, 19 ) . $c( 24, 33 ),
		'I' => $box . $b( 17, 19, 2.6, 10, 30 ) . $b( 31, 19, 2.6, 10, -30 ) . $b( 24, 33, 2.6, 10 ),
		'J' => $hex . $c( 15, 22 ) . $c( 33, 22 ) . $c( 24, 27 ),
		'K' => $disc . $c( 16, 21 ) . $c( 32, 21 ) . '<path class="prong" d="M19.5 31h9a4.5 4.5 0 0 1-9 0z"/>',
		'L' => '<rect x="4" y="16" width="40" height="16" rx="8"/>' . $c( 13, 24 ) . $c( 24, 24 ) . $c( 35, 24 ),
		'M' => $disc . $c( 24, 14, 4.4 ) . $c( 15, 29, 3.6 ) . $c( 33, 29, 3.6 ),
		'N' => $hex . $c( 15, 21 ) . $c( 33, 21 ) . $c( 24, 29 ),
		'O' => $disc . $c( 16, 20 ) . $c( 32, 20 ) . $c( 24, 34 ),
	];
	preg_match_all( '~\b[Tt](?:ype|YPE)s?\s+([A-O](?:(?:\s*[,/&]\s*|\s+)(?:(?:and|or)\s+)?[A-O]\b)*)(?![A-Za-z])~', $text, $m );
	preg_match_all( '~\b[A-O]\b~', implode( ' ', $m[1] ), $m );
	$html = '';
	foreach ( array_unique( $m[0] ) as $t ) {
		$html .= '<span><svg viewBox="0 0 48 48" aria-hidden="true">' . $all[ $t ] . '</svg>Type ' . $t . '</span>';
	}
	return $html ? '<div class="plugs">' . $html . '</div>' : '';
}

/** The box itself, or nothing if the form is empty. */
function rr_facts_box( $post_id ) {
	$f     = rr_facts( $post_id );
	$quick = 'full' !== ( $f['size'] ?? 'quick' );
	$rows  = [];
	foreach ( rr_fact_fields() as $key => $d ) {
		if ( ! empty( $f[ $key ] ) && ( ! $quick || $d[3] ) ) {
			$rows[ $quick ? '' : $d[0] ][ $key ] = $d[1];
		}
	}
	$tips = array_filter( array_map( 'trim', preg_split( '/\R/', (string) ( $f['tips'] ?? '' ) ) ) );
	if ( ! $rows && ! $tips ) {
		return '';
	}
	$html = '<section class="facts' . ( $quick ? '' : ' facts--full' ) . '" aria-labelledby="quick-facts"><div class="facts__top"><div>'
		. '<h2 id="quick-facts">' . rr_get_tape( $quick ? 'Quick facts' : 'Ultimate quick facts', 'clamp(20px, 2.1vw, 27px)', 'span', -1.6 ) . '</h2>'
		. ( ! empty( $f['place'] ) ? '<p class="facts__place">' . esc_html( $f['place'] ) . '</p>' : '' )
		. '</div>' . rr_locator( rr_facts_country( $post_id ) ) . '</div>';
	foreach ( $rows as $group => $facts ) {
		$html .= ( $group ? '<h3>' . esc_html( $group ) . '</h3>' : '' ) . '<dl>';
		foreach ( $facts as $key => $name ) {
			$html .= '<div class="fact' . ( mb_strlen( $f[ $key ] ) > 170 ? ' fact--wide' : '' ) . '">' . rr_fact_icon( $key ) . '<dt>' . esc_html( $name ) . '</dt><dd>' . rr_fact_text( $f[ $key ] ) . ( 'plugs' === $key ? rr_plugs( $f[ $key ] ) : '' ) . '</dd></div>';
		}
		$html .= '</dl>';
	}
	if ( $tips ) {
		$html .= '<div class="facts__tips">' . '<h3 class="facts__label">' . rr_get_tape( 'Must-knows', '17px', 'span', 1.2, '', 'o' ) . '</h3>' . '<ul>';
		foreach ( $tips as $tip ) {
			$html .= '<li>' . rr_fact_text( $tip ) . '</li>';
		}
		$html .= '</ul></div>';
	}
	if ( preg_match( '~£[^<]*\(\$~u', $html ) ) {
		$html .= '<p class="facts__date">Dollars are a rough guide, at about $' . esc_html( number_format( (float) rr_opt( 'dollar_rate' ), 2 ) ) . ' to the pound.</p>';
	}
	return $html . ( ! empty( $f['checked'] ) ? '<p class="facts__date">Checked ' . esc_html( $f['checked'] ) . '. Rules and prices change, so look again before you go.</p>' : '' ) . '</section>';
}

/** Where a div that starts at $from ends. */
function rr_div_end( $html, $from ) {
	$depth = 0;
	$at    = $from;
	while ( preg_match( '~<(/?)div\b[^>]*>~i', $html, $m, PREG_OFFSET_CAPTURE, $at ) ) {
		$depth += '' === $m[1][0] ? 1 : -1;
		$at     = $m[0][1] + strlen( $m[0][0] );
		if ( 0 === $depth ) {
			return $at;
		}
	}
	return false;
}

/**
 * Put the box in: where [quick_facts] is, in place of the old hand-built
 * one, or before the first heading. The old one gets a map if it stays.
 */
function rr_place_facts( $html, $post_id, $box ) {
	$old = preg_match( '~<div class="wp-block-uagb-container\b[^>]*>(?=(?:(?!<h2).){0,900}<h2[^>]*>(?:(?!</h2).)*Quick Facts)~su', $html, $m, PREG_OFFSET_CAPTURE ) ? $m[0] : null;
	if ( $old ) {
		$end = $box ? rr_div_end( $html, $old[1] ) : false;
		if ( $end ) {
			$html = substr( $html, 0, $old[1] ) . ( strpos( $html, '[quick_facts]' ) ? '' : '[quick_facts]' ) . substr( $html, $end );
		} else {
			$html = substr_replace( $html, '<div class="old-facts">' . rr_locator( rr_facts_country( $post_id ) ), $old[1], strlen( $old[0] ) );
		}
	}
	if ( false !== strpos( $html, '[quick_facts]' ) ) {
		return preg_replace( '~(?:<p[^>]*>\s*)?\[quick_facts\](?:\s*</p>)?~', addcslashes( $box, '\\$' ), $html, 1 ) ?? $html;
	}
	if ( ! $box ) {
		return $html;
	}
	$at = preg_match( '~<h2\b|<div class="day\b~', $html, $m, PREG_OFFSET_CAPTURE ) ? $m[0][1] : 0;
	return substr( $html, 0, $at ) . $box . substr( $html, $at );
}

/* The form under the post. */
add_action( 'add_meta_boxes_post', function () {
	add_meta_box( 'rr-facts', 'Quick facts & must-knows', 'rr_facts_form', 'post', 'normal', 'high' );
} );

function rr_facts_form( $post ) {
	wp_nonce_field( 'rr_facts', 'rr_facts_nonce' );
	$f    = rr_facts( $post->ID );
	$size = $f['size'] ?? 'quick';
	$copy = [];
	foreach ( get_posts( [ 'posts_per_page' => 50, 'post_status' => [ 'publish', 'draft', 'future', 'private' ], 'meta_key' => 'rr_facts', 'exclude' => [ $post->ID ] ] ) as $p ) { // phpcs:ignore WordPress.DB.SlowDBQuery
		if ( current_user_can( 'edit_post', $p->ID ) ) {
			$copy[] = [ $p->post_title, rr_facts( $p->ID ) ];
		}
	}
	$basics = [];
	foreach ( rr_country_basics() as $id => $b ) {
		$basics[ $id ] = [ 'where' => $b[0], 'time' => $b[1], 'currency' => $b[2], 'language' => $b[3] ];
	}
	?>
	<style>#rr-facts label{font-weight:600}#rr-facts .rr-two{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:14px 20px}#rr-facts textarea,#rr-facts .rr-full{width:100%;box-sizing:border-box}#rr-facts h4{margin:22px 0 8px;font-size:14px}#rr-facts[data-size=quick] .is-full{display:none}#rr-facts .rr-bar{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin:0 0 14px}</style>
	<p>Fill in what you need. Empty boxes don’t show, and an empty form shows nothing. Start a line with “Police:” and that word goes bold. Paste a link and it becomes clickable. Type prices in pounds and rough dollars appear beside them. Type “Type C and F” under Plugs and the pictures appear.</p>
	<p class="rr-bar">
		<label><input type="radio" name="rr_f[size]" value="quick" <?php checked( 'full' !== $size ); ?>> Quick, for itineraries and small posts</label>
		<label><input type="radio" name="rr_f[size]" value="full" <?php checked( 'full', $size ); ?>> Ultimate, for big guides</label>
	</p>
	<p class="rr-bar">
		<label for="rr-f-country">Country</label>
		<select id="rr-f-country" name="rr_f[country]"><option value="">Choose…</option>
			<?php foreach ( rr_world()['c'] as $c ) : ?><option value="<?php echo esc_attr( $c['id'] ); ?>" <?php selected( $f['country'] ?? '', $c['id'] ); ?>><?php echo esc_html( $c['n'] ); ?></option><?php endforeach; ?>
		</select>
		<button type="button" class="button button-primary" id="rr-f-fill">Fill in the basics for me</button>
		<?php if ( $copy ) : ?>
			<select id="rr-f-copy" aria-label="Copy the facts from another post"><option value="">Or copy from another post…</option><?php foreach ( $copy as $i => $c ) : ?><option value="<?php echo (int) $i; ?>"><?php echo esc_html( $c[0] ); ?></option><?php endforeach; ?></select>
		<?php endif; ?>
		<span id="rr-f-said" role="status"></span>
	</p>
	<div class="rr-two">
		<p style="margin:0"><label for="rr-f-place">Place name</label><input class="rr-full" type="text" id="rr-f-place" name="rr_f[place]" value="<?php echo esc_attr( $f['place'] ?? '' ); ?>" placeholder="Bali, Indonesia"></p>
		<p style="margin:0"><label for="rr-f-checked">When you checked these</label><input class="rr-full" type="text" id="rr-f-checked" name="rr_f[checked]" value="<?php echo esc_attr( $f['checked'] ?? '' ); ?>" placeholder="<?php echo esc_attr( wp_date( 'F Y' ) ); ?>"></p>
	</div>
	<?php
	$group = '';
	foreach ( rr_fact_fields() as $key => $d ) {
		if ( $d[0] !== $group ) {
			echo ( $group ? '</div>' : '' ) . '<h4' . ( in_array( $d[0], [ 'While you’re there' ], true ) ? ' class="is-full"' : '' ) . '>' . esc_html( $d[0] ) . '</h4><div class="rr-two">';
			$group = $d[0];
		}
		printf(
			'<p style="margin:0"%s><label for="rr-f-%2$s">%3$s</label><textarea id="rr-f-%2$s" name="rr_f[%2$s]" rows="3" placeholder="%4$s">%5$s</textarea></p>',
			$d[3] ? '' : ' class="is-full"',
			esc_attr( $key ),
			esc_html( $d[1] ),
			esc_attr( $d[2] ),
			esc_textarea( $f[ $key ] ?? '' )
		);
	}
	?>
	</div>
	<h4><label for="rr-f-tips">Must-knows, one on each line</label></h4>
	<textarea id="rr-f-tips" name="rr_f[tips]" rows="5" placeholder="Bring a surge protector. Trust me, I learned the hard way!"><?php echo esc_textarea( $f['tips'] ?? '' ); ?></textarea>
	<p class="description">The box goes in after your opening words. To put it somewhere else, type <code>[quick_facts]</code> on its own line in the post.</p>
	<script>
	(function () {
		var box = document.getElementById('rr-facts'), basics = <?php echo wp_json_encode( $basics, JSON_HEX_TAG | JSON_HEX_AMP ); ?>, copy = <?php echo wp_json_encode( $copy, JSON_HEX_TAG | JSON_HEX_AMP ); ?>;
		var say = document.getElementById('rr-f-said'), country = document.getElementById('rr-f-country'), from = document.getElementById('rr-f-copy');
		function size() { box.setAttribute('data-size', box.querySelector('[name="rr_f[size]"]:checked').value); }
		function put(facts) {
			var n = 0;
			Object.keys(facts).forEach(function (k) {
				var el = document.getElementById('rr-f-' + k);
				if (el && !el.value.trim() && facts[k]) { el.value = facts[k]; n++; }
			});
			return n;
		}
		box.addEventListener('change', function (e) { if (e.target.name === 'rr_f[size]') { size(); } });
		document.getElementById('rr-f-fill').addEventListener('click', function () {
			var b = basics[country.value];
			say.textContent = !country.value ? 'Pick a country first.' : !b ? 'I don’t have the basics for that one.' : put(b) ? 'Done. Check they’re right for your city, especially the time zone.' : 'Those boxes already have something in, so I left them alone.';
		});
		if (from) { from.addEventListener('change', function () {
			if (from.value !== '') { say.textContent = put(copy[from.value][1]) ? 'Copied into the empty boxes.' : 'Nothing copied, as those boxes are already full.'; }
		}); }
		size();
	})();
	</script>
	<?php
}

add_action( 'save_post_post', function ( $id ) {
	if ( ! isset( $_POST['rr_facts_nonce'], $_POST['rr_f'] ) || ! wp_verify_nonce( sanitize_key( $_POST['rr_facts_nonce'] ), 'rr_facts' ) || ! current_user_can( 'edit_post', $id ) || wp_is_post_autosave( $id ) || wp_is_post_revision( $id ) ) {
		return;
	}
	$in  = wp_unslash( (array) $_POST['rr_f'] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput -- cleaned below.
	$out = [];
	foreach ( [ 'place', 'checked' ] as $key ) {
		$out[ $key ] = sanitize_text_field( $in[ $key ] ?? '' );
	}
	foreach ( array_merge( array_keys( rr_fact_fields() ), [ 'tips' ] ) as $key ) {
		$out[ $key ] = trim( rr_text( str_replace( "\r\n", "\n", (string) ( $in[ $key ] ?? '' ) ) ) );
	}
	$out            = array_filter( $out, 'strlen' );
	$out['country'] = sanitize_title( $in['country'] ?? '' );
	if ( ! array_filter( $out ) ) {
		delete_post_meta( $id, 'rr_facts' );
		return;
	}
	$out['size'] = 'full' === ( $in['size'] ?? '' ) ? 'full' : 'quick';
	update_post_meta( $id, 'rr_facts', wp_slash( $out ) );
} );
