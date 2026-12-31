# Regina's Reel

The WordPress theme for [reginasreel.com](https://reginasreel.com). Classic PHP, no build step, no required plugins.

## Putting it on the blog

1. **Back up first.** UpdraftPlus > Backup Now, with the database and files both ticked. Wait for it to finish.
2. Install **WP Pusher** (wppusher.com) and activate it. The repo is public, so it does not need a GitHub token to install.
3. WP Pusher > Install Theme. Repository: `rsjaiy-crypto/reginasreel`. Branch: `main`. Leave "Push-to-Deploy" off for now.
4. Appearance > Themes > Regina's Reel > **Live Preview**. The map page only exists after switching on, so it won't open in the preview.
5. Happy? Press **Activate**. Then clear the cache: Performance > Purge All Caches (W3 Total Cache). To go back, activate Astra again. Posts, pages and photos are not touched either way.

## Getting a new version

WP Pusher > Themes > Regina's Reel > Update theme, then Performance > Purge All Caches.

## Changing things without code

| To change | Go to |
| --- | --- |
| Playing, Reading, Dreaming, link in bio, About wording, photos | The Reel > Settings |
| Countries on the map | The Reel > Countries |
| Contact messages and sign-ups | The Reel > Messages |
| The photo on a destination card | Posts > Categories > the place > Destination photo |
| Which destinations show | The Reel > Settings > Destination cards |
| Affiliate line, tick lists, Pinterest button on a post | The "Regina's Reel" box beside the post |

A place without its own card or photo shows the "Coming Soon" card with its name underneath. A place appears on Destinations when its slug is in the settings list and the category exists. London is already in the list, so it appears once there is a category with the slug `london` under Europe > United Kingdom.

## After switching on

- Add the Klaviyo public ID and the list ID for The BTS Reel List. Until then sign-ups are kept in Messages.
- Paste the Stay22 and Travelpayouts code into The Reel > Settings.
- The map starts with Steph's 27 countries. Add photos and moments in The Reel > Countries.
- Map data is from Natural Earth (public domain). Fonts are under the SIL Open Font Licence.
