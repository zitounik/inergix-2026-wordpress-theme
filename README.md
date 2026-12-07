# Inergix 2026 — WordPress / WooCommerce Theme

Custom **Astra child theme** powering the 2026 **Inergix** website — a Moroccan IT & electronics store with a WooCommerce catalog, interactive-display (Inerboard) brand pages, use-case landing pages and hand-built homepage sections.

[![Live site](https://img.shields.io/badge/Live-inergix.ma%2F2026-00AEEF?style=flat-square)](https://inergix.ma/2026/)

![Inergix 2026 homepage](docs/screenshots/homepage-desktop.png)

## Overview

This repository contains the **theme code only**: page templates, template parts, PHP includes, CSS and JavaScript. It does not include WordPress core, plugins, uploads, the database or credentials.

The theme is a child of **Astra**, which keeps the site fast and upgrade-safe while giving full control over layout, product presentation and brand pages.

## What I built

- **Custom homepage** — hero slider, promo panels, Inerboard highlight band, multi-screen motion graphic, product carousels, blog and SEO blocks.
- **Inerboard brand page** — animated banner slider, product range, features, specifications, connectivity and use-case sections.
- **Three Inerboard use-case pages** — Enseignement, Entreprise and Formation, sharing one template and one content source.
- **WooCommerce overrides** — shop archive, product page, cart, checkout, mini-cart and account area.
- **Responsive UI** — checked at 320, 390, 768, 1024, 1496 and 2560 px with no horizontal overflow.
- **Motion with care** — CSS/SVG motion graphics and scroll reveals with a `prefers-reduced-motion` fallback.
- **Brand system** — navy / cyan / white palette, reusable buttons, cards, icons and section headers.

## Screenshots

| Homepage | Multi-screen section |
|---|---|
| ![Homepage desktop](docs/screenshots/homepage-desktop.png) | ![Multi-screen section](docs/screenshots/multiscreen-desktop.png) |

| Inerboard page | Shop |
|---|---|
| ![Inerboard page](docs/screenshots/inerboard-desktop.png) | ![Shop](docs/screenshots/shop-desktop.jpg) |

| Product page | Use case — Enseignement |
|---|---|
| ![Product page](docs/screenshots/product-desktop.jpg) | ![Use case — Enseignement](docs/screenshots/usecase-enseignement.png) |

| Homepage mobile | Multi-screen mobile |
|---|---|
| ![Homepage mobile](docs/screenshots/homepage-mobile.png) | ![Multi-screen mobile](docs/screenshots/multiscreen-mobile.png) |

| Inerboard mobile | Use case mobile |
|---|---|
| ![Inerboard mobile](docs/screenshots/inerboard-mobile.png) | ![Use case mobile](docs/screenshots/usecase-enseignement-mobile.png) |

## Tech stack

- WordPress (Astra child theme)
- PHP 8.1
- WooCommerce
- HTML5 / CSS3 — custom properties, grid, container queries
- Vanilla JavaScript (no framework)
- Swiper (vendored)

## Project structure

```text
.
├── assets/
│   ├── css/            # base, header, home, shop, brand, account…
│   └── js/             # main, shop, brand, account, Swiper
├── inc/                # helpers, demo content, shop, brand media…
├── template-parts/
│   └── home/           # hero, promo, compare, multiscreen, blog, seo…
├── woocommerce/        # archive, product, cart, checkout, account overrides
├── front-page.php
├── page-inerboard.php
├── page-inerboard-use.php
├── functions.php
└── style.css
```

## Requirements

- WordPress 6.0+
- PHP 7.4+ (built and tested on PHP 8.1)
- WooCommerce
- Astra parent theme

## Installation

1. Install and activate the **Astra** parent theme.
2. Copy this folder to `wp-content/themes/inergix/`.
3. Activate **Inergix** in *Appearance → Themes*.
4. Make sure WooCommerce is active for the shop templates.

## Notes

This is a client project published as a portfolio case study. The code is shared for demonstration; **no database, uploads, customer data or credentials are included**.

## Author

**Achraf Zitouni** — Full-Stack Developer & Web Designer

- GitHub: [@zitounik](https://github.com/zitounik)
- Live project: [inergix.ma/2026](https://inergix.ma/2026/)
