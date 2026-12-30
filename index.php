<?php
/**
 * Any list of posts without its own design: tags, dates, author.
 *
 * @package reginas-reel
 */

get_header();
echo '<main id="main">';
rr_archive( is_archive() ? wp_strip_all_tags( get_the_archive_title() ) : 'The Reel', is_archive() ? get_the_archive_description() : '' );
echo '</main>';
get_footer();
