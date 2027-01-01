<?php
/**
 * Small helpers used by every template: photos, links, options, label tape,
 * post cards.
 *
 * @package reginas-reel
 */

defined( 'ABSPATH' ) || exit;

/** Continent categories, in the order they are shown. */
function rr_continents() {
	return [
		'africa'          => 'Africa',
		'asia'            => 'Asia',
		'europe'          => 'Europe',
		'central-america' => 'Central America',
		'north-america'   => 'North America',
		'south-america'   => 'South America',
	];
}

/** One saved setting from The Reel > Settings, or its default. */
function rr_opt( $key ) {
	static $defaults = null;
	if ( null === $defaults ) {
		$defaults = require __DIR__ . '/defaults.php';
	}
	$saved = get_option( 'rr_options', [] );
	// The first affiliate line said "may earn", which is too vague for the UK rules.
	if ( 'disclosure' === $key && 0 === strpos( (string) ( $saved[ $key ] ?? '' ), 'This post has affiliate links. If you book' ) ) {
		unset( $saved[ $key ] );
	}
	// The planning fee became a design fee on 31 December 2026. Saved answers still hold the old name and price.
	if ( 'plan_qa' === $key && is_string( $saved[ $key ] ?? null ) ) {
		$saved[ $key ] = str_replace( [ 'a planning fee', '$350 (about £275)', '$500 (about £370)' ], [ 'a design fee', '£350 ($500)', '£350 ($500)' ], $saved[ $key ] );
	}
	// The hotel button moved from the intake form to the client dashboard on 1 January 2027. Saved settings still hold the form.
	if ( 'plan_hotel_url' === $key && false !== strpos( (string) ( $saved[ $key ] ?? '' ), '/intake/the-jaiye-concierge/14NiUywgQ7' ) ) {
		unset( $saved[ $key ] );
	}
	if ( is_array( $saved ) && array_key_exists( $key, $saved ) ) {
		return $saved[ $key ];
	}
	return $defaults[ $key ] ?? '';
}

/** A setting with one item per line, its parts split by " | ". */
function rr_rows( $key, $parts = 2 ) {
	$rows = [];
	foreach ( preg_split( '/\R/', (string) rr_opt( $key ) ) as $line ) {
		if ( '' === trim( $line ) ) {
			continue;
		}
		$rows[] = array_pad( array_map( 'trim', explode( '|', $line, $parts ) ), $parts, '' );
	}
	return $rows;
}

/**
 * Photos that are in Steph's media library at full size. The theme's own
 * copies are small, so these win. Path, then where to crop: how far down it
 * starts and how tall it is, as parts of the height.
 */
function rr_library_photos() {
	return [
		'desert'   => [ '2024/07/PXL_20240216_172116930' ],
		'portrait' => [ '2024/07/PXL_20240213_120131183', .14, .573 ],
		'madrasa'  => [ '2024/12/Photo-Feb-7-2024-2' ],
		'tea'      => [ '2024/12/Photo-Feb-7-2024' ],
	];
}

/**
 * A sharp but light copy of a big photo, made once and kept in
 * uploads/reginas-reel. Returns its address, or '' if it can't be made.
 */
function rr_sized( $file, $name, $width, $crop = [] ) {
	$up   = wp_upload_dir( null, false );
	$webp = wp_image_editor_supports( [ 'mime_type' => 'image/webp' ] );
	$out  = 'reginas-reel/' . sanitize_file_name( $name . '-' . $width ) . ( $webp ? '.webp' : '.jpg' );
	$path = $up['basedir'] . '/' . $out;
	if ( file_exists( $path ) ) {
		return $up['baseurl'] . '/' . $out;
	}
	$failed = 'rr_no_' . md5( $out );
	if ( ! is_readable( $file ) || get_transient( $failed ) ) {
		return '';
	}
	set_transient( $failed, 1, HOUR_IN_SECONDS ); // Cleared below if it works.
	wp_mkdir_p( dirname( $path ) );
	$img = wp_get_image_editor( $file );
	if ( is_wp_error( $img ) ) {
		return '';
	}
	$img->maybe_exif_rotate();
	$size = $img->get_size();
	if ( $crop ) {
		$img->crop( 0, (int) round( $crop[0] * $size['height'] ), $size['width'], (int) round( $crop[1] * $size['height'] ) );
	}
	if ( $size['width'] > $width ) {
		$img->resize( $width, null );
	}
	$img->set_quality( 82 );
	$tmp   = $up['basedir'] . '/reginas-reel/' . wp_generate_password( 8, false ) . ( $webp ? '.webp' : '.jpg' );
	$saved = $img->save( $tmp, $webp ? 'image/webp' : 'image/jpeg' );
	if ( is_wp_error( $saved ) || ! rename( $saved['path'], $path ) ) { // phpcs:ignore WordPress.WP.AlternativeFunctions
		return '';
	}
	delete_transient( $failed );
	return $up['baseurl'] . '/' . $out;
}

/** A photo's two sizes, small then large, or [] if only the theme's copy exists. */
function rr_img_sizes( $key ) {
	static $done = [];
	if ( isset( $done[ $key ] ) ) {
		return $done[ $key ];
	}
	$picked = (array) rr_opt( 'photos' );
	$file   = '';
	$crop   = [];
	$name   = $key;
	if ( ! empty( $picked[ $key ] ) ) {
		$id   = (int) $picked[ $key ];
		$file = (string) ( wp_get_original_image_path( $id ) ?: get_attached_file( $id ) );
		$name = $key . '-' . $id;
	} elseif ( isset( rr_library_photos()[ $key ] ) ) {
		$p    = rr_library_photos()[ $key ];
		$crop = array_slice( $p, 1 );
		$base = wp_upload_dir( null, false )['basedir'] . '/' . $p[0];
		foreach ( [ '.jpg', '-scaled.jpg' ] as $end ) {
			if ( ! $file && file_exists( $base . $end ) ) {
				$file = $base . $end;
			}
		}
	}
	$urls = [];
	if ( $file ) {
		foreach ( [ 800, 1600 ] as $w ) {
			$url = rr_sized( $file, $name, $w, $crop );
			if ( $url ) {
				$urls[ $w ] = $url;
			}
		}
	}
	$done[ $key ] = 2 === count( $urls ) ? $urls : [];
	return $done[ $key ];
}

/**
 * A theme photo's address. A photo picked in The Reel > Settings wins, then
 * the full-size one in the media library, then the copy in the theme.
 */
function rr_img( $key ) {
	$sizes = rr_img_sizes( $key );
	if ( $sizes ) {
		return $sizes[1600];
	}
	$picked = rr_opt( 'photos' );
	if ( is_array( $picked ) && ! empty( $picked[ $key ] ) ) {
		$url = wp_get_attachment_image_url( (int) $picked[ $key ], 'full' );
		if ( $url ) {
			return $url;
		}
	}
	$ext = in_array( $key, [ 'hey', 'reachout' ], true ) ? 'png' : 'jpg';
	return get_template_directory_uri() . '/assets/img/' . $key . '.' . $ext;
}

/** The src of an <img>, with a small and a large file for the browser to choose from. */
function rr_src( $key, $sizes = '(min-width: 900px) 55vw, 100vw' ) {
	echo 'src="' . esc_url( rr_img( $key ) ) . '"';
	$urls = rr_img_sizes( $key );
	if ( $urls ) {
		echo ' srcset="' . esc_url( $urls[800] ) . ' 800w, ' . esc_url( $urls[1600] ) . ' 1600w" sizes="' . esc_attr( $sizes ) . '"';
	}
}

/** A page's address by what it is for. */
function rr_url( $what ) {
	$slugs = [
		'about'        => 'about-regina',
		'contact'      => 'contact-2',
		'destinations' => 'destinations',
		'map'          => 'where-ive-been',
		'packing'      => 'packing-list-for-women',
		'categories'   => 'categories',
		'blog'         => 'blog',
		'links'        => 'quick-links',
	];
	return home_url( '/' . ( $slugs[ $what ] ?? $what ) . '/' );
}

/** A category's address, or where it would be if it hasn't been made yet. */
function rr_cat_url( $slug ) {
	$term = get_term_by( 'slug', $slug, 'category' );
	return $term ? get_term_link( $term ) : home_url( '/' . $slug . '/' );
}

/** Links and simple formatting are allowed in settings text. */
function rr_text( $html ) {
	return wp_kses( $html, [
		'a'      => [ 'href' => [], 'target' => [], 'rel' => [] ],
		'em'     => [],
		'strong' => [],
		'br'     => [],
	] );
}

/** Label-maker tape. Screen readers get the plain words. */
function rr_get_tape( $text, $size = '30px', $tag = 'span', $rotate = 0, $css = '', $colour = '' ) {
	$nudge = [ 0, -.03, .02, -.015, .035, 0, -.035, .015, .03, -.02, 0, .025 ];
	$n     = 0;
	$words = [];
	foreach ( preg_split( '/\s+/u', trim( wp_strip_all_tags( $text ) ) ) as $word ) {
		$out = '';
		foreach ( preg_split( '//u', mb_strtoupper( $word ), -1, PREG_SPLIT_NO_EMPTY ) as $ch ) {
			$out .= '<i style="top:' . $nudge[ ( $n * 5 ) % 12 ] . 'em">' . esc_html( $ch ) . '</i>';
			$n++;
		}
		$words[] = '<b>' . $out . '</b>';
	}
	$tag = tag_escape( $tag );
	return sprintf(
		'<%1$s class="rr-tape" style="font-size:%2$s;%3$s"><span class="sr-only">%4$s</span><span aria-hidden="true" class="rr-tape__in" style="transform:rotate(%5$sdeg)"><span class="tape%6$s">%7$s</span></span></%1$s>',
		$tag,
		esc_attr( $size ),
		esc_attr( $css ),
		esc_html( wp_strip_all_tags( $text ) ),
		(float) $rotate,
		'o' === $colour ? ' o' : '',
		implode( ' ', $words )
	);
}

function rr_tape( ...$args ) {
	echo rr_get_tape( ...$args ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above.
}

/** The film-strip edge. */
function rr_strip() {
	echo '<div aria-hidden="true" class="strip"></div>';
}

/** The continent a category sits under, or null. */
function rr_term_continent( $term ) {
	$chain = array_reverse( get_ancestors( $term->term_id, 'category' ) );
	$top   = $chain ? get_term( $chain[0], 'category' ) : $term;
	return ( $top && ! is_wp_error( $top ) && isset( rr_continents()[ $top->slug ] ) ) ? $top : null;
}

/** The country category of a post, else its first useful category. */
function rr_post_place( $post_id ) {
	$fallback = null;
	foreach ( (array) get_the_category( $post_id ) as $term ) {
		$depth = count( get_ancestors( $term->term_id, 'category' ) );
		if ( 1 === $depth && rr_term_continent( $term ) ) {
			return $term;
		}
		if ( 0 === $depth && ! rr_term_continent( $term ) && ( ! $fallback || 'travel' === $fallback->slug ) ) {
			$fallback = $term;
		}
	}
	return $fallback;
}

/** One post card. Call inside the loop. */
function rr_card( $ratio = '4 / 5', $heading = 'h3' ) {
	$place = rr_post_place( get_the_ID() );
	$meta  = ( $place ? $place->name . ', ' : '' ) . get_the_date( 'j F Y' );
	?>
	<article class="tile card">
		<a href="<?php the_permalink(); ?>">
			<span class="card__pic" style="aspect-ratio:<?php echo esc_attr( $ratio ); ?>">
				<?php
				if ( has_post_thumbnail() ) {
					the_post_thumbnail( 'large', [ 'loading' => 'lazy', 'sizes' => '(max-width: 700px) 100vw, 400px' ] );
				}
				?>
			</span>
			<span class="card__meta"><?php echo esc_html( html_entity_decode( $meta ) ); ?></span>
			<<?php echo tag_escape( $heading ); ?> class="card__title"><?php the_title(); ?></<?php echo tag_escape( $heading ); ?>>
		</a>
	</article>
	<?php
}

/** A grid of cards for a query. */
function rr_card_grid( $query, $ratio = '4 / 5', $heading = 'h3' ) {
	echo '<div class="cards">';
	while ( $query->have_posts() ) {
		$query->the_post();
		rr_card( $ratio, $heading );
	}
	echo '</div>';
	wp_reset_postdata();
}

/** The picture for a destination card: its own photo, or a theme card. */
function rr_destination_picture( $term ) {
	$id = (int) get_term_meta( $term->term_id, 'rr_photo', true );
	if ( $id && wp_get_attachment_image_url( $id, 'large' ) ) {
		return [ 'url' => wp_get_attachment_image_url( $id, 'large' ), 'written' => false ];
	}
	// Steph's own cards, with the name handwritten on the photo.
	if ( file_exists( get_template_directory() . '/assets/img/c_' . $term->slug . '.jpg' ) ) {
		return [ 'url' => rr_img( 'c_' . $term->slug ), 'written' => true ];
	}
	// No photo yet: her "Coming Soon" card, with the place named underneath.
	return [ 'url' => rr_img( 'c_soon' ), 'written' => true, 'soon' => true ];
}

/** A destination card with the country name across the photo. */
function rr_destination_card( $term, $basis = '28%', $label = true ) {
	$pic       = rr_destination_picture( $term );
	$continent = rr_term_continent( $term );
	$soon      = ! empty( $pic['soon'] );
	?>
	<a class="tile dest" href="<?php echo esc_url( get_term_link( $term ) ); ?>" style="flex-basis:<?php echo esc_attr( $basis ); ?>">
		<span class="dest__pic">
			<?php if ( $pic['url'] ) : ?>
				<img src="<?php echo esc_url( $pic['url'] ); ?>" alt="<?php echo $pic['written'] ? esc_attr( $term->name . ( $soon ? ', coming soon' : '' ) ) : ''; ?>" loading="lazy">
			<?php endif; ?>
			<?php if ( ! $pic['written'] ) : ?>
				<?php if ( $pic['url'] ) : ?><span class="dest__tint"></span><?php endif; ?>
				<span class="dest__name<?php echo mb_strlen( $term->name ) > 7 ? ' is-long' : ''; ?>"><?php echo esc_html( $term->name ); ?></span>
			<?php endif; ?>
		</span>
		<?php if ( $label && $continent ) : ?>
			<span class="dest__where"><?php echo esc_html( $soon ? $term->name : $continent->name ); ?></span>
		<?php endif; ?>
	</a>
	<?php
}
