Shopify CSV Product Import System (Laravel 12)

📌 Project Overview

This is a scalable Laravel 12-based product ingestion system that enables bulk product import into Shopify via CSV files. The system is designed with asynchronous processing, queue workers, and resilient API integration, ensuring high reliability for large datasets.

Key Capabilities
📦 Bulk product import via CSV
⚡ Asynchronous processing using Laravel Queues
🔁 Create / Update product synchronization with Shopify
🧠 Smart deduplication using SKU-based matching
📊 Logging & failure tracking
🏗️ Scalable architecture for high-volume imports
🏗️ System Architecture
User Upload (CSV)
        ↓
File Storage (storage/app/uploads)
        ↓
Job Dispatch (Laravel Queue)
        ↓
CSV Processor Job
        ↓
Shopify Service Layer
        ↓
Create / Update Product API Call
        ↓
Logging & Status Tracking
⚙️ Tech Stack
Laravel 12
PHP 8.2+
MySQL
Laravel Queues (Database Driver)
Shopify REST API
Laravel HTTP Client
📁 Project Structure
app/
 ├── Http/Controllers/
 │    └── ProductUploadController.php
 ├── Jobs/
 │    └── ProcessCsvImportJob.php
 ├── Services/
 │    └── ShopifyService.php
 ├── Imports/
 │    └── CsvProductImporter.php
storage/
 └── logs/
⚡ Features
📤 CSV Upload Module
Secure file upload handling
File validation (format/type/size)
Storage in Laravel filesystem
🔄 Queue-Based Processing
Background job processing
Prevents request timeout
Retry mechanism for failed jobs
🛍️ Shopify Integration Layer
REST API-based integration
Product existence check (SKU/title)
Intelligent Create/Update logic
🧾 Logging & Monitoring
Laravel log tracking (storage/logs/laravel.log)
Failure capture per row
Debug-friendly architecture
📥 Installation Guide
1. Clone Repository
git clone <repository-url>
cd shopify-csv-import
2. Install Dependencies
composer install
npm install
npm run dev
3. Environment Setup
cp .env.example .env
php artisan key:generate
4. Database Setup
DB_DATABASE=your_db
DB_USERNAME=root
DB_PASSWORD=
php artisan migrate
5. Queue Configuration
QUEUE_CONNECTION=database
php artisan queue:table
php artisan migrate
php artisan queue:work
6. Shopify Configuration
SHOPIFY_STORE_URL=https://your-store.myshopify.com
SHOPIFY_ACCESS_TOKEN=your-access-token
SHOPIFY_API_VERSION=2024-01
7. Run Application
php artisan serve
📤 CSV Format
title,description,price,sku,inventory
T-Shirt,Cotton T-Shirt,499,TSHIRT001,10
Shoes,Sports Shoes,1999,SHOES001,5
Jeans,Denim Jeans,1499,JEANS001,8
🔄 Business Logic Flow
Product Sync Strategy
Read CSV row
Validate required fields
Check Shopify product by SKU
If exists → UPDATE product
If not exists → CREATE product
Store Shopify Product ID locally (for future sync)
🧠 Design Decisions
Queue-first architecture for scalability
SKU used as primary unique identifier
Stateless job processing for reliability
Shopify API abstraction via Service Layer
Failure isolation per CSV row (no full job failure)
🧪 Testing Strategy
1. Unit Testing (Recommended)
CSV parser validation
Shopify service mocking
2. Manual Testing

Upload sample CSV:

title,description,price,sku,inventory
Test Product,Sample Desc,100,SKU001,5

Run queue worker:

php artisan queue:work

Verify:

Shopify product creation/update
Laravel logs
Database entries (if enabled)
🚨 Error Handling Strategy
API failures are retried automatically
Invalid rows are skipped with logging
Queue job isolation prevents full failure
Rate limiting handled via batching
📊 Future Enhancements
📈 Admin dashboard for imports
🔔 Real-time import progress (WebSockets)
🔁 Shopify webhook sync support
📦 Multi-store Shopify support
📑 Advanced CSV schema validation
⏱️ Scheduled auto-import (cron jobs)
👨‍💻 Author Notes

This system is designed following real-world SaaS ingestion patterns, focusing on:

Scalability
Fault tolerance
API reliability
Maintainable service architecture
📜 License

This project is open-source and available for customization based on project needs.