# 🛒 Multi-Vendor E-Commerce Platform

A production-ready multi-vendor marketplace built with **Laravel 11**. Features role-based access control, vendor approval workflows, shopping cart, order processing, wallet system with commission handling, and a RESTful API.

![Laravel](https://img.shields.io/badge/Laravel-11-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=flat-square&logo=php&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

---

## ✨ Features

### Multi-Role System
- **Admin** — Platform management, vendor approval/rejection/suspension, analytics
- **Vendor** — Product management, order fulfillment, wallet & earnings
- **Customer** — Browse, search, cart, checkout, order history

### Vendor Workflow
- Registration with shop profile → Admin approval → Product management access
- Vendor suspension deactivates all products automatically

### Shopping & Checkout
- Cart supports guest (session) and authenticated users with auto-merge on login
- Real-time stock validation at cart add, checkout, and inside the transaction
- Mock Stripe payment integration (production-ready swap)

### Wallet System
- Atomic credit/debit with pessimistic locking (`lockForUpdate()`)
- Configurable platform commission (default 10%)
- Auto-credit vendor wallet on order delivery

### RESTful API
- Sanctum token auth, product listing with search/filter/sort/pagination
- API Resources for consistent JSON responses, rate limiting (60 req/min)

---

## 🛠️ Tech Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 11, PHP 8.2+ |
| Database | SQLite (local) / MySQL (prod) |
| Auth | Sanctum (API), Session (Web) |
| Frontend | Blade, Bootstrap 5, Chart.js |
| Payments | Stripe (mock integration) |

---

## 📊 Database (13 Models, 12 Migrations)

`users` · `vendor_profiles` · `categories` · `products` · `product_images` · `carts` · `cart_items` · `orders` · `order_items` · `payments` · `wallets` · `wallet_transactions` · `reviews`

**Key patterns**: Pessimistic locking, soft deletes, state machine (order status), fulltext search, self-referencing categories.

---

## 🚀 Setup

```bash
git clone https://github.com/chukwunwike/multi-vendor-platform.git
cd multi-vendor-platform
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

### Demo Accounts

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@multivendor.test | password |
| Vendor (approved) | vendor@multivendor.test | password |
| Customer | customer@multivendor.test | password |
| Vendor (pending) | pending@multivendor.test | password |

---

## 📝 License

Open-source under the [MIT License](LICENSE).
