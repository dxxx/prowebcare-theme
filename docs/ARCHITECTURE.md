# ProWebCare theme: architecture

> A classic WordPress theme with one seam for page builders. Elementor plugs into it now, native block templates later.

## Research

- **Scope:** one owned base theme for client sites built with Elementor, light, safe to update, and able to grow into native blocks without a second theme.
- **Limits:** must work with Elementor free and Pro, with and without WooCommerce, and under a child theme.

| Option | For | Against | Verdict |
|---|---|---|---|
| Rename an existing bare theme (Skelementor) | fastest | someone else's code; prints a second H1 on Elementor pages; its CSS is not loaded under a child theme; no sidebar handling for WooCommerce | rejected |
| Hello Elementor plus child | maintained by Elementor | not ours; settings, modules and scripts we do not use | rejected |
| Block theme now | native future | Elementor Theme Builder is made for classic templates; every site would need rework | later, step by step |
| **New classic theme with a builder seam** | ours, small, Elementor works fully, blocks can be added as one more adapter | we maintain it | **chosen** |

## How it works

```
index.php / header.php / footer.php
        |  prowebcare_location( area, part )
        v
filter prowebcare_render_location  --->  inc/builders/elementor.php   (now)
        |                          --->  inc/builders/blocks.php      (planned)
        |  nobody drew it
        v
template-parts/<part>.php
```

- Templates never name a builder. An adapter answers two questions: did you draw this area, and did you build this content.
- An adapter loads only while its plugin is active.
- **One H1:** content made with a builder brings its own H1, so the theme prints none there.
- **CSS:** looks are in `@layer prowebcare`, so any unlayered CSS beats them. Page width rules are outside the layer, because WordPress resets figure margins in unlayered CSS and would push images off centre.
- **Sizes:** content and wide width are set once, in `theme.json`. The stylesheet reads them from there.
- **Skip link:** its target is an empty element after the header, so it also works on Elementor full-width pages.

## One settings file per site (1.1)

Researched in the code of recent client rebuilds: each had its own copy of the same login, email, font, tracking and call bar code, and phone numbers typed into many files.

| Option | For | Against | Verdict |
|---|---|---|---|
| Copy the code into every child theme | easy to change per site | a fix must be repeated on every site | rejected |
| Settings page in the dashboard | clients can edit | more code, a database entry, easy to break the look | rejected |
| **Values in the child, code in the parent** | one update reaches every site; the file is in version control | needs file access | **chosen** |

- `prowebcare/inc/site.php` reads the child's `site.php` once. Missing colours are worked out from the accent, with readable text on it and a darker shade for links if the accent is too light.
- Without an accent colour every feature is off, so installing the theme never changes a site by surprise.
- A child can replace any feature stylesheet by having a file with the same path.
- **Placeholders:** pictures already come with a width and height, so the browser keeps their place. A small script in the head marks each one as it arrives; until then CSS draws the shimmer. Text is never hidden, because that would make the page slower to read and harm search ranking.
- **`<main>` on Elementor pages:** Elementor prints none, so the adapter adds it unless the page was built with its own.

## Data, security

The theme has no options page, no forms and no remote calls. The only thing it can write is Elementor's Site Settings, and only through `wp prowebcare kit --apply`. `Update URI: false` stops WordPress.org from ever offering another theme as its update.
