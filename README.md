# Era E-Bike — Commercial E-Commerce Store, Service Portal & Custom WordPress Plugin

[![Live Site](https://img.shields.io/badge/Live%20Production-eraebike.com.pl-8CC63F?style=for-the-badge&logo=googlechrome&logoColor=white)](https://eraebike.com.pl)
[![Version](https://img.shields.io/badge/Plugin-v2.5.0-0c1406?style=for-the-badge)](CHANGELOG.md)
[![PHP 8](https://img.shields.io/badge/PHP%208-777BB4?style=for-the-badge&logo=php&logoColor=white)](wp-plugin/eraebike-tweaks/eraebike-tweaks.php)
[![WordPress](https://img.shields.io/badge/WordPress-21759B?style=for-the-badge&logo=wordpress&logoColor=white)](https://wordpress.org)
[![WooCommerce](https://img.shields.io/badge/WooCommerce-96588A?style=for-the-badge&logo=woocommerce&logoColor=white)](https://woocommerce.com)
[![Vanilla JS](https://img.shields.io/badge/Vanilla%20JS-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)](wp-plugin/eraebike-tweaks/assets/js/)

> **Live production website:** **[https://eraebike.com.pl](https://eraebike.com.pl)**  
> **Author & Developer:** [Yurii Hnatiuk](https://github.com/wejderD1) · [LinkedIn](https://linkedin.com/in/yurii-hnatiuk)  
> **Role:** End-to-End Web Developer (WooCommerce architecture, custom PHP 8 / Vanilla JS / CSS plugin engineering, technical SEO, performance optimization & production deployment)

---

## Project Overview

**Era E-Bike** is a live commercial e-commerce store and electric bicycle service platform built for a specialist retailer and repair center in Poland (**Radomsko**). The platform combines online sales of new and imported European e-bikes (Batavus, Gazelle, Koga, Sparta, Giant, Stromer, Riese & Müller, Flyer, KTM), a multi-level spare parts catalog, and a dedicated technical service portal for drive diagnostics (**Bosch, ION, Gazelle Innergy, Bafang, Panasonic, Yamaha, Shimano, Mahle**), motor repair, Hall sensor replacement, Enviolo/NuVinci calibration, and battery regeneration.

This repository contains the **production custom WordPress plugin (`wp-plugin/eraebike-tweaks/`, v2.4.0)**, custom CSS architecture, semantic versioning history ([CHANGELOG.md](CHANGELOG.md)), and live case-study documentation.

<details>
<summary><strong>🇵🇱 Opis projektu po polsku (kliknij, aby rozwinąć)</strong></summary>

**Era E-Bike ([eraebike.com.pl](https://eraebike.com.pl))** to wdrożony produkcyjnie, komercyjny sklep internetowy e-commerce oraz platforma usług serwisowych w Radomsku.

Zbudowałem sklep od podstaw na **WordPress + WooCommerce** oraz stworzyłem **autorską, modularną wtyczkę produkcyjną `eraebike-tweaks` (PHP 8 + Vanilla JS + CSS)**, która bez modyfikowania rdzenia motywu wdraża m.in.:
- inteligentny **filtr marek rowerów i pasek sortowania** nad siatką produktów (z bezpiecznym filtrowaniem zapytań SQL przez `$wpdb->prepare()`),
- **Custom Post Type `Nowości E-Bike`** z własnym Meta Boxem (metatagi SEO, tagi, czas czytania), 10 artykułami eksperckimi oraz interaktywnym slajderem 3-kartowym z zakładkami tematycznymi i modalem,
- **moduł strony serwisu** z galerią zdjęć z warsztatu i pełnoekranowym Lightboxem,
- **slajder diagnostyki systemów e-bike** (autoplay, pauza na hover, swipe na mobile),
- **moduł technicznego i lokalnego SEO** (integracja z filtrami Rank Math, semantyczne `<h1>` na kategoriach, `canonical` + `noindex` dla parametrów filtrów, fallback `alt` obrazków i JSON-LD `Service` + `OfferCatalog`),
- spójną warstwę wizualną **Jasny Nordic + firmowa zieleń marki (`#8CC63F`)**, Trust Badges, 3-kolumnową stopkę oraz mobilny pasek szybkiego kontaktu.

</details>

---

## Custom Production Plugin Architecture (`wp-plugin/eraebike-tweaks/`)

Instead of relying on heavy third-party plugins or editing parent theme files, core store enhancements are encapsulated in a clean, versioned, zero-jQuery WordPress plugin:

| Module | Path | Key Engineering Highlights |
| --- | --- | --- |
| **Core & WooCommerce Engine** | [`eraebike-tweaks.php`](wp-plugin/eraebike-tweaks/eraebike-tweaks.php) | Server-side WooCommerce brand filter (`pre_get_posts` + `posts_where` with `$wpdb->prepare()` and whitelisted brand slugs), unified shop toolbar (brand pills + sorting preserving query params), product Trust Badges, custom 3-column footer via `astra_footer`, dynamic sidebar widget replacement (`widget_display_callback`), sticky mobile call bar. |
| **E-Bike News CPT & Slider** | [`includes/class-era-news.php`](wp-plugin/eraebike-tweaks/includes/class-era-news.php) | Custom Post Type (`era_news`) with WP Admin menu, custom columns, Meta Box (nonce + `current_user_can` + sanitization), idempotent seeding of 10 Polish e-bike guides, `[era_news_slider]` shortcode with topic tabs, SVG topic icons & accessible modal viewer. |
| **Service Portal & Lightbox** | [`includes/class-era-service.php`](wp-plugin/eraebike-tweaks/includes/class-era-service.php) | Full-bleed `[era_service_ending]` page layout preserving authorized myStromer section, 6-card service scope (Hall sensors, motors, ION/Innergy/Bosch/Bafang/Panasonic/Yamaha, Enviolo/NuVinci), 6-photo workshop gallery with fullscreen Lightbox & brand logo grid. |
| **Diagnostic Systems Slider** | [`includes/class-era-systems-slider.php`](wp-plugin/eraebike-tweaks/includes/class-era-systems-slider.php) | `[era_systems_slider]` autoplay carousel (4.5s interval, hover pause, touch swipe, responsive 3/2/1 columns, `prefers-reduced-motion` support). |
| **Technical & Local SEO** | [`includes/class-era-seo.php`](wp-plugin/eraebike-tweaks/includes/class-era-seo.php) | Rank Math filter integration (`title`, `description`, `robots`, `canonical`), automatic category `<h1>` & meta descriptions, duplicate-content prevention (`noindex, follow` + canonical cleanup on filtered URLs), automatic image `alt` fallback, `BikeStore` + `Service` + `OfferCatalog` JSON-LD schema. |
| **Product Availability UX & Media Sanitizer** | [`includes/class-era-product-ux.php`](wp-plugin/eraebike-tweaks/includes/class-era-product-ux.php) | Automatic `"Na zamówienie"` callout & badge, out-of-stock recovery box preserving SEO URLs, and ASCII upload filename sanitizer (`sanitize_file_name`) preventing non-ASCII/Chinese 404 image errors. |
| **Zero-Dependency Vanilla JS** | [`assets/js/`](wp-plugin/eraebike-tweaks/assets/js/) | `eraebike-slider.js`, `eraebike-service.js`, `eraebike-systems-slider.js` — pure ES5/ES6 Vanilla JS, DOM-ready safe for LiteSpeed Cache JS deferral, modal/lightbox `document.body` teleportation. |
| **Jasny Nordic Design Layer** | [`assets/css/eraebike-tweaks.css`](wp-plugin/eraebike-tweaks/assets/css/eraebike-tweaks.css) | Scoped CSS custom properties (`#f2f6ef`, `#ffffff`, `#0c1406`, `#8cc63f`), widened `1440px` WooCommerce container, responsive grids, high-contrast navigation fixes. |

---

## Screenshots

### Desktop — Homepage & Hero
![Era E-Bike Homepage](screenshots/home-desktop.png)

### E-Commerce Catalog & Filtering
![Era E-Bike Shop Catalog](screenshots/shop-catalog.png)

### E-Bike Service & Diagnostics Page
![Era E-Bike Service Page](screenshots/service-page.png)

### Mobile Responsive Design (RWD)
<p align="center">
  <img src="screenshots/home-mobile.png" alt="Era E-Bike Mobile View" width="320" />
</p>

---

## Tech Stack

| Layer | Technologies & Tools |
| --- | --- |
| **Custom Engineering** | PHP 8 (OOP WordPress Plugin, CPT, Meta Boxes, WP_Query/SQL filters, Shortcodes), Vanilla JS, CSS3 |
| **Core Platform** | WordPress, WooCommerce, Astra, Spectra (Gutenberg) |
| **Payments & Logistics** | Przelewy24 (BLIK / Bank Transfers / Cards), BNP Paribas 10×0% Installments, InPost Paczkomaty / Courier |
| **SEO & Analytics** | Rank Math SEO + Custom SEO Module (JSON-LD `Service`/`BikeStore`, Canonical/Noindex rules), Google Site Kit (GA4), Google Listings & Ads |
| **Performance & Security** | LiteSpeed Cache, WebP/AVIF Converter, `.htaccess` security hardening (`xmlrpc.php` block, HTTP security headers, `Options -Indexes`), Sucuri Scanner, WPS Hide Login |

---

## Repository Structure & Versioning

All releases are tracked using Semantic Versioning Git tags (`v1.5.0-baseline` → `v2.4.0-seo`). See [CHANGELOG.md](CHANGELOG.md) for the full release log.

```text
eraebike/
├── README.md                                  # Commercial project documentation & architecture
├── CHANGELOG.md                               # Semantic version release history (v1.5.0 – v2.4.0)
├── wp-plugin/eraebike-tweaks/                 # Production custom WordPress plugin (PHP 8 + JS + CSS)
│   ├── eraebike-tweaks.php
│   ├── includes/
│   │   ├── class-era-news.php                 # CPT "Nowości E-Bike", Meta Box, 10 guides & 3-card slider
│   │   ├── class-era-service.php              # Service portal, gallery & Lightbox
│   │   ├── class-era-systems-slider.php       # Diagnostic systems autoplay carousel
│   │   └── class-era-seo.php                  # Rank Math integration, category H1, canonical & JSON-LD
│   └── assets/
│       ├── css/eraebike-tweaks.css            # Jasny Nordic + #8CC63F theme layer
│       └── js/
│           ├── eraebike-slider.js
│           ├── eraebike-service.js
│           └── eraebike-systems-slider.js
├── styles/
│   └── custom-theme-overrides.css             # Production Customizer CSS overrides
└── screenshots/
    ├── home-desktop.png
    ├── shop-catalog.png
    ├── service-page.png
    └── home-mobile.png
```

---

## Source Code Confidentiality Note

Because **Era E-Bike** is an active commercial client store, WordPress core, database dumps, `wp-config.php`, customer records, and commercial third-party plugins are kept private. This repository publishes the **custom PHP/JS/CSS plugin source code authored for production** along with architecture and release documentation.

---

## Contact

- **Developer:** Yurii Hnatiuk — Web Developer (Full-Stack / Frontend / WordPress & WooCommerce)
- **GitHub:** [github.com/wejderD1](https://github.com/wejderD1)
- **LinkedIn:** [linkedin.com/in/yurii-hnatiuk](https://linkedin.com/in/yurii-hnatiuk)
- **Email:** wejderd1@gmail.com
