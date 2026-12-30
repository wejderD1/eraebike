# Era E-Bike — Commercial E-Commerce Store & E-Bike Service Platform

[![Live Site](https://img.shields.io/badge/Live%20Production-eraebike.com.pl-8CC63F?style=for-the-badge&logo=googlechrome&logoColor=white)](https://eraebike.com.pl)
[![Project Type](https://img.shields.io/badge/Type-Commercial%20Project-0c1406?style=for-the-badge)](https://eraebike.com.pl)
[![WordPress](https://img.shields.io/badge/WordPress-21759B?style=for-the-badge&logo=wordpress&logoColor=white)](https://wordpress.org)
[![WooCommerce](https://img.shields.io/badge/WooCommerce-96588A?style=for-the-badge&logo=woocommerce&logoColor=white)](https://woocommerce.com)

> **Live production website:** **[https://eraebike.com.pl](https://eraebike.com.pl)**  
> **Author & Developer:** [Yurii Hnatiuk](https://github.com/wejderD1) · [LinkedIn](https://linkedin.com/in/yurii-hnatiuk)  
> **Role:** End-to-End Web Developer (architecture, WooCommerce implementation, custom CSS styling, integrations, SEO, performance & production deployment)

---

## Project Overview

**Era E-Bike** is a live commercial e-commerce store and service platform built for an electric bicycle retailer and repair center in Poland (**Radomsko**). The platform handles online sales of new and imported e-bikes (from the Netherlands, Germany, Switzerland, and the UK), a multi-level catalog of electric bicycle spare parts and accessories, and dedicated service pages for diagnostics, repair, and battery regeneration across major drive systems (**Bosch, ION, Gazelle, Bafang, Mahle, Ananda, Panasonic, Flyer, Stromer, Shimano**).

<details>
<summary><strong>🇵🇱 Opis projektu po polsku (kliknij, aby rozwinąć)</strong></summary>

**Era E-Bike ([eraebike.com.pl](https://eraebike.com.pl))** to wdrożony produkcyjnie, komercyjny sklep internetowy e-commerce oraz strona usług serwisowych dla firmy zajmującej się sprzedażą i naprawą rowerów elektrycznych w Radomsku.

Zrealizowałem projekt kompleksowo — od struktury katalogu i wdrożenia **WordPress + WooCommerce** (motyw **Astra + Spectra** oraz autorskie style CSS), przez konfigurację płatności (**Przelewy24 / BLIK, PayPal, raty BNP Paribas**) i dostaw (**InPost Paczkomaty / Kurier**), po optymalizację wydajności (**LiteSpeed Cache + WebP**), techniczne **SEO (Rank Math)**, analitykę (**Google Site Kit / GA4**) oraz zabezpieczenia sklepu.

</details>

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

## My Role & Key Deliverables

- **E-Commerce Storefront & Catalog Architecture:**
  - Built a structured multi-level product catalog covering **New & Used E-Bikes**, **Accessories** (helmets, bags, locks, pumps, etc.), and **E-Bike & Bicycle Spare Parts** (batteries, chargers, motors, controllers, displays, cables, drivetrains, brakes, tires).
  - Configured multi-column **Mega Menu**, live **AJAX product search**, **AJAX price/attribute filtering**, product variation swatches, and promotional product labels.
- **Polish Market Payments, Logistics & Legal Compliance:**
  - Integrated **Przelewy24 (BLIK, online bank transfers, cards)** and **PayPal**, plus financing information (**BNP Paribas 0% installments**).
  - Integrated **InPost Paczkomaty** & courier shipping with conditional shipping rules and order-approval support.
  - Implemented GDPR / RODO compliance (cookie consent notice, privacy policy, store terms, complaint & withdrawal forms).
- **Service & Diagnostics Portal:**
  - Designed dedicated service pages presenting diagnostics, repair, and battery regeneration for **Bosch, ION, Gazelle, Bafang, Mahle, Ananda, Panasonic, Flyer, Stromer, and Shimano** drive systems.
- **Performance Optimization & SEO:**
  - Configured **LiteSpeed Cache** page/asset optimization and automatic **WebP image conversion** for faster load times.
  - Set up technical on-page SEO with **Rank Math SEO**, **Google Site Kit (GA4)** analytics, and **Google Listings & Ads** product feed integration.
- **Security Hardening & Maintenance:**
  - Hardened WordPress login endpoints (**WPS Hide Login**), configured security scanning (**Sucuri Scanner**), and set up automated backups (**UpdraftPlus**).
- **Custom UI Styling:**
  - Authored custom CSS overrides ([`styles/custom-theme-overrides.css`](styles/custom-theme-overrides.css)) for brand hover transitions, asymmetric button styling, navigation dropdown palette (`#8CC63F`), WooCommerce variation controls, and header/archive layout adjustments.

---

## Tech Stack

| Layer | Technologies & Tools |
| --- | --- |
| **Core Platform** | WordPress, WooCommerce, PHP 8 |
| **Theme & Layout** | Astra, Spectra (Ultimate Addons for Gutenberg), Custom CSS |
| **Navigation & UX** | Max Mega Menu, FiboSearch (AJAX Search), YITH AJAX Product Filter, Variation Swatches, MetaSlider, Ditty Ticker |
| **Payments & Shipping** | Przelewy24 (BLIK / Cards), PayPal, InPost Paczkomaty / InPost for WooCommerce, Conditional Shipping |
| **SEO & Analytics** | Rank Math SEO, Google Site Kit (GA4), Google Listings & Ads |
| **Performance** | LiteSpeed Cache, WebP Converter for Media |
| **Security & Ops** | Sucuri Scanner, WPS Hide Login, UpdraftPlus Backups, Cookie Notice (GDPR/RODO) |

---

## Repository Structure

```text
eraebike/
├── README.md                           # Commercial project case study & documentation
├── styles/
│   └── custom-theme-overrides.css      # Production custom CSS overrides (Astra + WooCommerce + Spectra)
└── screenshots/
    ├── home-desktop.png                # Homepage hero (Desktop 1440×900)
    ├── shop-catalog.png                # WooCommerce catalog & price filter
    ├── service-page.png                # E-bike service & diagnostics page
    └── home-mobile.png                 # Responsive mobile layout (390×844)
```

---

## Source Code Confidentiality Note

Because **Era E-Bike** is an active commercial client website, the full WordPress installation, database dumps, server configuration (`wp-config.php`), customer data, and third-party commercial plugin packages are intentionally kept private. This repository serves as a **public case study, architecture overview, and showcase of selected custom production styles** for recruiters and technical reviewers.

---

## Contact

- **Developer:** Yurii Hnatiuk — Web Developer (Full-Stack / Frontend / WordPress & WooCommerce)
- **GitHub:** [github.com/wejderD1](https://github.com/wejderD1)
- **LinkedIn:** [linkedin.com/in/yurii-hnatiuk](https://linkedin.com/in/yurii-hnatiuk)
- **Email:** wejderd1@gmail.com
