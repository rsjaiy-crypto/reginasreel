<?php
/**
 * Ordinary pages: Privacy Policy, Terms of Use and any new ones.
 *
 * @package reginas-reel
 */

get_header();
?>
<main id="main">
	<?php while ( have_posts() ) : the_post(); ?>
		<section class="page-head"><h1 class="plain"><?php the_title(); ?></h1></section>
		<div class="post-body post-body--one"><div class="words"><?php the_content(); wp_link_pages(); ?></div></div>
		<?php if ( comments_open() ) { comments_template(); } ?>
	<?php endwhile; ?>
</main>
<?php
get_footer();
