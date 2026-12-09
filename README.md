# About Business Bookkeeping: WordPress theme

The rebrand preview (`../*.html`) as a real, standalone WordPress theme: `abb-rebrand/`.

- **Tailwind compiled to one CSS file** (no CDN script). **GSAP + ScrollTrigger bundled locally** and loaded the way [gsap.com/resources/Wordpress](https://gsap.com/resources/Wordpress) describes (`wp_enqueue_script`, footer, handles `gsap-js` and `gsap-st`, our scripts depend on them). The homepage scroll story is one real GSAP timeline scrubbed by ScrollTrigger, and section headings fade in with GSAP. Reduced-motion visitors get no animation (`gsap.matchMedia()`).
- **Real blog, guides and posts:** `/blog/` lists real posts with topic chips, search and crawlable pages. Guides are posts in the `guide` category (how the live site already stores them). One `single.php` handles both layouts, with an auto "In this article" list.
- **Forms work:** contact enquiry, Clarity Check report request and newsletter all save to **Enquiries** in the WordPress admin, email the team, and confirm to the sender. Newsletter subscribes to the Mailchimp for WP audience.
- **Reviews** still come only from Google: the Trustindex shortcode is rendered in a hidden holder and `reviews.js` reads it. Nothing is hardcoded.
- **SEO:** each templated page keeps the title, description and schema written in the preview. No noindex anywhere (except Lauren's story, see below).

## Install

1. **Back up first** (Backuply or All-in-One WP Migration are already installed). Try it on a staging copy if you can.
2. Appearance > Themes > Add New > Upload `abb-rebrand.zip` > **Activate**.
3. Create the new pages below (title as shown, slug exact, parent where listed). Existing pages with the same slug pick up their template by themselves.
4. LiteSpeed Cache > Purge All. Rank Math > Sitemap: check the new pages are included.
5. Settings > Reading: keep "Your homepage displays: a static page" with Home. (`front-page.php` is used either way.)

## Which page uses which template

A template applies automatically to the page whose **slug** matches. You can also pick it under Page Attributes > Template.

| Slug (URL) | Template file | Status on the live site today |
|---|---|---|
| `/` (front page) | `front-page.php` | exists (Home) |
| `/what-we-do-differently/` | `page-what-we-do-differently.php` | **new** |
| `/clarity-check/` | `page-clarity-check.php` | **new** (`/diagnostic-quiz/` redirects here once it exists) |
| `/services/` | `page-services.php` | exists |
| `/services/registered-bas-agents/` | `page-registered-bas-agents.php` | exists |
| `/services/payroll-services/` | `page-payroll-services.php` | exists |
| `/services/remote-bookkeeping-services/` | `page-remote-bookkeeping-services.php` | exists |
| `/services/rescue-bookkeeping-services/` | `page-rescue-bookkeeping-services.php` | exists |
| `/services/start-up-business-training/` | `page-start-up-business-training.php` | exists |
| `/our-practice/` | `page-our-practice.php` | exists |
| `/accountants/` | `page-accountants.php` | **new** |
| `/software/` | `page-software.php` | **new** |
| `/client-stories/` | `page-client-stories.php` | **new** |
| `/client-stories/lauren-parry/` | `page-lauren-parry.php` | **new**, noindex until approved |
| `/contact-us/` | `page-contact-us.php` | exists |
| `/resources/` | `page-resources.php` | exists (Content Hub) |
| `/blog/` | `page-blog.php` | exists |
| `/guide/` | `page-guide.php` | **new** |
| `/knowledgebase/` | `page-knowledgebase.php` | exists |
| any post | `single.php` | posts in category `guide` get the guide layout |
| any other page | `page.php` | plain content from the editor |

The page text for the designed pages lives in the template files (that is how the preview was written). To change wording, edit the template, or ask for it to be made editable.

## Switches (wp-config.php)

```php
define( 'ABB_NOINDEX_CASE_STUDY', false ); // once Lauren has approved her story
define( 'ABB_NOTIFY_EMAIL', 'hello@aboutbusinessbooks.com.au' ); // who gets enquiries
```
Mailchimp audience: uses the default Mailchimp for WP form's audience; override with `add_filter( 'abb_mailchimp_list_id', fn() => 'LISTID' );`.

## Future scroll animations (use GSAP, not hand-written JavaScript)

House rule: any new scroll or motion effect is built with GSAP, never with `scroll` listeners or `requestAnimationFrame` loops.

1. **Simple reveal, no code:** add `data-gsap` to an element in a template.
   `<div data-gsap="fade-up">`  or  `<ul data-gsap="stagger" data-gsap-stagger="0.12">` (animates the children one by one).
   Kinds: `fade-up`, `fade-in`, `fade-left`, `fade-right`, `scale-in`, `stagger`. Options: `data-gsap-delay`, `data-gsap-duration`, `data-gsap-start`. Handled by `assets/js/theme.js`.
2. **Anything bigger** (pinned sections, scrubbed timelines, counters): write a GSAP timeline in `assets/js/pages/<page-slug>.js`, the way the homepage hero does (see `tools/hero_gsap.js`). That file is loaded only on that page and already depends on GSAP.
3. Wrap it in `gsap.matchMedia()` with `(prefers-reduced-motion: no-preference)`, so people who ask for less motion are skipped. Call `ScrollTrigger.refresh()` if you change page height after load.
4. Another GSAP plugin (for example ScrollToPlugin): copy its file from `node_modules/gsap/dist/` into `assets/js/vendor/` and enqueue it in `inc/enqueue.php` with `gsap-js` as its dependency.

Docs: [GSAP in WordPress](https://gsap.com/resources/Wordpress), [ScrollTrigger](https://gsap.com/docs/v3/Plugins/ScrollTrigger), [ScrollTrigger mistakes](https://gsap.com/resources/st-mistakes), [avoiding FOUC](https://gsap.com/resources/fouc).

## Testing locally with Docker

```powershell
docker compose -f tools/docker-compose.yml up -d
$env:MSYS_NO_PATHCONV=1; sh tools/docker-setup.sh   # installs WordPress, activates the theme, creates the pages and test posts
```
Open http://localhost:8088 (admin login admin / admin, local only). `docker compose -f tools/docker-compose.yml down -v` removes it.

## Rebuilding from the preview

The theme is generated, so a change in the preview can be carried over:

```powershell
cd wordpress-theme
npm install
python tools/convert.py && python tools/postprocess.py   # HTML -> PHP templates and JS
npm run css                                              # Tailwind -> abb-rebrand/assets/css/tailwind.css
node tools/lint-php.js                                   # PHP syntax check (no PHP needed)
python tools/harness.py front-page                       # static copy for a quick look (serve this folder)
```
Hand-written, never overwritten by the converter: `functions.php`, `inc/`, `header.php`, `footer.php`, `single.php`, `page-blog.php`, `page-guide.php`, `page.php`, `404.php`, `parts/card-post.php`, `parts/hub-nav.php`, `assets/js/theme.js`.

## Not done / check after install

- **Tested in a local WordPress** (Docker, PHP 8.3, WP_DEBUG on): every template loads with no PHP errors, the forms save and respond, and the GSAP hero was checked at four scroll positions. It has not been tested on the live host, with Elementor, LiteSpeed, Rank Math or Trustindex. Install on staging first and click through every page and form. Email sending was not tested (the local site has no mail server).
- **About 25 other live pages** (location pages, tradies, BAS Lodgement Sydney, Xero, QuickBooks, Dext and so on) were never redesigned. They will render through `page.php`. Elementor pages should still display, but check them: the Tailwind reset can shift spacing.
- Blocksy Companion will show a notice because Blocksy is no longer the active theme. Elementor Pro theme builder headers and footers stop applying.
- The navigation menus are written into the theme, not Appearance > Menus.
- The homepage "Latest articles" carousel on `/blog/` is now a single "Latest article" feature card.
- Turnstile (spam check) from the old WPForms form is not included. A honeypot and a per-IP limit are. Add Turnstile if spam shows up.
- Rank Math is told to use the preview's title, description and schema on the templated pages. Posts and everything else stay under Rank Math.
- Enquiry email subject keeps the existing "New website enquiry - First name - Business name" format so inbox filters still work.
