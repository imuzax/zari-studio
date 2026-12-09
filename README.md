# Zari Studio — Plated Jewellery Storefront & Admin Platform

> An editorial, conversion-focused plated-jewellery e-commerce platform built with **Laravel 13**, **Inertia 3**, **React 19**, **Tailwind CSS 4**, and **MySQL**. Features finish & size variants, WhatsApp order integration, UPI/COD/bank checkout, and a full Admin CMS.

[![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![React 19](https://img.shields.io/badge/React-19-61DAFB?style=flat-square&logo=react&logoColor=black)](https://react.dev)
[![Inertia 3](https://img.shields.io/badge/Inertia-3-9553E9?style=flat-square)](https://inertiajs.com)
[![Tailwind CSS 4](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-green?style=flat-square)](#license)

---

## Page-by-Page Visual Walkthrough (Full Page & Screen Size — Side by Side)

> Click any preview below to view the full-resolution `1440px` PNG.

### 1. Storefront Home (`/`)
Editorial jewellery hero with collage imagery, category bubble shortcuts, Women/Men audience splits, bestsellers & new arrivals carousels, *Shop the look* editorial cards, *On offer* grid with `PLATE10` promo ticker, *As worn* gallery, and verified buyer reviews.

<table>
  <tr>
    <th align="center">Full Page (1440×6397)</th>
    <th align="center">Screen Size (1440×900)</th>
  </tr>
  <tr>
    <td align="center" valign="top"><img src="docs/screenshots/home-full.png" alt="Zari Studio Home Full Page" width="220" /></td>
    <td align="center" valign="top"><img src="docs/screenshots/home-screen.png" alt="Zari Studio Home Screen Size" width="420" /></td>
  </tr>
</table>

---

### 2. All Jewellery Catalog (`/products`)
30-piece jewellery catalog featuring audience quick-tabs (`All`, `Women`, `Men`), keyword search, department/house/sort dropdowns, price filters, discount badges, and quick *Add to bag* actions.

<table>
  <tr>
    <th align="center">Full Page (1440×4451)</th>
    <th align="center">Screen Size (1440×900)</th>
  </tr>
  <tr>
    <td align="center" valign="top"><img src="docs/screenshots/catalog-full.png" alt="Zari Studio Catalog Full Page" width="220" /></td>
    <td align="center" valign="top"><img src="docs/screenshots/catalog-screen.png" alt="Zari Studio Catalog Screen Size" width="420" /></td>
  </tr>
</table>

---

### 3. Product Detail with Finish & Size Variants (`/product/aqua-ring`)
Interactive finish swatch selector (*Silver plate* / *Gold plate*), ring size picker (`12`, `14`, `16`, `18`), transparent metal & micron-plating specs, 7-day return policy, reviews, and *More in Rings* / *Similar products* grids.

<table>
  <tr>
    <th align="center">Full Page (1440×4106)</th>
    <th align="center">Screen Size (1440×900)</th>
  </tr>
  <tr>
    <td align="center" valign="top"><img src="docs/screenshots/product-detail.png" alt="Zari Studio Product Detail Full Page" width="220" /></td>
    <td align="center" valign="top"><img src="docs/screenshots/product-detail-screen.png" alt="Zari Studio Product Detail Screen Size" width="420" /></td>
  </tr>
</table>

---

### 4. Curated Collections (`/collections`)
Curated jewellery edits (*Wedding guest*, *Daily gold plate*, etc.) organized for occasion-based browsing.

<table>
  <tr>
    <th align="center">Full Page (1440×1559)</th>
    <th align="center">Screen Size (1440×900)</th>
  </tr>
  <tr>
    <td align="center" valign="top"><img src="docs/screenshots/collections-full.png" alt="Zari Studio Collections Full Page" width="280" /></td>
    <td align="center" valign="top"><img src="docs/screenshots/collections-screen.png" alt="Zari Studio Collections Screen Size" width="420" /></td>
  </tr>
</table>

---

### 5. Admin Panel (`/admin` & `/admin/products`)
Store KPIs (revenue, orders, pending orders, customers, inquiries, reviews), recent order tracker, and centralized SKU/variant inventory table.

<table>
  <tr>
    <th align="center">Admin Dashboard (1440×900)</th>
    <th align="center">Admin Products Full (1440×1171)</th>
    <th align="center">Admin Products Screen (1440×900)</th>
  </tr>
  <tr>
    <td align="center" valign="top"><img src="docs/screenshots/admin-dashboard.png" alt="Zari Studio Admin Dashboard" width="280" /></td>
    <td align="center" valign="top"><img src="docs/screenshots/admin-products-full.png" alt="Zari Studio Admin Products Full" width="240" /></td>
    <td align="center" valign="top"><img src="docs/screenshots/admin-products-screen.png" alt="Zari Studio Admin Products Screen" width="280" /></td>
  </tr>
</table>

---

## Key Features

- **Jewellery-Specific Merchandising:** Transparent plating disclosures (18k gold plate & rhodium silver plate on brass), finish swatches, ring/bangle size selectors, Women/Men splits, and "Shop the look" galleries.
- **Checkout & Order Management:** Free shipping over ₹1,999 (₹99 standard), supports **Cash on Delivery (COD)**, **UPI**, and **Bank Transfer**, plus a pre-filled **WhatsApp order button** for fast customer support.
- **Full Admin CMS (`/admin`):** Manage store settings (WhatsApp, shipping, UPI, bank details), finish/size variants, imagery, stock, order tracking, coupons, reviews, pages, banners, and shop inquiries.

---

## Tech Stack

| Layer | Technology |
| --- | --- |
| **Backend** | PHP 8.3+, Laravel 13, Laravel Fortify, Wayfinder |
| **Frontend** | React 19, TypeScript, Inertia.js v3, Tailwind CSS v4, Radix UI |
| **Database** | MySQL 8+ / MariaDB |
| **Testing & QA** | Pest 5, Laravel Pint, Larastan |

---

## Local Setup

```bash
# 1. Clone the repository
git clone https://github.com/imuzax/zari-studio.git
cd zari-studio

# 2. Install dependencies
composer install
npm install

# 3. Configure environment
cp .env.example .env
php artisan key:generate
```

Update `.env` with your MySQL database (`DB_DATABASE=zari_studio`), then run:

```bash
# 4. Migrate & seed demo data
php artisan migrate --seed

# 5. Build assets & start server
npm run build
php artisan serve --host=127.0.0.1 --port=8010
```

> **PHP Extensions Required:** `iconv`, `intl`, `bcmath`, `pdo_mysql`.

---

## Demo Credentials & Coupons

| Role | Email | Password |
| --- | --- | --- |
| **Admin** | `admin@zari.test` | `password` |
| **Staff** | `staff@zari.test` | `password` |
| **Customer** | `customer@zari.test` | `password` |

**Demo Coupon Code:**
- `PLATE10` — 10% off orders over ₹1,499

---

## License

Open-sourced under the [MIT License](https://opensource.org/licenses/MIT).
