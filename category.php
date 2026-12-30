<?php
/**
 * Categories. Places get "Your guide to…"; the rest (Travel, Music and so
 * on) get a grid of posts.
 *
 * @package reginas-reel
 */

get_header();
$rr_term      = get_queried_object();
$rr_continent = rr_term_continent( $rr_term );
$rr_name      = html_entity_decode( $rr_term->name );
$rr_said      = preg_match( '/^(United|Netherlands|Philippines|Dominican|Maldives|Bahamas|Czech)/', $rr_name ) ? 'the ' . $rr_name : $rr_name;
echo '<main id="main">';

if ( ! $rr_continent ) {
	rr_archive( $rr_name, term_description() );
	echo '</main>';
	get_footer();
	return;
}

$rr_posts = $wp_query->posts;
$rr_lead  = null;
if ( ! is_paged() ) {
	// "Start here" is the first post with "guide" in its name, else the newest.
	foreach ( $rr_posts as $rr_p ) {
		if ( false !== stripos( $rr_p->post_title, 'guide' ) ) {
			$rr_lead = $rr_p;
			break;
		}
	}
	$rr_lead = $rr_lead ? $rr_lead : ( $rr_posts[0] ?? null );
}
$rr_rest = array_values( array_filter( $rr_posts, fn( $p ) => ! $rr_lead || $p->ID !== $rr_lead->ID ) );

$rr_pic   = '';
$rr_usual = [ 'indonesia' => 'sunset', 'asia' => 'sunset', 'morocco' => 'desert', 'africa' => 'desert', 'spain' => 'gate' ];
$rr_photo = (int) get_term_meta( $rr_term->term_id, 'rr_photo', true );
if ( $rr_photo ) {
	$rr_pic = wp_get_attachment_image_url( $rr_photo, '1536x1536' );
} elseif ( isset( $rr_usual[ $rr_term->slug ] ) ) {
	$rr_pic = rr_img( $rr_usual[ $rr_term->slug ] );
} elseif ( $rr_posts ) {
	// A different photo from "Start here" when there is one.
	$rr_pic = get_the_post_thumbnail_url( $rr_rest[0] ?? $rr_posts[0], '1536x1536' );
}
?>
<section class="split">
	<?php if ( $rr_pic ) : ?><div class="split__pic"><img fetchpriority="high" src="<?php echo esc_url( $rr_pic ); ?>" alt=""></div><?php endif; ?>
	<div class="split__words">
		<nav class="crumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( rr_url( 'destinations' ) ); ?>" style="padding-left:0">Destinations</a>
			<?php foreach ( array_reverse( get_ancestors( $rr_term->term_id, 'category' ) ) as $rr_up ) : ?>
				/ <a href="<?php echo esc_url( get_term_link( $rr_up, 'category' ) ); ?>"><?php echo esc_html( html_entity_decode( get_cat_name( $rr_up ) ) ); ?></a>
			<?php endforeach; ?>
		</nav>
		<h1>Your guide to <?php echo esc_html( $rr_said ); ?></h1>
		<?php if ( term_description() ) : ?>
			<?php echo wp_kses_post( term_description() ); ?>
		<?php elseif ( $rr_posts ) : ?>
			<p>Everything I’ve written about <?php echo esc_html( $rr_said ); ?>, so you can plan yours.</p>
		<?php else : ?>
			<p>I haven’t written this one up yet. It’s coming. Until then, see where else I’ve been.</p>
		<?php endif; ?>
		<?php if ( $rr_posts ) : ?>
			<a class="btn" href="#guides">See the guides</a>
		<?php else : ?>
			<a class="btn" href="<?php echo esc_url( rr_url( 'map' ) ); ?>">Open the map</a>
		<?php endif; ?>
	</div>
</section>

<?php if ( $rr_lead ) : ?>
	<section class="wrap" id="guides" style="padding-top:96px;padding-bottom:<?php echo $rr_rest ? 40 : 96; ?>px">
		<a class="tile lead" href="<?php echo esc_url( get_permalink( $rr_lead ) ); ?>">
			<div class="lead__pic"><?php echo get_the_post_thumbnail( $rr_lead, 'large', [ 'alt' => '', 'sizes' => '(max-width: 860px) 100vw, 660px' ] ); ?></div>
			<div class="lead__words">
				<small>Start here</small>
				<h2><?php echo esc_html( html_entity_decode( get_the_title( $rr_lead ), ENT_QUOTES ) ); ?></h2>
				<span><?php echo esc_html( html_entity_decode( get_the_excerpt( $rr_lead ), ENT_QUOTES ) ); ?></span>
			</div>
		</a>
	</section>
<?php endif; ?>
<?php if ( $rr_rest ) : ?>
	<section class="wrap" <?php echo $rr_lead ? '' : 'id="guides" '; ?>style="padding-top:60px;padding-bottom:96px">
		<?php rr_tape( 'More from ' . $rr_said, 'clamp(23px, 2.5vw, 35px)', 'h2', -1.2, 'margin:0 0 30px' ); ?>
		<?php rr_card_grid( new WP_Query( [ 'post__in' => wp_list_pluck( $rr_rest, 'ID' ), 'orderby' => 'post__in', 'posts_per_page' => -1, 'ignore_sticky_posts' => true, 'no_found_rows' => true ] ) ); ?>
		<?php the_posts_pagination( [ 'mid_size' => 1, 'prev_text' => 'Newer', 'next_text' => 'Older' ] ); ?>
	</section>
<?php endif; ?>
<?php
rr_where_next( $rr_term->term_id );
echo '</main>';
get_footer();
