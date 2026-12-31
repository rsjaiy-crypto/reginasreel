<?php
/**
 * One post. Lists to tick off get the split top; everything else gets the
 * wide photo and "In this guide".
 *
 * @package reginas-reel
 */

get_header();
the_post();

$rr_id    = get_the_ID();
$rr_list  = rr_is_checklist( $rr_id );
$rr_place = rr_post_place( $rr_id );
$rr_words = apply_filters( 'the_content', get_the_content() ); // Run first, so the contents list is known.
$rr_toc   = rr_toc();
$rr_pin   = get_post_meta( $rr_id, 'rr_pin', true );
if ( ! $rr_pin && 'packing-list-for-women' === get_post_field( 'post_name', $rr_id ) ) {
	$rr_pin = 'https://www.pinterest.com/pin/1098104321635545485';
}
$rr_focus = rr_focus( $rr_id );
$rr_crop  = '' === $rr_focus ? [] : [ 'style' => 'object-position:50% ' . $rr_focus . '%' ];
$rr_by = 'By <a href="' . esc_url( rr_url( 'about' ) ) . '">Regina Jaiy</a>, ' . esc_html( get_the_date( 'j F Y' ) );
?>
<main id="main">
<article>
	<?php if ( $rr_list ) : ?>
		<header class="split split--post">
			<div class="split__words">
				<h1><?php the_title(); ?></h1>
				<p class="by"><?php echo $rr_by; // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
				<div class="split__go">
					<a class="btn" href="#<?php echo esc_attr( $rr_toc ? $rr_toc[0][0] : 'list' ); ?>">Jump to the list</a>
					<?php if ( $rr_pin ) : ?><a class="btn btn--dark" href="<?php echo esc_url( $rr_pin ); ?>">Save it on Pinterest</a><?php endif; ?>
				</div>
			</div>
			<?php if ( has_post_thumbnail() ) : ?><div class="split__pic"><?php the_post_thumbnail( '1536x1536', [ 'sizes' => '(max-width: 860px) 100vw, 50vw', 'loading' => 'eager', 'fetchpriority' => 'high' ] + $rr_crop ); ?></div><?php endif; ?>
		</header>
	<?php else : ?>
		<header class="post-head">
			<nav class="crumbs" aria-label="Breadcrumb">
				<?php if ( $rr_place && rr_term_continent( $rr_place ) ) : ?>
					<a href="<?php echo esc_url( rr_url( 'destinations' ) ); ?>">Destinations</a> /
				<?php else : ?>
					<a href="<?php echo esc_url( rr_url( 'categories' ) ); ?>">The Reel</a> /
				<?php endif; ?>
				<?php if ( $rr_place ) : ?><a href="<?php echo esc_url( get_term_link( $rr_place ) ); ?>"><?php echo esc_html( html_entity_decode( $rr_place->name ) ); ?></a><?php endif; ?>
			</nav>
			<h1><?php the_title(); ?></h1>
			<p class="by"><?php echo $rr_by; // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
			<?php if ( has_post_thumbnail() ) : ?><div class="post-head__pic"><?php the_post_thumbnail( '1536x1536', [ 'sizes' => '(max-width: 1240px) 100vw, 1240px', 'loading' => 'eager', 'fetchpriority' => 'high' ] + $rr_crop ); ?></div><?php endif; ?>
		</header>
	<?php endif; ?>

	<div class="post-body<?php echo ( $rr_list || ! $rr_toc ) ? ' post-body--one' : ''; ?>">
		<?php if ( $rr_toc && ! $rr_list ) : ?>
			<nav class="toc" aria-label="In this guide">
				<?php rr_tape( $rr_place && rr_term_continent( $rr_place ) ? 'In this guide' : 'In this post', '19px', 'h2', -1.4, 'margin:0 0 12px' ); ?>
				<ul>
					<?php foreach ( $rr_toc as $rr_row ) : ?>
						<li><a href="#<?php echo esc_attr( $rr_row[0] ); ?>"><?php if ( $rr_row[1] ) : ?><span><?php echo esc_html( $rr_row[1] ); ?></span><?php endif; ?><span><?php echo esc_html( $rr_row[2] ); ?></span></a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>
		<div class="words<?php echo $rr_list ? ' is-list' : ''; ?>" id="list" data-post="<?php echo (int) $rr_id; ?>">
			<?php if ( false !== strpos( $rr_words, 'class="ad"' ) && rr_opt( 'disclosure' ) ) : ?><p class="small"><?php echo esc_html( rr_opt( 'disclosure' ) ); ?></p><?php endif; ?>
			<?php echo $rr_words; // phpcs:ignore WordPress.Security.EscapeOutput -- post content, filtered by WordPress. ?>
			<?php wp_link_pages(); ?>
		</div>
	</div>
</article>

<section class="author">
	<div class="author__pic"><img loading="lazy" <?php rr_src( 'portrait' ); ?> alt="Regina in sunglasses and a white shirt against a bright blue wall"></div>
	<div class="author__words">
		<?php rr_tape( 'Written by Regina Jaiy', 'clamp(18px, 1.9vw, 27px)', 'h2', -1.2, 'margin:0 0 14px' ); ?>
		<p><?php echo rr_text( rr_opt( 'author_bio' ) ); // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
		<a class="btn" href="<?php echo esc_url( rr_url( 'about' ) ); ?>">More about me</a>
	</div>
</section>

<?php
// Three more: from the same place first, then the newest.
$rr_more = $rr_place ? get_posts( [ 'posts_per_page' => 3, 'post__not_in' => [ $rr_id ], 'cat' => $rr_place->term_id, 'fields' => 'ids' ] ) : [];
if ( count( $rr_more ) < 3 ) {
	$rr_more = array_merge( $rr_more, get_posts( [ 'posts_per_page' => 3 - count( $rr_more ), 'post__not_in' => array_merge( [ $rr_id ], $rr_more ), 'fields' => 'ids' ] ) );
}
if ( $rr_more ) :
	?>
	<section class="wrap more">
		<?php rr_tape( 'Keep reading', 'clamp(23px, 2.5vw, 35px)', 'h2', -1.2, 'margin:0 0 30px' ); ?>
		<?php rr_card_grid( new WP_Query( [ 'post__in' => $rr_more, 'orderby' => 'post__in', 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ] ), '1' ); ?>
	</section>
<?php endif; ?>
<?php if ( comments_open( $rr_id ) || get_comments_number( $rr_id ) ) { comments_template(); } ?>
</main>
<?php
get_footer();
