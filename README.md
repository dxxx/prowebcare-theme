# ProWebCare theme

A small, fast WordPress base theme that stays out of the way of your page builder. Built for **Elementor** today, prepared for the **native block editor** next. By [ProWebCare](https://prowebcare.com).

- One small stylesheet, no JavaScript, no settings page, nothing to configure.
- Elementor Pro Theme Builder can draw the header, footer, single, archive and 404. If it does not, a plain accessible version is shown.
- Pages built with Elementor get no second H1 and no width limit from the theme.
- The theme's looks sit in a cascade layer, so Elementor, plugins and your child theme win without `!important`.
- WooCommerce support loads only when WooCommerce is active.

Needs WordPress 6.6+ and PHP 7.4+.

## Install

1. Download `prowebcare.zip` and `prowebcare-child.zip` from [Releases](https://github.com/dxxx/prowebcare-theme/releases).
2. In WordPress go to **Appearance > Themes > Add New Theme > Upload Theme** and upload both.
3. Activate **ProWebCare Child**. Put the site's own CSS in its `style.css` and its own code in its `functions.php`.

For a client site, rename the child folder and its `Theme Name` first, so each site has its own.

## What is inside

| Path | Job |
|---|---|
| `prowebcare/index.php` | the only page template: picks the area to draw |
| `prowebcare/template-parts/` | plain header, footer, page, list and 404 |
| `prowebcare/inc/builders/` | one file per page builder |
| `screenshot.svg`, `screenshot.png` | theme image: the SVG winks on the Themes screen while the theme is active, the PNG is the still fallback |
| `prowebcare/theme.json` | content width and wide width |
| `prowebcare-child/` | starter child theme |
| `bin/build.sh` | checks the PHP and makes both zips |

## Filters

| Filter | Use |
|---|---|
| `prowebcare_render_location` | let a builder print `header`, `footer`, `single` or `archive`; return `true` when it did |
| `prowebcare_is_builder_content` | say that a post was made with a builder, so the theme adds no title and no width limit |
| `prowebcare_content_width` | maximum embed width, 1200 by default |

More: [architecture](docs/ARCHITECTURE.md), [roadmap](docs/ROADMAP.md), [plans](docs/PLANS.md).

## License

GPL-2.0-or-later, see [LICENSE](LICENSE). The license covers the code. The ProWebCare name and logo are not part of it: use your own if you publish a changed version.
