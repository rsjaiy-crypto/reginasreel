<?php
/**
 * All posts (/blog/).
 *
 * @package reginas-reel
 */

get_header();
echo '<main id="main">';
rr_archive( 'New on the reel', 'Everything I’ve written, newest first.' );
echo '</main>';
get_footer();
