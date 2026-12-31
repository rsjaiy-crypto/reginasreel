# Notes for whoever edits this theme

- The repo is public. Never commit keys, tokens or anything from the database. Settings live in WordPress (`rr_options`).
- If WP Pusher's Push-to-Deploy is on, anything on `main` goes live. Work on a branch and let Steph approve the merge.
- `inc/defaults.php` is the starting wording. Saved settings win over it.
- `inc/content.php` restyles posts as they are shown and never changes what is saved. It expects her usual patterns: "Day 1: ..." headings, "Morning:" h4s, "Pro Tip:" in bold.
- `page-{slug}.php` files match her existing page addresses. Changing a page's slug unhooks its design.
- Countries are categories under continents. The map is separate (`rr_country` posts, shapes in `assets/map`).
- Forms have no nonce because pages may be cached. They use a hidden trap field and a limit per visitor.
- Keep `wp_head()` and `wp_footer()`: affiliate tools and Rank Math need them.
- UK spelling, no em dashes. Orange, black and cream only.


## Quick facts and ad links

- `inc/facts.php`: the form under each post (meta `rr_facts`), the box it draws, and the older hand-built boxes. `[quick_facts]` moves the box. `assets/map/facts.json` only pre-fills the form. Pound prices get rough dollars from the `dollar_rate` setting, and plug letters get drawings (`rr_plugs()`).
- `rr_star_links()` in `inc/content.php` puts a * after links to the sites listed in The Reel > Settings (`ad_sites`). The ad line shows only when a post has one.
- The Destinations dropdown (`rr_destinations_drop()`) lists every country category with a post.
- `page-plan-with-me.php` needs a page with the address `plan-with-me`. Its wording is in The Reel > Settings.
- Photos: `rr_src()` prints two sizes. Full-size originals come from her media library (`rr_library_photos()`), and light copies are made once in `uploads/reginas-reel`. The files in `assets/img` are small fallbacks.
- Map page: `world.json` has a continent (`k`) for each place and UN member totals at the end. The wish list is in The Reel > Settings (`wish_list`) and places drop off it once they are in Countries. `french-guiana` is split from France so it only shows orange if she goes.
- Settings is split into tabs (`rr_settings_tabs()`). A new group or photo slot must be added to a tab or it will not show. Each tab saves only its own boxes.
- Header: `.menu-btn` opens `.top__menu` at 1180px and under. Homepage photo is `.hero`: the search must stay below her head, and phones put the words under the photo. A photo picked in Settings gets a middle crop (`.hero--own`).
- Post top photos are always 16:9. `rr_focus()` sets which part shows (box beside the post).
- Byline is Regina Jaiy. Only the About and Link in bio pages say Regina Stephanie.
