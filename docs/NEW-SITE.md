# Setting up a new site

> One file holds a site's details, `site.php`. This page is the order of work and the checks before launch.

## Steps

1. **Make the child theme.** `bash bin/new-site.sh acme-site "Acme"` writes `dist/acme-site.zip`. Use a name with a dash that no theme on WordPress.org has.
2. **Fill in `site.php`.** Name, contact details, accent colour, fonts, switches. Until the accent colour is set, nothing changes on the site.
3. **Add the fonts.** Put `.woff2` files in `assets/fonts/` and declare them in the child's `theme.json`. WordPress prints the rest, and Elementor lists them under "Site fonts". A site with its own fonts no longer loads Google Fonts.

   ```json
   {
     "version": 3,
     "settings": { "typography": { "fontFamilies": [ {
       "name": "Inter", "slug": "inter", "fontFamily": "Inter, Arial, sans-serif",
       "fontFace": [ { "fontFamily": "Inter", "fontWeight": "400 700", "src": [ "file:./assets/fonts/inter.woff2" ] } ]
     } ] } }
   }
   ```
4. **Pack and install.** Run the command of step 1 again: it packs your changes into the zip. Upload `prowebcare.zip` and the site's zip, activate the child.
5. **Copy colours, fonts and width to Elementor.** `wp prowebcare kit` shows the changes, `wp prowebcare kit --apply` writes them. Colours left empty in `site.php` are written as the theme's defaults, and the width is `wideSize` from `theme.json`. The first old version is kept in the post meta `_prowebcare_kit_backup`. Do this before building pages, not on a site someone already styled by hand.
6. **Look at the emails.** `wp prowebcare email-preview /tmp/mails` saves samples. Nothing is sent.

## Switches in `site.php`

| Switch | Start | What it does |
|---|---|---|
| `login` | on | login screen in the site's look |
| `email` | on | one layout for form, password and alert emails; emails with their own layout stay as they are |
| `forms` | on | Fluent Forms in the site's colours, 16px fields so phones do not zoom |
| `article` | on | spacing, tables and quotes in blog articles |
| `loading` | on | shimmering placeholders in the exact place of pictures, maps and embedded videos until they arrive |
| `call_bar` | off | call, WhatsApp and book buttons at the bottom of phones, not in cart and checkout |
| `external_links` | off | links to other websites open in a new tab |
| `lead_event` | off | counts `form_submit_lead`, `phone_click` and `whatsapp_click` in the analytics already on the page |

For a box that another service fills later (reviews, a calendar), give the empty element it fills the class: `<div id="reviews" class="prowebcare-slot"></div>`. Nothing may be inside, not even a space; the script goes after it. It shimmers while empty, for at most 10 seconds after the page has loaded. Set its height with `--slot-height`.

## Where everything else belongs

| Job | Place | Why |
|---|---|---|
| Titles, descriptions, schema, sitemap, redirects, `robots.txt`, `llms.txt`, cookie bar, analytics | SEO plugin | one tool per job, no duplicates |
| Shop rules, prices, custom post types, shortcodes, business logic | a small plugin for the site | must survive a change of theme |
| Security headers, HTTPS, caching | server | also covers files WordPress never sees |
| Backups, mail delivery, forms | their own plugins | |

## Before launch

- [ ] `Version` in the child's `style.css` went up with every CSS change. Until it does, browsers and Cloudflare keep serving the old file.
- [ ] Emails from the site's own plugins were looked at too: a plugin that adds its own heading shows the name twice.
- [ ] One H1 and one `<main>` on every page type, and the skip link shows on the first Tab press.
- [ ] No request to `fonts.googleapis.com`.
- [ ] Every picture has a width and a height. The logo is not lazy loaded. The main picture on top is an image, not a CSS background.
- [ ] No icon fonts that show words while loading. Use SVG.
- [ ] Phone, address and opening hours are the same on every page, in the emails and in the schema.
- [ ] The privacy page says what the cookie bar really does. Analytics start only as it promises.
- [ ] One analytics tag of each kind, and one event per sent form.
- [ ] The same form is not printed twice on a page.
- [ ] Name, email and phone fields have autocomplete set in Fluent Forms.
- [ ] A copy of the site sends no email, is hidden from search and has no analytics. Undo all three at launch.
- [ ] After moving servers, the old copy is stopped and saved logins point to the new server.
