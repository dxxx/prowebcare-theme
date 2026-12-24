# ProWebCare theme

A small, fast WordPress base theme that stays out of the way of your page builder. Built for **Elementor** today, prepared for the **native block editor** next. By [ProWebCare](https://prowebcare.com).

- One small stylesheet and no settings page. Works as it is, with nothing to fill in.
- One file per site, `site.php`: set a name, an accent colour and fonts, and the login screen, emails, forms and articles follow.
- Placeholders that shimmer from left to right where pictures, maps and embedded videos will appear, so a page feels loaded at once and nothing jumps.
- Elementor Pro Theme Builder can draw the header, footer, single, archive and 404. If it does not, a plain accessible version is shown.
- Pages built with Elementor get no second H1 and no width limit from the theme.
- The theme's basic looks sit in a cascade layer, so Elementor, plugins and your child theme win without `!important`. A feature's stylesheet, such as `assets/css/forms.css`, is replaced by a file with the same path in the child.
- WooCommerce support loads only when WooCommerce is active.

Needs WordPress 6.6+ and PHP 7.4+.

## Install

1. Download `prowebcare.zip` and `prowebcare-child.zip` from [Releases](https://github.com/dxxx/prowebcare-theme/releases).
2. In WordPress go to **Appearance > Themes > Add New Theme > Upload Theme** and upload both.
3. Activate **ProWebCare Child**. Fill in its `site.php`. The site's own CSS goes in `style.css`, its own code in `functions.php`.

For a client site, make a renamed child first: `bash bin/new-site.sh acme-site "Acme"`. All steps and launch checks: [setting up a new site](docs/NEW-SITE.md).

## What is inside

| Path | Job |
|---|---|
| `prowebcare/index.php` | the only page template: picks the area to draw |
| `prowebcare/template-parts/` | plain header, footer, page, list and 404 |
| `prowebcare/inc/builders/` | one file per page builder |
| `screenshot.svg`, `screenshot.png` | theme image: the SVG winks on the Themes screen while the theme is active, the PNG is the still fallback |
| `prowebcare/theme.json` | content width and wide width |
| `prowebcare-child/` | starter child theme |
| `prowebcare-child/site.php` | one site's details and switches |
| `prowebcare/inc/site.php` | reads them and works out the missing colours |
| `prowebcare/inc/login.php`, `email.php`, `front.php` | login screen, emails, and what visitors get |
| `prowebcare/inc/cli.php` | `wp prowebcare kit` and `wp prowebcare email-preview` |
| `bin/new-site.sh` | makes a renamed child theme |
| `bin/build.sh` | checks the PHP and makes both zips |

## Filters

| Filter | Use |
|---|---|
| `prowebcare_render_location` | let a builder print `header`, `footer`, `single` or `archive`; return `true` when it did |
| `prowebcare_is_builder_content` | say that a post was made with a builder, so the theme adds no title and no width limit |
| `prowebcare_is_wide_content` | give a page the wide width, as the cart has |
| `prowebcare_show_comments` | show or hide the comment form; builder pages have none by default |
| `prowebcare_site` | change the values of `site.php` in code |
| `prowebcare_content_width` | maximum embed width, 1200 by default |

More: [architecture](docs/ARCHITECTURE.md), [roadmap](docs/ROADMAP.md), [plans](docs/PLANS.md).

## License

GPL-2.0-or-later, see [LICENSE](LICENSE). The license covers the code. The ProWebCare name and logo are not part of it: use your own if you publish a changed version.
