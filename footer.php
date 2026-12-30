<?php
/**
 * Bottom of every page.
 *
 * @package reginas-reel
 */

?>
<footer class="foot">
	<?php rr_strip(); ?>
	<div class="foot__in">
		<div class="foot__list">
			<div>
				<h2>The BTS Reel List</h2>
				<p>New posts and the behind the scenes bits, straight to your inbox.</p>
			</div>
			<div><?php rr_signup_form( 'footer' ); ?></div>
		</div>
		<div class="foot__end">
			<nav aria-label="Footer">
				<a href="<?php echo esc_url( rr_url( 'destinations' ) ); ?>">Destinations</a>
				<a href="<?php echo esc_url( rr_url( 'about' ) ); ?>">About</a>
				<a href="<?php echo esc_url( rr_url( 'contact' ) ); ?>">Contact</a>
				<a href="<?php echo esc_url( rr_url( 'privacy-policy' ) ); ?>">Privacy Policy</a>
				<a href="<?php echo esc_url( rr_url( 'terms-of-use' ) ); ?>">Terms of Use</a>
			</nav>
			<span>Copyright © <?php echo esc_html( wp_date( 'Y' ) ); ?> Regina’s Reel</span>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
