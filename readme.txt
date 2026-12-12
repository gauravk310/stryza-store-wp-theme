=== GStore ===
Contributors: gmetidotcom
Tags: e-commerce, custom-logo, custom-menu, custom-colors, featured-images, translation-ready, two-columns, left-sidebar
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.5
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Marketplace-style theme for WooCommerce stores.

== Description ==

GStore is a WordPress theme for marketplace-style WooCommerce stores.

* Header with category search, account, orders, cart and language switcher.
* Side category menu with subcategories and help links.
* Shop sidebar with the product categories and a widget area for extra filters.
* Even product cards and a product page with an optional perks box (for example shipping, returns or payment).
* Every store text can be edited in Appearance › Store texts; leave a field empty to hide that element. Payment icons, shipping and payment texts and the contact email are empty until you fill them in.
* Colors and footer logo in Appearance › Customize › GStore.
* Works with Elementor Header & Footer Builder, TranslatePress and YITH WooCommerce Wishlist. The theme works without them.
* Recommended: the free GStore Tools plugin (https://wordpress.org/plugins/gstore-shortcodes/) adds live search suggestions (photo and price), shop filters by price, attributes, rating, stock and sale with real counts, home page blocks (categories, tiles and product rows) and header pieces for Elementor. The theme works without it.
* Written in English with a Spanish translation included, translation-ready, with the Inter typeface included (no requests to Google Fonts).

== Installation ==

1. In your admin panel, go to Appearance › Themes and click Add New Theme.
2. Search for GStore, click Install and then Activate.
3. Install WooCommerce (the dashboard notice gives you the link).
4. Change the texts in Appearance › Store texts and the colors in Appearance › Customize › GStore.

== Frequently Asked Questions ==

= Do I need WooCommerce? =

For the store, yes. Without WooCommerce the theme still works as a normal theme (pages and blog), and a notice reminds you to install it.

= Which plugin is recommended? =

GStore Tools, from the same author (https://wordpress.org/plugins/gstore-shortcodes/): it adds the live search suggestions, the shop filters with real counts and the home page blocks. The theme works without it, but the store is more complete with it. Appearance › Store texts shows whether it is active, with a button to install or activate it.

= Which plugins are optional? =

Elementor Header & Footer Builder (to design the header and footer), TranslatePress (second language) and YITH WooCommerce Wishlist (wish list). The theme works without them.

= Can I translate it? =

Yes. The theme is written in English, it includes a Spanish translation and the languages/gstore.pot template, and every store text can be changed from the panel.

= Does the theme collect any data? =

No. The theme does not connect to any external service and does not collect data about your store or your customers.

== Changelog ==

= 1.1.5 =
* Appearance › Store texts shows a "Recommended plugin" box with the GStore Tools status and a button to install or activate it.
* The description, the readme and the FAQ link to GStore Tools on WordPress.org.

= 1.1.4 =
* GStore Tools is shown as the recommended plugin (live search, shop filters and home page blocks) in the dashboard notice, the description and the FAQ.

= 1.1.3 =
* Post and page content now contains floated images (clearing floats).
* Very long words in titles, breadcrumbs and content wrap instead of overflowing.
* Preformatted text scrolls inside its box on small screens.
* Product review form fields match the comment form.
* Theme URI added.
* Store texts page: uses the edit_theme_options capability (also when saving).
* The default texts of the "Second language" section can be translated.
* Removed the unused "Homepage blocks" texts and the styles of the old homepage sections.
* Price range texts no longer use sprintf(): a "%" sign in these fields can no longer break the shop page.
* The contact email is shown only when it is filled in; the administrator email is never used.
* Payment icons are unchecked by default, and the shipping, payment and footer trust texts are empty until you set them.
* Comments are also shown on pages.
* Live search, the shop filters (price, attributes, rating, stock and sale, with their counts) and the TranslatePress lookups for the live search moved to the GStore Tools plugin (1.1.0). Without the plugin, the search form is a normal WordPress search and the shop sidebar shows the categories and the "Shop: extra filters" widget area.
* Searches are limited to products only when the form sends post_type=product, so posts and pages can be found again.
* Source texts are now in English, with a Spanish (es_ES) translation included. The theme no longer loads the English translation for every English locale.
* The readme recommends the GStore Tools plugin.
* Translator comments are in English.
* New screenshot: the shop page as the theme shows it (the old one showed homepage sections that the theme no longer builds).

= 1.1.2 =
* The theme no longer clears the caches of caching plugins when store texts are saved.
* Tags header added to readme.txt.

= 1.1.1 =
* Live search works on servers without the mbstring extension.
* Side menu: keyboard focus moves into the menu when it opens, stays inside it and returns to the button when it closes; aria-expanded and aria-hidden are updated.
* License tag written as GPL-2.0-or-later.

= 1.1.0 =
* First version on WordPress.org: updates now come from WordPress.org.
* Shortcodes moved to the optional GStore Tools plugin.
* Block editor: editor styles, wide and full width, "Pill" button and "Card" group styles, and an offer banner pattern.
* Custom header image and custom background color (Appearance › Customize), and tags at the end of posts.

= 1.0.3 =
* Security review: protected templates, sturdier live search and encoded filter links.

= 1.0.2 =
* Inter typeface included (no Google Fonts) and full English translation.

= 1.0.1 =
* Fix: on product cards, if "Add to cart" and "Save" don't fit on one row, "Save" moves below and the text is no longer cut off (especially on mobile).

= 1.0.0 =
* First release.

== Copyright ==

GStore WordPress Theme, Copyright 2026 GMETI.
GStore is distributed under the terms of the GNU GPL, version 2 or later.

== Resources ==

* Inter typeface, Copyright 2020 The Inter Project Authors (https://github.com/rsms/inter). License: SIL Open Font License 1.1 (assets/fonts/OFL.txt).
* Payment icons from Font Awesome Free (https://fontawesome.com). License: CC BY 4.0 (https://creativecommons.org/licenses/by/4.0/).
* Screenshot: product images are emoji from Noto Color Emoji by Google (https://github.com/googlefonts/noto-emoji). License: SIL Open Font License 1.1 (https://openfontlicense.org). Text in Inter (see above); interface icons are part of the theme.