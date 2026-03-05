# JoShoesAndCare - Backend System

A complete Laravel 11 + Filament 3.x backend system for JoShoesAndCare, a shoe cleaning and care service business in Indonesia.

## Tech Stack

- **Laravel 11.x** - PHP Framework
- **Filament 3.x** - Admin Panel / CMS
- **MySQL** - Database
- **Laravel Sanctum** - API Authentication
- **Spatie Laravel Permission** - RBAC (Role-Based Access Control)
- **RESTful API** - Mobile/Frontend API

## Requirements

- PHP >= 8.2
- Composer
- MySQL 8.0+
- Node.js & NPM (for Filament assets)

## Installation

### 1. Clone the repository

```bash
git clone <repository-url> joshoesandcare
cd joshoesandcare
```

### 2. Install dependencies

```bash
composer install
```

### 3. Environment setup

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your database credentials:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=joshoesandcare
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Create the database

```sql
CREATE DATABASE joshoesandcare;
```

### 5. Run migrations and seeders

```bash
php artisan migrate
php artisan db:seed
```

Or in one command:
```bash
php artisan migrate:fresh --seed
```

### 6. Create storage link

```bash
php artisan storage:link
```

### 7. Install Filament

```bash
php artisan filament:install --panels
```

### 8. Start the server

```bash
php artisan serve
```

## Default Credentials

### Admin Panel (`/admin`)

| Role  | Email                        | Password   |
|-------|------------------------------|------------|
| Admin | admin@joshoesandcare.com     | password   |
| Owner | owner@joshoesandcare.com     | password   |
| Staff | staff@joshoesandcare.com     | password   |

## User Roles

| Role     | Permissions                                         |
|----------|-----------------------------------------------------|
| Admin    | Full system access                                  |
| Owner    | View reports, manage pricing, promotions            |
| Staff    | Process orders, update order status                 |
| User     | Place orders, view order history (API only)         |

## API Endpoints

### Authentication (Public)

| Method | Endpoint              | Description     |
|--------|-----------------------|-----------------|
| POST   | `/api/auth/register`  | Register user   |
| POST   | `/api/auth/login`     | Login           |

### Authentication (Protected)

| Method | Endpoint            | Description       |
|--------|---------------------|-------------------|
| POST   | `/api/auth/logout`  | Logout            |
| GET    | `/api/auth/me`      | Get current user  |
| PUT    | `/api/auth/profile` | Update profile    |

### Public Endpoints

| Method | Endpoint                       | Description              |
|--------|--------------------------------|--------------------------|
| GET    | `/api/banners`                 | Get active banners       |
| GET    | `/api/categories`              | Get categories           |
| GET    | `/api/products`                | List products            |
| GET    | `/api/products/{id}`           | Get product detail       |
| GET    | `/api/provinces`               | List provinces           |
| GET    | `/api/cities/{province_id}`    | List cities by province  |
| GET    | `/api/districts/{city_id}`     | List districts by city   |
| GET    | `/api/villages/{district_id}`  | List villages by district|
| POST   | `/api/delivery/calculate`      | Calculate delivery fee   |
| POST   | `/api/promotions/validate`     | Validate promotion code  |

### Protected Endpoints (Requires Auth Token)

| Method | Endpoint                  | Description          |
|--------|---------------------------|----------------------|
| POST   | `/api/orders`             | Create new order     |
| GET    | `/api/orders`             | List my orders       |
| GET    | `/api/orders/{id}`        | Order detail         |
| PUT    | `/api/orders/{id}/cancel` | Cancel order         |
| GET    | `/api/history`            | Completed orders     |

### Admin Endpoints

| Method | Endpoint                  | Description           |
|--------|---------------------------|-----------------------|
| GET    | `/api/admin/transactions` | List all transactions |

## Delivery Types

| Type               | Description                                | Fee              |
|--------------------|--------------------------------------------|------------------|
| `self_dropoff`     | Customer brings shoes to store             | No fee           |
| `pickup_only`      | We pick up, customer picks up at store     | Pickup fee only  |
| `pickup_and_return`| We pick up and deliver back                | Both fees        |
| `full_delivery`    | Complete door-to-door service              | Full fee         |

## Delivery Zones

| Zone  | Distance   | Fee        |
|-------|------------|------------|
| 1     | 0-5 km     | Rp 0       |
| 2     | 5-10 km    | Rp 5,000   |
| 3     | 10-15 km   | Rp 10,000  |
| 4     | 15-20 km   | Rp 15,000  |
| >20km | Rejected   | -          |

## Order Number Format

`JSC-YYYYMMDD-XXXX` (e.g., `JSC-20260305-0001`)

## Project Structure

```
app/
├── Enums/              # OrderStatus, PaymentStatus, DeliveryType, etc.
├── Filament/
│   ├── AdminPanelProvider.php
│   ├── Resources/      # CategoryResource, ProductResource, OrderResource, etc.
│   └── Widgets/        # OrderStatsWidget, RevenueChartWidget
├── Http/
│   ├── Controllers/Api/  # AuthController, OrderController, etc.
│   └── Requests/         # FormRequest validations
├── Models/             # User, Order, Product, Category, etc.
└── Services/           # DeliveryCalculatorService, PromotionService, OrderService
database/
├── migrations/
└── seeders/
routes/
├── api.php
└── web.php
```

## License

Proprietary - JoShoesAndCare
