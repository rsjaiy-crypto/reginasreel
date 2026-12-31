<?php
/**
 * Pieces shared by more than one page.
 *
 * @package reginas-reel
 */

defined( 'ABSPATH' ) || exit;

/** The five category circles. */
function rr_category_circles() {
	$cats = [
		'travel'     => [ 'Travel', 'travel' ],
		'lifestyle'  => [ 'Lifestyle', 'lifestyle' ],
		'food-drink' => [ 'Food & Drink', 'food' ],
		'musings'    => [ 'Musings', 'musings' ],
		'music'      => [ 'Music', 'music' ],
	];
	foreach ( $cats as $slug => $c ) {
		printf(
			'<a class="tile circle" href="%s"><span class="circle__pic"><img loading="lazy" src="%s" alt=""><span class="circle__dim"></span><span class="circle__name">%s</span></span></a>',
			esc_url( rr_cat_url( $slug ) ),
			esc_url( rr_img( $c[1] ) ),
			esc_html( $c[0] )
		);
	}
}

/** Instagram: a feed plugin's shortcode if one is set up, else four photos. */
function rr_instagram() {
	$code = trim( (string) rr_opt( 'instagram_shortcode' ) );
	if ( $code && preg_match( '/^\[([\w-]+)/', $code, $m ) && shortcode_exists( $m[1] ) ) {
		$feed = do_shortcode( $code );
		// Smash Balloon prints an empty box when Instagram sends nothing. Show the photos then.
		if ( trim( $feed ) && ( false === strpos( $feed, 'sb_instagram' ) || false !== strpos( $feed, 'sbi_item' ) ) ) {
			echo $feed; // phpcs:ignore WordPress.Security.EscapeOutput
			return;
		}
	}
	echo '<div class="gram">';
	foreach ( [ 'kit' => '45% 50%', 'group' => '60% 50%', 'seville' => '55% 50%', 'work' => '10% 50%' ] as $key => $pos ) {
		printf( '<img loading="lazy" src="%s" alt="" style="object-position:%s">', esc_url( rr_img( $key ) ), esc_attr( $pos ) );
	}
	echo '</div>';
}

/** A Spotify player from a share link. Empty if the link isn't Spotify. */
function rr_get_spotify( $url, $title, $height = 352 ) {
	if ( ! preg_match( '~open\.spotify\.com/(?:intl-\w+/)?(?:embed/)?(playlist|album|track|show|episode)/(\w+)~', (string) $url, $m ) ) {
		return '';
	}
	return sprintf(
		'<iframe class="player" title="%s" src="https://open.spotify.com/embed/%s/%s" width="100%%" height="%d" loading="lazy" allow="encrypted-media; clipboard-write; fullscreen; picture-in-picture"></iframe>',
		esc_attr( $title ),
		esc_attr( $m[1] ),
		esc_attr( $m[2] ),
		(int) $height
	);
}

/** The playlist on the About page. */
function rr_spotify() {
	echo rr_get_spotify( rr_opt( 'spotify' ), 'What Steph is listening to on Spotify' ); // phpcs:ignore WordPress.Security.EscapeOutput
}

/** Film holes that roll with the strip (link in bio). */
function rr_holes() {
	echo '<div class="holes"></div>';
}

/** Four latest posts for the rolling strip. The copy that loops is hidden from screen readers. */
function rr_links_posts( $posts, $copy = false ) {
	foreach ( $posts as $post ) {
		printf(
			'<a class="roll-post" href="%s"%s>%s<span>%s</span></a>',
			esc_url( get_permalink( $post ) ),
			$copy ? ' aria-hidden="true" tabindex="-1"' : '',
			get_the_post_thumbnail( $post, 'medium_large', [ 'alt' => '', 'sizes' => '276px' ] ),
			esc_html( wp_trim_words( html_entity_decode( get_the_title( $post ), ENT_QUOTES ), 9 ) )
		);
	}
}

/** The search box. */
function rr_search( $id, $placeholder, $line = true ) {
	?>
	<form role="search" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="search<?php echo $line ? ' search--line' : ''; ?>">
		<label for="<?php echo esc_attr( $id ); ?>" class="sr-only">Search the blog</label>
		<input id="<?php echo esc_attr( $id ); ?>" name="s" type="search" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>">
		<button type="submit">Search</button>
	</form>
	<?php
}

/** A page of posts: heading, grid, older and newer. */
function rr_archive( $title, $intro = '', $empty = 'Nothing here just yet. It’s coming.' ) {
	global $wp_query;
	?>
	<section class="page-head">
		<?php rr_tape( $title, 'clamp(22px, 3.1vw, 44px)', 'h1', -1.2, 'text-align:center' ); ?>
		<?php if ( $intro ) : ?><div class="page-head__intro"><?php echo wp_kses_post( wpautop( $intro ) ); ?></div><?php endif; ?>
	</section>
	<section class="wrap wrap--posts">
		<?php if ( $wp_query->have_posts() ) : ?>
			<?php rr_card_grid( $wp_query, '4 / 5', 'h2' ); ?>
			<?php the_posts_pagination( [ 'mid_size' => 1, 'prev_text' => 'Newer', 'next_text' => 'Older' ] ); ?>
		<?php else : ?>
			<p class="empty"><?php echo esc_html( $empty ); ?></p>
			<p class="empty"><a class="btn" href="<?php echo esc_url( rr_url( 'blog' ) ); ?>">See all posts</a></p>
		<?php endif; ?>
	</section>
	<?php
}

/** "Where next?" destination cards. */
function rr_where_next( $not = 0 ) {
	$terms = [];
	foreach ( rr_destination_terms() as $term ) {
		if ( $term->term_id !== $not && empty( rr_destination_picture( $term )['soon'] ) ) {
			$terms[] = $term;
		}
	}
	if ( ! $terms ) {
		return;
	}
	?>
	<section class="next">
		<div class="wrap">
			<?php rr_tape( 'Where next?', 'clamp(23px, 2.5vw, 35px)', 'h2', 1, 'margin:0 0 30px' ); ?>
			<div class="next__cards">
				<?php foreach ( array_slice( $terms, 0, 4 ) as $term ) { rr_destination_card( $term, '0', false ); } ?>
			</div>
		</div>
	</section>
	<?php
}

/** The destinations chosen in settings that exist as categories. */
function rr_destination_terms() {
	$terms = [];
	foreach ( preg_split( '/[\s,]+/', (string) rr_opt( 'destinations' ), -1, PREG_SPLIT_NO_EMPTY ) as $slug ) {
		$term = get_term_by( 'slug', sanitize_title( $slug ), 'category' );
		if ( $term ) {
			$terms[] = $term;
		}
	}
	return $terms;
}

/**
 * The list that drops down from Destinations: every country with a post,
 * under its continent. New countries add themselves.
 */
function rr_destinations_drop() {
	$groups = [];
	foreach ( rr_continents() as $slug => $name ) {
		$top = get_term_by( 'slug', $slug, 'category' );
		$sub = $top ? get_terms( [ 'taxonomy' => 'category', 'parent' => $top->term_id, 'hide_empty' => true, 'orderby' => 'name' ] ) : [];
		if ( $sub && ! is_wp_error( $sub ) ) {
			$groups[] = [ $top, $sub ];
		}
	}
	if ( ! $groups ) {
		return;
	}
	?>
	<button type="button" class="drop-btn" aria-expanded="false" aria-controls="drop-destinations"><span class="sr-only">Show the destinations</span><svg viewBox="0 0 12 8" aria-hidden="true"><path d="M1 1.5l5 5 5-5"/></svg></button>
	<div class="drop" id="drop-destinations">
		<div class="drop__in">
			<?php foreach ( $groups as $g ) : ?>
				<div><a class="drop__top" href="<?php echo esc_url( get_term_link( $g[0] ) ); ?>"><?php echo esc_html( html_entity_decode( $g[0]->name ) ); ?></a>
				<?php foreach ( $g[1] as $t ) : ?><a href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( html_entity_decode( $t->name ) ); ?></a><?php endforeach; ?></div>
			<?php endforeach; ?>
		</div>
		<a class="drop__all" href="<?php echo esc_url( rr_url( 'destinations' ) ); ?>">See them all</a>
	</div>
	<?php
}
