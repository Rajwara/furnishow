# Furnishow

A clean custom WordPress theme, ready for WooCommerce. No build step.

Requires WordPress 6.6+ and PHP 7.4+.

## Install

Put this repository in `wp-content/themes/furnishow`, then activate **Furnishow** in Appearance > Themes.
Assign menus to the Primary and Footer locations, and set the logo in Appearance > Customize.

## Structure

| Path | Purpose |
| --- | --- |
| `theme.json` | Design tokens: colours, fonts, sizes, spacing, layout widths |
| `assets/css/main.css` | Front-end styles, built on the tokens |
| `assets/js/main.js` | Mobile menu |
| `inc/setup.php` | Theme supports, menus, widget area |
| `inc/enqueue.php` | Loads CSS and JS |
| `inc/template-tags.php` | Output helpers |
| `inc/woocommerce.php` | Shop integration, loaded only with WooCommerce active |
| `index.php` | Blog, archives and search results |
| `singular.php` | Posts and pages |
| `template-parts/` | Reusable markup |
