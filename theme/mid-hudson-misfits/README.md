# Mid-Hudson Misfits block theme

Standalone block theme (no parent). Tokens come from the Foundations frame in the Mid-Hudson Misfits Figma file.

## Where things live
- `theme.json`: palette, type, spacing, shadows, button and link styles
- `styles/blocks/`: block style variations (Card, Scoreboard, Sticker, Tag)
- `patterns/`: hero, scoreboard, bout row (sample copy)
- `templates/`, `parts/`: index, page, single, search, 404, header, footer
- `assets/fonts/`: DM Sans (SIL OFL)

## Open items
- Houndcats PB is self-hosted (`assets/fonts/houndcats-pb.woff`, from the FontBros webfont). The license file still needs saving with the league records (#10).
- Header and footer use Jazmin's wordmark (`assets/images/wordmark.webp`).
- H1 to H3 and the site title use CSS uppercase, per the design. Type the text in normal case so screen readers read ordinary words.

## Workflow
Edit on staging or locally, commit to `main`, deploy to staging first. Do not use "Deploy all changes" in HostGator without checking the database diff.

## Home page build (from Jazmin's Figma, node 492:392)

- `templates/front-page.html` stacks three patterns: `home-bout-hero`, `home-join`, `home-last-game`. Header, footer, logo and footer newsletter are template parts / patterns.
- Comic strips are the template parts `comic-strip-two-panels` and `comic-strip-three-panels`; their shapes and borders are in `assets/css/comic.css`. Swap a photo with Replace on the image block, and set its focal point under Styles.
- Layout lives in `assets/css/layout.css`. Desktop (782px and up): each section is a "stage" placed from the 1440px comp, in percentages, with type sized by container query units, so the collage scales as one piece. Mobile: the same pieces stack in one column with smaller tilts. Mobile sections below the hero are not designed yet; this is a reasoned reflow, to confirm with Jazmin.
- Colours, fonts and shadows come from `theme.json`. CSS holds geometry only.
- Components: block styles in `styles/blocks/` (shapes in `assets/css/components.css`) and patterns in the "Misfits components" category. Add each new one to `patterns/style-guide.php`.
- Placeholder copy: home page image alt text. Replace with real content.
- Next bout card and last bout recap: the `next-bout` and `last-bout` blocks in `inc/home-events.php`. They call the "Zeffy latest campaign shortcode" snippet (Code Snippets plugin), which picks the events and matches YouTube recordings; `MHM_ZEFFY_API_KEY` stays in `wp-config.php`. Keep that snippet active. With no upcoming event the whole next bout section is hidden (the group with the class `mhm-next-bout`); the pink box reads "Latest bout replay" or "Latest scrimmage replay" (without "replay" if there is no recording), and with no past event "Latest bout" over the theme photo.
- Newsletter signup is the league's Zeffy form in the footer.
- Combined calendar: the `calendar` block in `inc/calendar.php` (ICS reading in `inc/ics.php`). Feeds are set with `MHM_CALENDARS` in `wp-config.php`; the format is at the top of `inc/calendar.php`. Calendars limited to roles are only shown to those roles. It holds our own calendars only (Team Calendar page).
- League directory: the `league-directory` block in `inc/leagues.php` (Derby directory page, under Events & tickets), filtered by `assets/js/leagues.js`. Edit `mhm_leagues()` to add or change a league. Logos come from the Media Library (slug `league-logo-<key>`), not the repo.
- **External links:** links that leave the site open in a new tab and get an "opens in new tab" icon automatically (`assets/js/external-links.js`).
- The menu lives in `mhm_menu_blocks()` in `functions.php`. A page appears in the menu once published.
- Pages that bring their own header use the "Page with its own header (no title)" template.
- "Page with skater header" template: the page title is the heading and the featured image (a transparent cutout) is the skater. To have the first block sit beside the skater on wide screens, give it the CSS class `mhm-hero-intro`.
- AI opt-out: `functions.php` adds `noai, noimageai` to the robots meta and an `X-Robots-Tag` header. These are requests only; Cloudflare rules (ADR-0001) do the enforcing. Images in `assets/images` are web-sized WebP with copyright metadata embedded.
- Open for Jazmin: Cabin font in nav and footer lists, footer texture asset, full-resolution photo originals, uppercase display text.
