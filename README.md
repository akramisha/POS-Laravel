<div align="center">

# 🛒 POS System — Laravel

A clean, role-based **Point-of-Sale (POS)** system built with Laravel — featuring Admin & Cashier roles, product management, a cart-based checkout flow, and automatic receipt generation.

[![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com)
[![License](https://img.shields.io/badge/License-MIT-blue?style=for-the-badge)](LICENSE)

</div>

---

## 📖 Overview

**POS System** is a Laravel-based point-of-sale application designed for small shops and retail counters. It separates responsibilities cleanly between two roles:

- 🧑‍💼 **Admin** — manages the product catalog and views sales reports
- 🧑‍💻 **Cashier** — builds a cart from available products and generates a receipt at checkout

The goal is a simple, no-clutter POS flow that's easy to set up locally and easy to extend.

---

## 📸 Screenshots

> _Add screenshots or a short demo GIF here once available — e.g. login screen, admin dashboard, cashier cart view, and a sample receipt._

| Receipt | Product-list | Cashier Cart |
|:---:|:---:|:---:|
| [ Receipt ]( screenshots/receipt.png ) | [ Product-List ]( screenshots/product-list.png ) | [ Cashier Cart ]( screenshots/cart-page.png ) |

---

## ✨ Features

| Role | Capabilities |
|------|--------------|
| **Admin** | Add, update, and delete products · View sales reports · Manage inventory |
| **Cashier** | Browse products · Add items to cart · Generate receipts at checkout |
| **General** | Role-based authentication · Simple, clean UI · Session-based cart handling |

---

## 🛠️ Tech Stack

- **Backend:** Laravel (PHP)
- **Database:** MySQL
- **Auth:** Laravel's built-in authentication with role-based access control

---

## 🚀 Getting Started

### Prerequisites
- PHP >= 8.1
- Composer
- MySQL
- Node.js & npm (if compiling frontend assets)

### Installation

```bash
# 1. Clone the repository
git clone https://github.com/akramisha/POS-Laravel.git
cd POS-Laravel

# 2. Install PHP dependencies
composer install

# 3. Set up environment
cp .env.example .env
# then configure your DB credentials in .env

# 4. Generate app key
php artisan key:generate

# 5. Run migrations
php artisan migrate

# 6. (Optional) Seed default users
php artisan db:seed
```

### Run the app

```bash
php artisan serve
```

Visit `http://localhost:8000` in your browser.

---

## 🔑 Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| Admin | `admin@example.com` | `password` |
| Cashier | `cashier@example.com` | `password` |

> ⚠️ These are default seeded credentials for local development — change them before deploying anywhere public.

---

## 🗂️ Project Structure

```
POS-Laravel/
├── app/
│   ├── Http/Controllers/   # Admin & Cashier controllers
│   ├── Models/             # Product, User, Order models
├── database/
│   ├── migrations/         # DB schema
│   └── seeders/            # Default users/products
├── resources/views/        # Blade templates (UI)
├── routes/
│   └── web.php             # Application routes
├── screenchots/
│   └── receipt.png
└── .env.example
```

---

## 🗺️ Roadmap

- [ ] Add product images
- [ ] Sales analytics dashboard
- [ ] Printable/PDF receipts
- [ ] Multi-store support

---

## 🤝 Contributing

Contributions, issues, and feature requests are welcome. Feel free to check the [issues page](https://github.com/akramisha/POS-Laravel/issues).

---

## 📄 License

This project is open-sourced under the [MIT License](LICENSE).

---

<div align="center">

Made with ❤️ using Laravel

</div>
