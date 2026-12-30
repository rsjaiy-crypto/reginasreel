<?php
/**
 * The homepage.
 *
 * @package reginas-reel
 */

get_header();
?>
<main id="main">


<section style="position: relative; min-height: 680px; box-sizing: border-box; padding: 226px 24px 44px; display: flex; flex-direction: column; align-items: center; justify-content: space-between; gap: 80px; text-align: center">
<img fetchpriority="high" src="<?php echo esc_url( rr_img( 'hero' ) ); ?>" alt="Steph with her arm raised in a peace sign, looking over the rice terraces in Bali" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: 62% 30%">
<div style="position: absolute; inset: 0; background: rgba(58, 28, 8, 0.42)"></div>
<div style="position: relative">
<p style="margin: 0 0 12px; font-size: 15px; font-weight: 600; letter-spacing: 0.06em; text-transform: uppercase; color: #ffd2b0">Welcome to Regina’s Reel</p>
<h1 style="margin: 0; font-family: Oranienbaum, serif; font-weight: 400; font-size: clamp(42px, 5.2vw, 76px); line-height: 1.05; color: #ffffff; text-wrap: balance">Swap the rat race for your own pace</h1>
</div>
<div style="position: relative; width: 100%; max-width: 600px">
<form action="<?php echo esc_url( home_url( '/' ) ); ?>" style="display: flex; background: #ffffff; border-radius: 999px; padding: 6px">
<label for="q" style="position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%)">Search the blog</label>
<input id="q" name="s" type="search" placeholder="Where to next?" style="flex: 1; min-width: 0; border: 0; background: transparent; font: inherit; color: #18120e; padding: 0 22px; border-radius: 999px">
<button type="submit" style="border: 0; border-radius: 999px; background: #ff7f2a; color: #18120e; font: inherit; font-weight: 600; min-height: 48px; padding: 0 28px; cursor: pointer">Search</button>
</form>
<div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 4px clamp(12px, 1.6vw, 22px); margin-top: 12px; font-size: 15px; font-weight: 500; color: #ffffff">
<span style="padding: 8px 0">Popular:</span>
<?php foreach ( rr_rows( 'popular', 2 ) as $rr_pop ) : ?>
<a href="<?php echo esc_url( 0 === strpos( $rr_pop[1], '/' ) ? home_url( $rr_pop[1] ) : $rr_pop[1] ); ?>" style="color: #ffffff; padding: 8px 0"><?php echo esc_html( $rr_pop[0] ); ?></a>
<?php endforeach; ?>
</div>
</div>
</section>

<section style="background: #0b0806; color: #ffffff">
<?php rr_strip(); ?>
<div style="padding: 34px 24px 46px">
<h2 style="margin: 0 0 34px; text-align: center; font-family: Oranienbaum, serif; font-weight: 400; font-size: 48px; line-height: 1.1; color: #ff7f2a">Categories</h2>
<div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 30px clamp(20px, 2.6vw, 38px)">
<?php rr_category_circles(); ?>
</div>
</div>
<?php rr_strip(); ?>
</section>

<section style="display: flex; flex-wrap: wrap; background: #fff8f3">
<div style="flex: 1 1 420px; min-height: 460px; position: relative"><img loading="lazy" src="<?php echo esc_url( rr_img( 'portrait' ) ); ?>" alt="Regina in sunglasses and a white shirt against a bright blue wall" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: 50% 60%"></div>
<div style="flex: 1 1 420px; box-sizing: border-box; padding: clamp(48px, 6vw, 92px) clamp(24px, 6vw, 92px)">
<img loading="lazy" src="<?php echo esc_url( rr_img( 'hey' ) ); ?>" alt="Hey loves" style="width: 250px; height: auto; margin-left: -4px">
<h2 style="margin: 20px 0 18px; font-family: Oranienbaum, serif; font-weight: 400; font-size: clamp(34px, 3.2vw, 46px); line-height: 1.12; text-wrap: balance">Traveller. Dreamer. Storyteller.</h2>
<p style="margin: 0 0 16px; max-width: 34em">Welcome to Regina’s Reel, your go-to resource for travel guides, itineraries, and tips for all travellers, with a special focus on empowering Black women to explore confidently and authentically.</p>
<p style="margin: 0 0 30px; max-width: 34em">Since my transformative three months in Seville in 2018, I’ve travelled extensively, collecting stories and insights that challenge typical travel narratives.</p>
<a href="<?php echo esc_url( rr_url( 'about' ) ); ?>" style="display: inline-block; background: #ff7f2a; color: #18120e; font-weight: 600; text-decoration: none; padding: 13px 28px; border-radius: 999px">More about me</a>
</div>
</section>

<section style="max-width: 1240px; margin: 0 auto; padding: 100px 24px 96px">
<div style="display: flex; flex-wrap: wrap; align-items: baseline; justify-content: space-between; gap: 8px 30px; margin-bottom: 34px">
<h2 style="margin: 0; font-family: Oranienbaum, serif; font-weight: 400; font-size: 48px; line-height: 1.1">New on the reel</h2>
<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>" style="font-weight: 600; padding: 8px 0">See all posts</a>
</div>
<?php rr_card_grid( new WP_Query( [ 'posts_per_page' => 3, 'ignore_sticky_posts' => true, 'no_found_rows' => true ] ) ); ?>
</section>

<section style="background: #fff8f3; padding: 96px 24px">
<div style="max-width: 1240px; margin: 0 auto">
<h2 style="margin: 0 0 34px; font-family: Oranienbaum, serif; font-weight: 400; font-size: 48px; line-height: 1.1">Where do you want to go?</h2>
<div style="display: flex; flex-wrap: wrap; gap: 24px">
<a class="tile" href="<?php echo esc_url( home_url( '/ultimate-2-week-bali-itinerary/' ) ); ?>" style="flex: 1.9 1 320px; position: relative; height: 460px; overflow: hidden; color: #ffffff">
<img loading="lazy" src="<?php echo esc_url( rr_img( 'bali' ) ); ?>" alt="Regina in a green leaf print dress watching the sunset over the water in Indonesia" style="width: 100%; height: 100%; object-fit: cover; object-position: 80% 50%">
<span style="position: absolute; left: 0; bottom: 0; background: #0b0806; padding: 12px 24px; font-family: Oranienbaum, serif; font-size: 30px; line-height: 1.2">Bali</span>
</a>
<a class="tile" href="<?php echo esc_url( home_url( '/3-reasons-you-must-visit-seville-spain/' ) ); ?>" style="flex: 1.45 1 300px; position: relative; height: 460px; overflow: hidden; color: #ffffff">
<img loading="lazy" src="<?php echo esc_url( rr_img( 'seville' ) ); ?>" alt="Regina walking along the Setas viewpoint in Seville at golden hour" style="width: 100%; height: 100%; object-fit: cover; object-position: 55% 50%">
<span style="position: absolute; left: 0; bottom: 0; background: #0b0806; padding: 12px 24px; font-family: Oranienbaum, serif; font-size: 30px; line-height: 1.2">Seville</span>
</a>
<nav aria-label="Destinations by continent" style="flex: 1 1 230px; display: flex; flex-direction: column; justify-content: space-between; font-family: Oranienbaum, serif; font-size: 27px; line-height: 1.2">
<?php foreach ( rr_continents() as $rr_slug => $rr_name ) : ?>
<a href="<?php echo esc_url( rr_cat_url( $rr_slug ) ); ?>" style="color: #18120e; text-decoration: none; padding: 19px 0; border-bottom: 1px solid #e3c9b6"><?php echo esc_html( $rr_name ); ?></a>
<?php endforeach; ?>
</nav>
</div>
</div>
</section>

<section style="display: flex; flex-wrap: wrap-reverse; background: #ff7f2a">
<div style="flex: 1 1 420px; box-sizing: border-box; padding: clamp(52px, 6vw, 92px) clamp(24px, 6vw, 92px); display: flex; flex-direction: column; justify-content: center; align-items: flex-start">
<h2 style="margin: 0 0 16px; font-family: Oranienbaum, serif; font-weight: 400; font-size: clamp(38px, 4vw, 56px); line-height: 1.08; text-wrap: balance">Fancy coming with me?</h2>
<p style="margin: 0 0 28px; max-width: 30em; font-size: 18px">I host group trips through my travel company, Jaiye Journeys. You simply show up, and I make sure the vibe is correct from takeoff to touchdown.</p>
<a href="https://jaiyejourneys.com/" style="display: inline-block; background: #0b0806; color: #ffffff; font-weight: 600; text-decoration: none; padding: 13px 28px; border-radius: 999px">See the group trips</a>
</div>
<div style="flex: 1 1 420px; min-height: 440px; position: relative"><img loading="lazy" src="<?php echo esc_url( rr_img( 'hands' ) ); ?>" alt="Four friends touching fists on a beach, all wearing matching turquoise bracelets" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: 50% 50%"></div>
</section>

<section style="max-width: 1240px; margin: 0 auto; padding: 96px 24px">
<div style="display: flex; flex-wrap: wrap; align-items: baseline; justify-content: space-between; gap: 8px 30px; margin-bottom: 30px">
<h2 style="margin: 0; font-family: Oranienbaum, serif; font-weight: 400; font-size: 48px; line-height: 1.1">Follow me on the ’Gram</h2>
<a href="<?php echo esc_url( rr_opt( 'instagram' ) ); ?>" style="font-weight: 600; padding: 8px 0">@reginajaiy</a>
</div>
<?php rr_instagram(); ?>
</section>


</main>
<?php
get_footer();
