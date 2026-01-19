# Laravel POS Dashboard Starter

![Laravel POS Dashboard](./public/assets/dashboard-preview.png)

## Overview

A modern, feature-rich **Laravel POS (Point of Sale) Dashboard Starter** designed for retail and business management. This responsive dashboard provides comprehensive tools for managing inventory, sales, purchases, customers, and financial operations.

## Features

- **Dashboard Analytics** - Real-time sales and revenue tracking
- **Inventory Management** - Product management, stock levels, and adjustments
- **Sales Management** - Order processing and sales returns
- **Purchase Management** - Supplier management and purchase orders
- **Customer Management** - Customer profiles and activity tracking
- **Financial Reports** - Sales, returns, and expense tracking
- **Warehouse Management** - Multi-warehouse support
- **User Management** - Role-based access control

## Built With

- **Laravel** - PHP Web Framework
- **Blade** - Laravel Templating Engine
- **MySQL** - Database
- **Vite** - Frontend Build Tool

## Getting Started

### Requirements
- PHP 8.1+
- Composer
- MySQL 5.7+
- Node.js & npm

### Installation

```bash
# Clone the repository
git clone https://github.com/Amer-Morsy/laravel-pos-dashboard.git

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate

# Build assets
npm run build

# Start the server
php artisan serve
```

## License

MIT License
