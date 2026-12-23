# Furnishow

WordPress theme for the Furnishow furniture shop. Plain PHP, CSS and JavaScript: no build step, page builder or paid plugin.

Needs WordPress 6.6+, PHP 7.4+ and, for the shop, WooCommerce.

## Install

1. Zip the theme folder as `furnishow` and upload it under **Appearance > Themes > Add New > Upload Theme**. Try it on a staging copy first.
2. Activate it, then open **Furnishow** in the admin menu and press **Use the Furnishow layouts on these pages**. The old page content is kept, and **Undo** brings the old templates back.
3. Assign your menu under **Appearance > Menus** to "Primary menu". Product categories in a dropdown open as the mega menu with a picture preview.

### Start with a fresh site

`content-plugin/` fills an empty WordPress with everything from the first site: 36 products, 13 3D models, all pictures and videos, 4 blog posts, all pages and the menu. It is not part of the theme.

1. Install WooCommerce, then this theme.
2. Zip `content-plugin` as `furnishow-content`, upload it under **Plugins > Add New** (the server must allow uploads of about 80 MB) and activate it.
3. Open **Tools > Furnishow Content** and press **Add the content**. Existing content is kept, and it is safe to run again.
4. Delete the plugin. The content stays.

## Edit content

| What | Where |
| --- | --- |
| Home 1-4, About, Contact, FAQs, Coming Soon | **Pages**, then open the page. Every section has its own fields, and can be moved or hidden. |
| Phone, WhatsApp, address, social links, footer, banners, product benefits | **Furnishow** |
| Shop page: title, text, image, best sellers, number of new arrivals | **Furnishow > Shop page** |
| Shop filters such as size or colour | Add **Attributes** to the products. Each attribute becomes a filter |
| Messages from the forms | **Furnishow > Enquiries** (also sent by email) |
| 3D model and detail tabs (Dimensions, Material...) of a product | **Products**, then open the product: box **Furnishow: 3D model and detail tabs** |
| Mega menu categories and their order | **Appearance > Menus** |
| Mega menu pictures | **Products > Categories**, then open a category: **Thumbnail** |
| Logo | **Appearance > Customize > Site Identity** |
| Blog sidebar | **Appearance > Widgets** |

## Structure

| Path | Purpose |
| --- | --- |
| `theme.json` | Colours, fonts and widths |
| `inc/section-types.php` | The fields of each section |
| `inc/page-layouts.php` | Which sections each page has, and their starting content |
| `inc/fields.php` | Shows, cleans and saves fields |
| `inc/sections.php` | Page templates and the edit screen |
| `inc/shop-page.php`, `woocommerce/archive-product.php`, `template-parts/shop/` | Shop page, categories and product search |
| `inc/product-fields.php` | 3D models and detail tabs of products |
| `template-parts/sections/` | HTML of each section, one file per type |
| `assets/css/` | `main.css` everywhere, `sections.css` for section pages, `shop.css` for WooCommerce, `shop-page.css` for the shop page |

To add a section: describe its fields in `inc/section-types.php`, add `template-parts/sections/{type}.php`, and list it in `inc/page-layouts.php`.

## Included library

`assets/js/lib/model-viewer.min.js` is Google's [model-viewer](https://github.com/google/model-viewer) 4.4.0 (Apache 2.0), with Google's Draco decoder in `draco/` for compressed models (Apache 2.0). It only loads on products with a 3D model.

## Fonts

Lato, Poppins and Montez are open source (SIL OFL). **Hatton is a commercial font**: the site owner needs a web licence for it.
