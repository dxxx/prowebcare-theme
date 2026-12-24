# ProWebCare theme: roadmap

> Goal: one owned base theme, for Elementor sites first and native block sites next.

| # | Milestone | Delivers | Status |
|---|---|---|---|
| 1 | 1.0 Elementor base | parent, child, Theme Builder areas, WooCommerce wrapper | DONE 2026-12-23 |
| 2 | 1.1 One settings file per site | `site.php`, login, emails, forms, articles, placeholders, call bar, lead events, Elementor kit command, new-site script | DONE 2026-12-23 |
| 3 | 1.1.2 First client site | child theme on one staging shop, 40 pages compared with the old theme; fixes for comments on builder pages, centred titles, cart pictures, old builder codes, fake bold, search and comment forms | STAGING DONE 2026-12-24, live switch NEXT |
| 4 | 1.2 Shop look | product grid, product, cart, checkout and account in the site's colours; needed by every shop rebuild | LATER |
| 5 | 1.3 Block editor styles | colours, fonts and spacing in `theme.json`, editor looks like the page | LATER |
| 6 | 2.0 Native block areas | `inc/builders/blocks.php`: header and footer as block template parts, switched on by the child theme | LATER |

## Not done

- Test with a real copy of Elementor Pro: the Theme Builder areas were tested with a stand-in that fires the same hooks.
- Test on WordPress 6.6 and PHP 7.4: tests ran on WordPress 7.2 with PHP 8.3.
- Mobile menu for the plain header: sites use Elementor's. A shared one with Escape and focus handling is a candidate for 1.2.
- Starter plugin for shop rules and business logic: still made per site.
- Updates from GitHub inside WordPress: new versions are uploaded by hand for now.
- Translations: all text is translatable, no language files yet.
