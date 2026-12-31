<?php
/**
 * The map. Countries come from The Reel > Countries.
 *
 * Every country is on the page, so it reads fine without JavaScript; the
 * script shows one at a time.
 *
 * Template Name: Where I've been (Regina's Reel)
 *
 * @package reginas-reel
 */

get_header();
$rr_all   = rr_countries();
$rr_world = rr_world();
$rr_first = array_key_first( $rr_all ); // The one that's open to start with: lowest "Order".
$rr_chips = $rr_all;
uasort( $rr_chips, fn( $a, $b ) => strcasecmp( remove_accents( $a['name'] ), remove_accents( $b['name'] ) ) );
$rr_wish  = rr_wish_list( $rr_all );
$rr_tall  = (int) $rr_world['h'] + 66; // Room for the top of Antarctica.
$rr_tally = array_fill_keys( array_keys( $rr_world['k'] ), 0 );
foreach ( $rr_world['c'] as $rr_c ) {
	if ( isset( $rr_all[ $rr_c['id'] ] ) && isset( $rr_tally[ $rr_c['k'] ] ) ) {
		$rr_tally[ $rr_c['k'] ]++;
	}
}
arsort( $rr_tally );

/** One country on the map: its shape, plus a dot if it's too small to see. */
function rr_map_shape( $c, $class, $name, $extra = '', $dot = 0 ) {
	$at = 'class="' . esc_attr( $class ) . '" data-n="' . esc_attr( $name ) . '"' . $extra;
	if ( $c['d'] ) {
		echo '<path ' . $at . ' d="' . esc_attr( $c['d'] ) . '"/>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
	if ( $dot ) {
		echo '<circle ' . $at . ' cx="' . (float) $c['x'] . '" cy="' . (float) $c['y'] . '" r="' . (float) $dot . '"/>'; // phpcs:ignore WordPress.Security.EscapeOutput
	}
}
?>
<main id="main" class="map">
	<section class="on-dark" style="background:#0b0806;color:#fff">
		<?php rr_strip(); ?>
		<div class="wrap" style="padding-top:44px;padding-bottom:54px">
			<?php rr_tape( 'Where I’ve been', 'clamp(24px, 3.3vw, 46px)', 'h1', -1.5, 'margin:0 0 14px;text-align:center', 'o' ); ?>
			<p style="margin:0 auto 30px;max-width:34em;text-align:center;font-size:18px"><?php echo rr_text( strtr( rr_opt( 'map_line' ), [ '[countries]' => count( $rr_all ), '[continents]' => count( array_filter( $rr_tally ) ) ] ) ); // phpcs:ignore ?></p>
			<div class="globe">
			<svg class="world" viewBox="0 0 <?php echo (int) $rr_world['w'] . ' ' . (int) $rr_tall; ?>" role="img" aria-label="World map. Countries Steph has visited are orange and her wish list is striped.">
				<defs><pattern id="wish" width="5" height="5" patternUnits="userSpaceOnUse" patternTransform="rotate(45)"><rect width="5" height="5" fill="#3a2f27"/><rect width="2" height="5" fill="#fff8f3"/></pattern></defs>
				<?php
				// Everywhere else first, then the wish list, then the places she's been on top.
				foreach ( $rr_world['c'] as $rr_c ) {
					if ( ! isset( $rr_all[ $rr_c['id'] ] ) && ! isset( $rr_wish[ $rr_c['id'] ] ) ) {
						rr_map_shape( $rr_c, 'b', $rr_c['n'], '', $rr_c['d'] ? 0 : 1.6 );
					}
				}
				foreach ( $rr_world['c'] as $rr_c ) {
					if ( isset( $rr_wish[ $rr_c['id'] ] ) ) {
						rr_map_shape( $rr_c, 'w', $rr_wish[ $rr_c['id'] ], ' data-w="' . esc_attr( $rr_c['id'] ) . '"', ! empty( $rr_c['small'] ) || ! $rr_c['d'] || in_array( $rr_c['id'], [ 'fiji', 'cabo-verde' ], true ) ? 5 : 0 );
					}
				}
				foreach ( $rr_world['c'] as $rr_c ) {
					if ( isset( $rr_all[ $rr_c['id'] ] ) ) {
						rr_map_shape( $rr_c, 'c' . ( $rr_c['id'] === $rr_first ? ' is-on' : '' ), $rr_all[ $rr_c['id'] ]['name'], ' data-c="' . esc_attr( $rr_c['id'] ) . '"', ! empty( $rr_c['small'] ) ? 6 : 0 );
					}
				}
				?>
			</svg>
			<span class="tip" aria-hidden="true" hidden></span>
			<?php
			$rr_at = [];
			foreach ( $rr_world['c'] as $rr_c ) {
				if ( isset( $rr_all[ $rr_c['id'] ] ) ) {
					$rr_at[ $rr_c['id'] ] = 'left:' . round( 100 * $rr_c['x'] / $rr_world['w'], 2 ) . '%;top:' . round( 100 * $rr_c['y'] / $rr_tall, 2 ) . '%';
				}
			}
			?>
			<?php if ( $rr_first ) : ?>
				<svg class="pin" viewBox="0 0 30 42" aria-hidden="true" style="<?php echo esc_attr( $rr_at[ $rr_first ] ?? '' ); ?>"><path d="M15 1C7.3 1 1 7.2 1 14.9 1 25 15 41 15 41s14-16 14-26.1C29 7.2 22.7 1 15 1z" fill="#fff8f3" stroke="#0b0806" stroke-width="2"/><circle cx="15" cy="15" r="5.5" fill="#d95a00"/></svg>
			<?php endif; ?>
			</div>
			<nav class="names" aria-label="Countries">
				<?php foreach ( $rr_chips as $rr_c ) : ?>
					<a href="#<?php echo esc_attr( $rr_c['id'] ); ?>" data-c="<?php echo esc_attr( $rr_c['id'] ); ?>" data-at="<?php echo esc_attr( $rr_at[ $rr_c['id'] ] ?? '' ); ?>"<?php echo $rr_c['id'] === $rr_first ? ' class="is-on" aria-current="true"' : ''; ?>><span><?php echo esc_html( $rr_c['name'] ); ?></span></a>
				<?php endforeach; ?>
			</nav>
			<ul class="tally">
				<?php foreach ( $rr_tally as $rr_name => $rr_n ) : ?>
					<li<?php echo $rr_n ? '' : ' class="none"'; ?>><strong><?php echo (int) $rr_n; ?></strong><?php if ( $rr_world['k'][ $rr_name ] ) : ?> of <?php echo (int) $rr_world['k'][ $rr_name ]; ?><?php endif; ?><span><?php echo esc_html( $rr_name ); ?></span></li>
				<?php endforeach; ?>
			</ul>
			<?php if ( $rr_wish ) : ?>
				<div class="wishes">
					<?php rr_tape( 'Still on my list', 'clamp(20px, 2.1vw, 28px)', 'h2', 1, 'text-align:center', 'o' ); ?>
					<p>The stripy ones. Not yet, but soon.</p>
					<ul><?php foreach ( $rr_wish as $rr_id => $rr_name ) : ?><li data-w="<?php echo esc_attr( $rr_id ); ?>"><?php echo esc_html( $rr_name ); ?></li><?php endforeach; ?></ul>
				</div>
			<?php endif; ?>
		</div>
		<?php rr_strip(); ?>
	</section>

	<div style="background:#fff8f3">
		<?php foreach ( $rr_all as $rr_c ) : ?>
			<section class="country<?php echo $rr_c['id'] === $rr_first ? ' is-on' : ''; ?>" id="<?php echo esc_attr( $rr_c['id'] ); ?>" tabindex="-1">
				<?php if ( $rr_c['shape'] ) : ?>
					<div class="country__shape">
						<svg viewBox="0 0 200 200" role="img" aria-label="<?php echo esc_attr( $rr_c['name'] . ( $rr_c['img'] ? ', filled with a travel photo' : '' ) ); ?>">
							<defs><clipPath id="clip-<?php echo esc_attr( $rr_c['id'] ); ?>"><path d="<?php echo esc_attr( $rr_c['shape'] ); ?>"/></clipPath></defs>
							<path d="<?php echo esc_attr( $rr_c['shape'] ); ?>" fill="#ff7f2a"/>
							<?php if ( $rr_c['img'] ) : ?><image <?php echo $rr_c['id'] === $rr_first ? 'href' : 'data-href'; ?>="<?php echo esc_url( $rr_c['img'] ); ?>" x="0" y="0" width="200" height="200" preserveAspectRatio="xMidYMid slice" clip-path="url(#clip-<?php echo esc_attr( $rr_c['id'] ); ?>)"/><?php endif; ?>
						</svg>
					</div>
				<?php endif; ?>
				<div class="country__words">
					<?php rr_tape( $rr_c['name'], 'clamp(24px, 3.3vw, 46px)', 'h2', -1.2, 'margin:0 0 18px' ); ?>
					<?php if ( $rr_c['moment'] ) : ?><p style="font-size:19px"><?php echo nl2br( esc_html( $rr_c['moment'] ) ); ?></p><?php endif; ?>
					<?php if ( $rr_c['read'] || $rr_c['played'] || $rr_c['stayed'] ) : ?>
						<dl>
							<?php foreach ( [ 'read' => -1.2, 'played' => 1, 'stayed' => -0.8 ] as $rr_key => $rr_turn ) : ?>
								<?php if ( $rr_c[ $rr_key ] ) : ?>
									<div><dt><?php rr_tape( ucfirst( $rr_key ), '16px', 'span', $rr_turn ); ?></dt><dd><?php
									$rr_link = [ 'read' => '', 'played' => $rr_c['play_url'], 'stayed' => $rr_c['stay_url'] ][ $rr_key ];
									$rr_player = 'played' === $rr_key ? rr_get_spotify( $rr_link, $rr_c['played'] . ', on Spotify', 152 ) : '';
									if ( $rr_player ) {
										echo esc_html( $rr_c['played'] ) . $rr_player; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in rr_get_spotify().
									} elseif ( $rr_link ) {
										echo '<a href="' . esc_url( $rr_link ) . '">' . esc_html( $rr_c[ $rr_key ] ) . '</a>';
									} else {
										echo esc_html( $rr_c[ $rr_key ] );
									}
									?></dd></div>
								<?php endif; ?>
							<?php endforeach; ?>
						</dl>
						<p style="max-width:30em">I ask other people the same three over on <a href="<?php echo esc_url( rr_opt( 'substack' ) ); ?>" style="font-weight:600">Read, Played, Stayed</a>.</p>
					<?php endif; ?>
					<?php if ( $rr_c['guide_url'] ) : ?>
						<a class="btn" href="<?php echo esc_url( $rr_c['guide_url'] ); ?>"><?php echo esc_html( $rr_c['guide_text'] ); ?></a>
					<?php else : ?>
						<p style="margin:0;font-weight:600;color:#b84300">Guide coming soon</p>
					<?php endif; ?>
				</div>
				<?php if ( $rr_c['snap'] ) : ?><div class="snap"><img loading="lazy" src="<?php echo esc_url( $rr_c['snap'] ); ?>" alt="Another moment in <?php echo esc_attr( $rr_c['name'] ); ?>"></div><?php endif; ?>
			</section>
		<?php endforeach; ?>
	</div>

	<?php $rr_songs = rr_get_spotify( rr_opt( 'travel_songs' ), 'Songs discovered on my travels, on Spotify', 152 ); ?>
	<?php if ( $rr_songs ) : ?>
		<section style="background:#fff;padding:76px 24px"><div class="songs">
			<div><?php rr_tape( 'Songs from my travels', 'clamp(23px, 2.5vw, 35px)', 'h2', -1.2, 'margin:0 0 14px' ); ?><p style="margin:0;font-size:18px">The ones I discovered along the way.</p></div>
			<div><?php echo $rr_songs; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		</div></section>
	<?php endif; ?>

	<?php if ( rr_opt( 'google_map' ) ) : ?>
		<section style="background:#ff7f2a;padding:60px 24px"><div style="max-width:1140px;margin:0 auto;display:flex;flex-wrap:wrap;gap:24px 60px;align-items:center;justify-content:space-between">
			<div style="flex:1 1 420px"><?php rr_tape( 'Places I’ve loved', 'clamp(23px, 2.5vw, 35px)', 'h2', -1, 'margin:0 0 10px' ); ?><p style="margin:0;font-size:18px">All my saved spots on Google Maps, ready for you to steal.</p></div>
			<a class="btn btn--dark" href="<?php echo esc_url( rr_opt( 'google_map' ) ); ?>">Open my map</a>
		</div></section>
	<?php endif; ?>
</main>
<?php
get_footer();
