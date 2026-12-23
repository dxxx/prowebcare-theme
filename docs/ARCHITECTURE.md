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

## Data, security

The theme stores nothing, has no options, no forms and no remote calls. `Update URI: false` stops WordPress.org from ever offering another theme as its update.
