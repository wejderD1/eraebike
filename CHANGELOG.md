# Changelog — Era E-Bike (`eraebike-tweaks`)

All notable production updates to the custom WordPress & WooCommerce plugin for **[eraebike.com.pl](https://eraebike.com.pl)** are documented here and tagged in Git.

## [v2.5.0] — 2026-12-31
### Added
- `includes/class-era-product-ux.php`:
  - Automatic `"Na zamówienie"` notice card (with phone CTA `500 610 137`) & catalog pill for backorder, `na-zamowienie` tagged, or on-order products.
  - Out-of-stock recovery box (`"Brak w magazynie"` + `"Zobacz dostępne rowery →"` CTA) to preserve SEO product pages without losing conversions.
  - `sanitize_file_name` filter automatically transliterating Polish diacritics and stripping Chinese/non-ASCII characters on media upload to prevent 404 broken images.
- Expanded WooCommerce brand filter dictionary with **ENGWE**, Fiido, Eleglide, Samebike, Duotts, Ridstar, Lankeleisi, Jobobike, Lovelec, Overfly, Geobike, Crussis, HIMO, and ADO.

## [v2.4.0-seo] — 2026-12-30
### Added
- `includes/class-era-seo.php`: Technical & Local SEO module integrated with Rank Math SEO.
- Restored semantic `<h1>` header on WooCommerce shop and category pages.
- Auto-generated Meta Descriptions for WooCommerce product categories missing descriptions.
- Duplicate-content protection (`noindex, follow` + stripped canonical URL) on filtered/sorted archive requests (`?era_brand`, `?orderby`, `?min_price`).
- Automatic image `alt` attribute fallback via `wp_get_attachment_image_attributes`.
- `Service` + `BikeStore` + `OfferCatalog` JSON-LD structured data on `/serwis-rowerow-i-naprawa/`.
### Fixed
- Removed `"Archiwa "` prefix from WooCommerce category SEO titles.
- Fixed typo (`baterij` → `baterii`) and enriched Service page SEO title & meta description for Radomsko local search.

## [v2.3.2] — 2026-12-30
### Fixed
- Overrode Astra's `section { max-width: 1200px }` constraint so the Service page Hero and myStromer band render true full-width edge-to-edge.
- Fixed invisible dark gray hover text (`#333`) on Max Mega Menu links over dark headers — now highlights cleanly in brand green `#8CC63F`.

## [v2.3.1] — 2026-12-30
### Fixed
- Removed Astra `.ast-container` width constraints on Service page (`page-id-2279`) content wrapper.

## [v2.3.0] — 2026-12-30
### Added
- `includes/class-era-systems-slider.php` + `assets/js/eraebike-systems-slider.js`: Autoplay + interactive `[era_systems_slider]` for homepage diagnostic systems section (Bosch, Mahle X35, ION Technology, Panasonic, Gazelle, Bafang, Yamaha).

## [v2.2.1] — 2026-12-30
### Changed
- Made `[era_service_ending]` fully self-contained (including preserved Hero with proper transparent header clearance and myStromer authorized dealer band).
- Removed inquiry form in favor of a spacious 2-column 6-card services grid + direct phone CTA (`509 372 212`).

## [v2.2.0] — 2026-12-30
### Added
- `includes/class-era-service.php` + `assets/js/eraebike-service.js`: Service page showcase featuring Hall sensor replacement, motor repair, ION/Innergy/Bosch/Bafang/Panasonic/Yamaha diagnostics, Enviolo/NuVinci calibration, 6-photo workshop gallery with fullscreen Lightbox, brand logos, and parts shortcut strip.

## [v2.1.0] — 2026-12-30
### Added
- Dynamic replacement of legacy WooCommerce sidebar `"Przydatne linki"` widget (`nav_menu-7`) with a local partner card for **Sezonowy Ogród Radomsko** (`sezonowy-ogrod.pl`).

## [v2.0.0-nordic] — 2026-12-30
### Changed
- Rolled out unified **Jasny Nordic (`#f2f6ef` + `#ffffff`) + Brand Green (`#8CC63F`) + Deep Forest (`#0C1406`)** theme layer across WooCommerce catalog, sidebar widgets, product cards, single product tabs, pagination, cart, and checkout while preserving `.era-shop-toolbar` and Astra typography.
- Set `[era_news_slider]` default theme to `light` (Jasny Nordic) and disabled the temporary admin preview bar by default.

## [v1.5.0-baseline] — 2026-12-30
### Added
- Initial versioned baseline of `eraebike-tweaks`:
  - Hybrid WooCommerce brand filter & sorting toolbar above product grids (`pre_get_posts` + `posts_where` with `$wpdb->prepare()`).
  - Custom Post Type `era_news` ("Nowości E-Bike"), SEO/card Meta Box, 10 curated Polish e-bike guides, interactive 3-card slider (`[era_news_slider]`) with topic tabs and modal viewer.
  - Widened `1440px` WooCommerce container, clipped price-filter fix (`14000 zł`), 4 product Trust Badges, custom 3-column dark footer, sticky mobile quick-call bar, and `wp_generator` removal.
