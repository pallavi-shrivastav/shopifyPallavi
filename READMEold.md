# Shopify CSV Import System (Laravel 12)

This project is a Laravel-based application that imports products from CSV files and syncs them to Shopify using GraphQL API.

---

## 🚀 Features

- CSV product upload
- Async processing using Laravel Jobs
- Shopify GraphQL API integration
- Create / Update product sync
- Error logging system
- Admin dashboard with product status

---

## 🧩 Tech Stack

- Laravel 12
- PHP 8.2
- MySQL
- Shopify GraphQL API
- Bootstrap 5

---

## ⚙️ Setup Instructions

```bash
git clone https://github.com/pallavi-shrivastav/shopifyPallavi

composer install
cp .env.example .env
php artisan key:generate

php artisan migrate
php artisan serve