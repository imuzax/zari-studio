# Zari Studio — Plated Jewellery Storefront & Admin Platform

> An editorial, conversion-focused plated-jewellery e-commerce platform built with **Laravel 13**, **Inertia 3**, **React 19**, **Tailwind CSS 4**, and **MySQL**. Features finish & size variants, WhatsApp order integration, UPI/COD/bank checkout, and a full Admin CMS.

[![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com)
[![React 19](https://img.shields.io/badge/React-19-61DAFB?style=flat-square&logo=react&logoColor=black)](https://react.dev)
[![Inertia 3](https://img.shields.io/badge/Inertia-3-9553E9?style=flat-square)](https://inertiajs.com)
[![Tailwind CSS 4](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![License: MIT](https://img.shields.io/badge/License-MIT-green?style=flat-square)](#license)

---

## Screenshots

### Storefront Hero (Desktop Screen)
![Zari Studio Hero Screen](docs/screenshots/home-screen.png)

### Jewellery Catalog & Filters (Desktop Screen)
![Zari Studio Catalog Screen](docs/screenshots/catalog-screen.png)

### Admin Dashboard (`/admin`)
![Zari Studio Admin Dashboard](docs/screenshots/admin-dashboard.png)

### Full-Page Previews

<details>
<summary><strong>Click to view full-page Home, All Jewellery Catalog, Product Detail & Collections screenshots</strong></summary>

#### Full Home Page (Editorial Hero, Category Bubbles, Women/Men Splits, Bestsellers, Shop the Look, Offers)
![Zari Studio Full Home](docs/screenshots/home-full.png)

#### All Jewellery Catalog (30 Pieces)
![Zari Studio Full Catalog](docs/screenshots/catalog-full.png)

#### Product Detail with Finish & Size Variants (`/product/aqua-ring`)
![Zari Studio Product Detail](docs/screenshots/product-detail.png)

#### Curated Collections (`/collections`)
![Zari Studio Collections](docs/screenshots/collections-full.png)

</details>

---

## Key Features

- **Jewellery-Specific Merchandising:**
  - Transparent plating disclosures (18k gold plate & rhodium silver plate on brass)
  - Finish swatches & ring/bangle size selectors on product detail pages
  - Women / Men department splits, "Shop the look" gallery, offers strip, and "As worn" showcase
- **Checkout & Order Management:**
  - Free shipping over ₹1,999 (₹99 standard)
  - Supports **Cash on Delivery (COD)**, **UPI**, and **Bank Transfer**
  - Built-in **WhatsApp order button** pre-filled with order summary for quick customer communication
- **Full Admin CMS (`/admin`):**
  - **Settings:** Store name, contact details, WhatsApp number, shipping rules, UPI, and bank details
  - **Catalog & Orders:** Finish/size variants, product imagery, stock control, order status & tracking, coupons, reviews, pages, banners, and shop inquiries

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
