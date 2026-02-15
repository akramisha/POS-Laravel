# POS System - Laravel

## Overview
A Laravel-based Point-of-Sale system with role-based access control (Admin / Cashier), product management, cart system, and automatic receipt generation.

## Features
- Role-based authentication (Admin / Cashier)
- Admin: Add, update, delete products and view reports
- Cashier: Add products to cart, generate receipts
- Simple and clean user interface

## Installation
1. Clone the repository
2. Run `composer install`
3. Copy `.env.example` to `.env` and configure your database
4. Run `php artisan key:generate`
5. Run migrations: `php artisan migrate`
6. Optional: Seed default users if needed

## Usage
- Admin login: `admin@example.com / password`
- Cashier login: `cashier@example.com / password`

## Tech Stack
- Laravel (Backend)
- PHP
- MySQL
