# Shopify Product Import System

## Setup

composer install

cp .env.example .env

php artisan key:generate

php artisan migrate

php artisan queue:work

php artisan serve

## Shopify Configuration

SHOPIFY_TOKEN=

SHOPIFY_URL=

SHOPIFY_COLLECTION_ID=


## Features

- CSV Upload
- Queue Processing
- Shopify GraphQL Integration
- Collection Assignment
- Dashboard
- Upload History
- Error Logs
- Product Search
- Pagination

## Workflow

Upload CSV
→ Queue Job
→ Shopify Product Creation
→ Collection Assignment
→ Status Tracking
→ Dashboard Monitoring