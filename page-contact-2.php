<?php
/**
 * Contact page.
 *
 * Template Name: Contact (Regina's Reel)
 *
 * @package reginas-reel
 */

get_header();
?>
<main id="main">
<section style="background: #fff8f3; padding: clamp(40px, 5vw, 76px) 24px clamp(64px, 7vw, 110px)">
<div style="max-width: 1240px; margin: 0 auto">
<h1 style="margin: 0 0 clamp(36px, 4.4vw, 64px)"><img loading="lazy" src="<?php echo esc_url( rr_img( 'reachout' ) ); ?>" alt="Reach out, let’s chat…" style="width: min(100%, 980px); height: auto"></h1>
<div style="display: flex; flex-wrap: wrap; gap: 56px clamp(40px, 7vw, 110px); align-items: stretch">
<?php if ( rr_form_sent( 'contact' ) ) : ?>
<div id="sent" tabindex="-1" role="status" style="flex: 1 1 380px"><?php rr_tape( 'Got it, thank you', 'clamp(20px, 2.2vw, 30px)', 'h2', -1.2, 'margin: 0 0 14px' ); ?><p style="margin: 0; font-size: 19px">Your message is on its way to me. I’ll write back as soon as I can.</p></div>
<?php else : ?>
<form method="post" action="<?php echo esc_url( rr_url( 'contact' ) ); ?>" style="flex: 1 1 380px; display: flex; flex-direction: column; gap: 34px">
<div><label for="cn" style="display: block; font-family: Oranienbaum, serif; font-weight: 400; font-size: 25px; line-height: 1.2; color: #18120e">What’s your name?</label><input id="cn" name="rr_name" required type="text" autocomplete="given-name" style="box-sizing: border-box; width: 100%; border: 0; border-bottom: 1.5px solid #18120e; border-radius: 0; background: transparent; color: #18120e; font: inherit; font-size: 19px; padding: 8px 0 12px; min-height: 48px; display: block"></div>
<div><label for="ce" style="display: block; font-family: Oranienbaum, serif; font-weight: 400; font-size: 25px; line-height: 1.2; color: #18120e">What’s your email?</label><input id="ce" name="rr_email" required type="email" autocomplete="email" style="box-sizing: border-box; width: 100%; border: 0; border-bottom: 1.5px solid #18120e; border-radius: 0; background: transparent; color: #18120e; font: inherit; font-size: 19px; padding: 8px 0 12px; min-height: 48px; display: block"></div>
<div><label for="cm" style="display: block; font-family: Oranienbaum, serif; font-weight: 400; font-size: 25px; line-height: 1.2; color: #18120e">What’s on your mind?</label><textarea id="cm" name="rr_message" required rows="5" style="box-sizing: border-box; width: 100%; border: 0; border-bottom: 1.5px solid #18120e; border-radius: 0; background: transparent; color: #18120e; font: inherit; font-size: 19px; padding: 8px 0 12px; min-height: 48px; display: block; resize: vertical"></textarea></div>
<?php rr_form_fields( 'contact' ); ?>
<button type="submit" style="align-self: flex-start; border: 0; border-radius: 999px; background: #ff7f2a; color: #18120e; font: inherit; font-weight: 600; min-height: 52px; padding: 0 36px; cursor: pointer">Send</button>
<p style="margin: 6px 0 0; font-size: 18px">IG is the best way to connect with me. I’m <a href="<?php echo esc_url( rr_opt( 'instagram' ) ); ?>" style="font-weight: 600">@reginajaiy</a>.</p>
</form>
<?php endif; ?>
<div style="flex: 1.15 1 420px; min-width: min(100%, 320px); min-height: clamp(420px, 46vw, 660px); position: relative"><img src="<?php echo esc_url( rr_img( 'gate' ) ); ?>" alt="Steph in black and round sunglasses, leaning in the gateway of an orange courtyard" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: 74% 50%"></div>
</div>
</div>
</section>
</main>
<?php
get_footer();
