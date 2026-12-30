<?php
/**
 * About page. The wording is edited in The Reel > Settings.
 *
 * Template Name: About (Regina's Reel)
 *
 * @package reginas-reel
 */

get_header();
?>
<main id="main">
<section style="display: flex; flex-wrap: wrap; background: #fff8f3">
<div style="flex: 1 1 420px; min-width: min(100%, 340px); min-height: clamp(480px, 54vw, 780px); position: relative"><img loading="lazy" src="<?php echo esc_url( rr_img( 'desert' ) ); ?>" alt="Regina with her arms stretched wide in the Sahara, wearing a bright orange headscarf" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: 50% 58%"></div>
<div style="flex: 1.1 1 440px; box-sizing: border-box; padding: clamp(44px, 5vw, 80px) clamp(24px, 6vw, 92px); display: flex; flex-direction: column; justify-content: center; align-items: flex-start">
<img loading="lazy" src="<?php echo esc_url( rr_img( 'hey' ) ); ?>" alt="Hey Loves" style="width: min(100%, 330px); height: auto; margin: 0 0 24px">
<h1 style="margin: 0 0 26px"><?php rr_tape( 'I’m Regina Stephanie', 'clamp(16px, 2vw, 29px)', 'span', -1.2, '' ); ?><?php rr_tape( 'but everyone', 'clamp(16px, 2vw, 29px)', 'span', 0.9, '' ); ?><?php rr_tape( 'calls me Steph', 'clamp(16px, 2vw, 29px)', 'span', -0.7, '' ); ?></h1>
<p style="margin: 0 0 28px; max-width: 34em; font-size: 18px"><?php echo rr_text( rr_opt( 'about_intro' ) ); // phpcs:ignore ?></p>
<div style="display: flex; flex-wrap: wrap; gap: 12px"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: inline-block; background: #ff7f2a; color: #18120e; font-weight: 600; text-decoration: none; padding: 13px 28px; border-radius: 999px">Read the reel</a><a href="<?php echo esc_url( rr_url( 'map' ) ); ?>" style="display: inline-block; background: #0b0806; color: #ffffff; font-weight: 600; text-decoration: none; padding: 13px 28px; border-radius: 999px">See where I’ve been</a></div>
</div>
</section>

<section style="background: #ff7f2a; color: #18120e">
<?php rr_strip(); ?>
<div style="max-width: 1240px; margin: 0 auto; padding: 64px 24px 72px; display: flex; flex-wrap: wrap; gap: 44px 80px; align-items: flex-start">
<div style="flex: 1 1 320px">
<?php rr_tape( 'How I got here', 'clamp(23px, 2.5vw, 35px)', 'h2', -1.5, 'margin: 0 0 14px' ); ?>
<p style="margin: 0 0 32px; font-size: 18px">If there’s one word to describe my path, it’s <em>unexpected</em>.</p>
<img loading="lazy" src="<?php echo esc_url( rr_img( 'seville' ) ); ?>" alt="Regina walking along the Setas viewpoint in Seville at golden hour" style="width: 100%; aspect-ratio: 4 / 5; object-fit: cover; object-position: 55% 50%">
<p style="margin: 12px 0 0; font-size: 15px; color: #18120e">Seville, where it all started</p>
</div>
<ol style="flex: 1.7 1 460px; min-width: 0; list-style: none; margin: 0; padding: 0; font-size: 18px; line-height: 1.6">
<?php
$rr_tilt = [ -1.5, 1, -.6, 1.4, -1.2, .8 ];
foreach ( rr_rows( 'about_steps', 2 ) as $rr_i => $rr_row ) :
	?>
<li style="display: flex; flex-wrap: wrap; gap: 8px 34px; padding: 0 0 38px"><div style="flex: 0 0 250px"><?php rr_tape( $rr_row[0], '18px', 'h3', $rr_tilt[ $rr_i % 6 ] ); ?></div><p style="flex: 1 1 280px; margin: 0; padding-top: 3px"><?php echo rr_text( $rr_row[1] ); // phpcs:ignore ?></p></li>
<?php endforeach; ?>
</ol>
</div>
<?php rr_strip(); ?>
</section>

<section style="max-width: 1240px; margin: 0 auto; padding: 100px 24px; display: flex; flex-wrap: wrap; gap: 44px 80px; align-items: center">
<div style="flex: 1.1 1 420px; font-size: 18px; line-height: 1.7">
<?php rr_tape( 'Why Regina’s Reel?', 'clamp(23px, 2.5vw, 35px)', 'h2', -1, 'margin: 0 0 22px' ); ?>
<?php foreach ( array_filter( array_map( 'trim', preg_split( '/\R/', rr_opt( 'about_why' ) ) ) ) as $rr_p ) : ?>
<p style="margin: 0 0 20px"><?php echo rr_text( $rr_p ); // phpcs:ignore ?></p>
<?php endforeach; ?>
</div>
<div style="flex: 1 1 380px"><div style="background: #0b0806; padding: 0 26px; transform: rotate(2deg)"><?php rr_strip(); ?><img loading="lazy" src="<?php echo esc_url( rr_img( 'bike' ) ); ?>" alt="Regina grinning in a camouflage helmet on the back of a motorbike in Hanoi" style="width: 100%; aspect-ratio: 4 / 5; object-fit: cover; object-position: 60% 40%"><?php rr_strip(); ?></div></div>
</section>

<section style="background: #fff8f3; padding: 92px 24px 100px">
<div style="max-width: 1240px; margin: 0 auto">
<?php rr_tape( 'A little more about me', 'clamp(23px, 2.5vw, 35px)', 'h2', -1.2, 'margin: 0 0 10px; text-align: center' ); ?>
<p style="margin: 0 0 44px; text-align: center; font-size: 18px"><em>As if I haven’t already told you enough about me lol</em></p>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 330px), 1fr)); gap: 44px 48px">
<?php foreach ( rr_rows( 'about_qa', 2 ) as $rr_i => $rr_row ) : ?>
<div><?php rr_tape( $rr_row[0], '17px', 'h3', $rr_tilt[ ( $rr_i + 1 ) % 6 ] ); ?><p style="margin: 10px 0 0; font-size: 18px; line-height: 1.6"><?php echo rr_text( $rr_row[1] ); // phpcs:ignore ?></p></div>
<?php endforeach; ?>
</div>
</div>
</section>

<section style="max-width: 1040px; margin: 0 auto; padding: 100px 24px 90px">
<?php rr_tape( 'What I’m up to now', 'clamp(23px, 2.5vw, 35px)', 'h2', -1, 'margin: 0 0 30px' ); ?>
<ul style="list-style: none; margin: 0; padding: 0; font-size: 18px">
<?php foreach ( rr_rows( 'about_now', 3 ) as $rr_i => $rr_row ) : ?>
<li><a href="<?php echo esc_url( $rr_row[2] ); ?>" style="display: flex; flex-wrap: wrap; gap: 6px 40px; padding: 13px 0; color: #18120e; text-decoration: none"><span style="flex: 0 0 370px; max-width: 100%"><?php rr_tape( $rr_row[0], '18px', 'span', $rr_tilt[ ( $rr_i + 2 ) % 6 ] ); ?></span><span style="flex: 1 1 280px; padding-top: 4px; text-decoration: underline; text-decoration-color: #ff7f2a; text-underline-offset: 5px"><?php echo esc_html( $rr_row[1] ); ?></span></a></li>
<?php endforeach; ?>
</ul>
</section>

<section style="background: #ffd9bd"><div style="max-width: 1240px; margin: 0 auto; padding: 84px 24px; display: flex; flex-wrap: wrap; gap: 40px 80px; align-items: center">
<div style="flex: 1 1 400px; font-size: 18px"><?php rr_tape( '# Currently listening to', 'clamp(23px, 2.5vw, 35px)', 'h2', -1, 'margin: 0 0 18px' ); ?><p style="margin: 0">Music is my first love. It still shapes my travels and my life in general; it’s the soundtrack behind every adventure.</p></div>
<div style="flex: 1.1 1 400px"><?php rr_spotify(); ?></div>
</div></section>

<section style="background: #fff8f3; padding: 90px 24px 96px; text-align: center">
<?php rr_tape( 'I’m so glad you’re here!', 'clamp(23px, 2.5vw, 35px)', 'h2', -1, 'margin: 0 0 16px' ); ?>
<p style="margin: 0 auto 28px; max-width: 32em; font-size: 18px">Let’s continue discovering this beautiful world together, one reel at a time.</p>
<div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 12px"><a href="<?php echo esc_url( rr_url( 'contact' ) ); ?>" style="display: inline-block; background: #ff7f2a; color: #18120e; font-weight: 600; text-decoration: none; padding: 13px 28px; border-radius: 999px">Come and say hi</a><a href="<?php echo esc_url( rr_opt( 'instagram' ) ); ?>" style="display: inline-block; background: #0b0806; color: #ffffff; font-weight: 600; text-decoration: none; padding: 13px 28px; border-radius: 999px">Follow me on the ’Gram</a></div>
</section>
</main>
<?php
get_footer();
