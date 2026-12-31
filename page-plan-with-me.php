<?php
/**
 * Plan with me: what "Book with me" means, and how to start.
 * The wording is edited in The Reel > Settings.
 *
 * Template Name: Plan with me (Regina's Reel)
 *
 * @package reginas-reel
 */

get_header();
$rr_tilt = [ -1.5, 1, -.6, 1.4 ];
?>
<main id="main" class="plan">
<section class="split plan__top">
	<div class="split__pic"><img src="<?php echo esc_url( rr_img( 'madrasa' ) ); ?>" alt="Steph smiling in front of a carved wooden door and patterned tiles in Marrakech"></div>
	<div class="split__words">
		<h1><?php rr_tape( 'Plan with me', 'clamp(27px, 3.5vw, 50px)', 'span', -1.4 ); ?></h1>
		<p><?php echo rr_text( rr_opt( 'plan_intro' ) ); // phpcs:ignore ?></p>
		<div class="split__go">
			<a class="btn" href="<?php echo esc_url( rr_opt( 'plan_hotel_url' ) ); ?>">Book a hotel with me</a>
			<a class="btn btn--dark" href="<?php echo esc_url( rr_opt( 'plan_trip_url' ) ); ?>">Plan my whole trip</a>
		</div>
	</div>
</section>

<section class="plan__two">
	<?php rr_strip(); ?>
	<div class="wrap">
		<?php rr_tape( 'Two ways to book', 'clamp(23px, 2.5vw, 35px)', 'h2', -1, 'text-align:center' ); ?>
		<p class="plan__lead"><?php echo rr_text( rr_opt( 'plan_two' ) ); // phpcs:ignore ?></p>
		<div class="plan__cards">
			<?php foreach ( [ 'plan_me' => 'Book with me', 'plan_diy' => 'Book it yourself' ] as $rr_key => $rr_name ) : ?>
				<div class="plan__card">
					<h3><?php echo esc_html( $rr_name ); ?></h3>
					<ul><?php foreach ( rr_rows( $rr_key, 1 ) as $rr_row ) : ?><li><?php echo rr_text( $rr_row[0] ); // phpcs:ignore ?></li><?php endforeach; ?></ul>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php rr_strip(); ?>
</section>

<section class="wrap plan__how">
	<?php rr_tape( 'How it works', 'clamp(23px, 2.5vw, 35px)', 'h2', -1 ); ?>
	<ol>
		<?php foreach ( rr_rows( 'plan_steps', 2 ) as $rr_i => $rr_row ) : ?>
			<li><?php rr_tape( $rr_row[0], '19px', 'h3', $rr_tilt[ $rr_i % 4 ] ); ?><p><?php echo rr_text( $rr_row[1] ); // phpcs:ignore ?></p></li>
		<?php endforeach; ?>
	</ol>
</section>

<section class="plan__qa">
	<div class="wrap">
		<div class="plan__pic"><img loading="lazy" src="<?php echo esc_url( rr_img( 'tea' ) ); ?>" alt="Steph holding a glass of mint tea on a rooftop"></div>
		<div class="plan__qs">
			<?php rr_tape( 'Good questions', 'clamp(23px, 2.5vw, 35px)', 'h2', 1 ); ?>
			<?php foreach ( rr_rows( 'plan_qa', 2 ) as $rr_row ) : ?>
				<h3><?php echo esc_html( $rr_row[0] ); ?></h3>
				<p><?php echo rr_text( $rr_row[1] ); // phpcs:ignore ?></p>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="wrap plan__end">
	<?php rr_tape( 'Right, where are we going?', 'clamp(22px, 2.5vw, 35px)', 'h2', -1, 'text-align:center' ); ?>
	<div class="split__go">
		<a class="btn" href="<?php echo esc_url( rr_opt( 'plan_hotel_url' ) ); ?>">Book a hotel with me</a>
		<a class="btn btn--dark" href="<?php echo esc_url( rr_opt( 'plan_trip_url' ) ); ?>">Plan my whole trip</a>
	</div>
	<p>Rather travel with a group? <a href="https://jaiyejourneys.com/our-journeys/">See the trips I host</a>.</p>
</section>
</main>
<?php
get_footer();
