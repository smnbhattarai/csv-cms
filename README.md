## CSV-Based Client Management System with Duplicate Detection

Enables users to import client data from CSV files, automatically detect and highlight duplicate records, manage client information, and export data back to CSV format.

## Getting Started

> **Requires [PHP 8.4+](https://php.net/releases/)**.
> 
> **Requires [MySQL](https://www.mysql.com)**.

### Initial Setup

Clone the repo and issue following commands:

```bash
composer install
cp .env.example .env # Add necessary details like DB credentials
php artisan key:generate
php artisan migrate

# Build frontend assets
npm install
npm run build

# Start the development server
composer dev

# Seed demo data if required
php artisan db:seed

# For PEST browser testing
npm install playwright
npx playwright install
```
