## Product Admin Dashboard ✨

A small **Laravel 12** app (PHP 8.3, MySQL) that provides:
- **Admin dashboard (web UI)** to manage products and categories 🧩
- **RESTful JSON API** for products 🔌
- **Excel export** for products 📊

This document focuses on:
- **Project setup instructions** ⚙️
- **API endpoints documentation** 📡
- **Assumptions and design choices** 💡

---

### 1. Project setup 🚀

#### 1.1. Requirements 📋

- **PHP 8.3** (Laragon 8.4.0 ships with this)
- **Composer**
- **MySQL** (e.g. via Laragon)
- **Node.js & npm** – only needed if you want to rebuild front‑end assets

#### 1.2. Installation steps 🛠️

In the `ProductAdminDashboard` directory:

1. **Install PHP dependencies**

   ```bash
   composer install
   ```

2. **Copy `.env` and generate app key**

   ```bash
   cp .env.example .env   # or duplicate manually on Windows
   php artisan key:generate
   ```

3. **Configure database connection** in `.env`:

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=product_admin_dashboard
   DB_USERNAME=root
   DB_PASSWORD=
   ```

   Then create the database in your DB client (phpMyAdmin / HeidiSQL) as `product_admin_dashboard`.

4. **Run migrations & seeders** 🧪

   ```bash
   php artisan migrate --seed
   ```

   This will:
   - Create tables for `users`, `categories`, `products`, etc.
   - Seed categories and products.
   - Create an admin user:
     - **Email**: `admin@example.com`
     - **Password**: `password`

5. **Run the application (local)** ▶️

   ```bash
   php artisan serve
   ```

   Open `http://127.0.0.1:8000` in the browser → it redirects to `/admin/products`.

> Vite assets are only loaded if `public/build/manifest.json` exists, so you can run tests without building front‑end assets.

---

### 2. Run with Docker 🐳

If you prefer to run everything in containers (app + Nginx + MySQL), a simple Docker setup is included.

#### 2.1. Prerequisites

- Docker
- Docker Compose (v2+)

#### 2.2. Start the stack

From the `ProductAdminDashboard` directory:

```bash
docker compose up -d --build
```

This will start:

- `product-admin-app` – PHP-FPM + Laravel app
- `product-admin-web` – Nginx serving the app on port **8000**
- `product-admin-db` – MySQL 8 with:
  - DB: `product_admin_dashboard`
  - User: `laravel`
  - Password: `secret`

Visit: `http://localhost:8000`

> Migrations and seeders are **not** run automatically in Docker, so you can run them once after first start:
>
> ```bash
> docker compose exec app php artisan migrate --seed
> ```

---

### 3. Admin dashboard (web) 🖥️

The admin dashboard is a simple CRUD interface built with Blade, Tailwind CSS, and Alpine.js.

- **Home**: `/` → redirects to `/admin/products`
- **Products**
  - `GET /admin/products` – list products (pagination + filter by `status`)
  - `POST /admin/products` – create product (via modal)
  - `PUT /admin/products/{product}` – update product (via modal)
  - `DELETE /admin/products/{product}` – soft‑delete a single product
  - `DELETE /admin/products/bulk-destroy` – bulk soft delete (selected checkboxes)
  - `GET /admin/products/export` – export all products to Excel
- **Categories**
  - `Route::resource('categories', CategoryController::class)` – full CRUD

View files:
- Layout: `resources/views/layouts/admin.blade.php`
- Products: `resources/views/admin/products/*.blade.php`
- Categories: `resources/views/admin/categories/*.blade.php`

---

### 4. API endpoints (JSON) 🌐

#### 3.1. General

- **Base path**: `/api/v1/products`
- **Authentication**: HTTP Basic Auth via Laravel `auth.basic` middleware 🔐
  - Use the seeded admin user (`admin@example.com` / `password`) or any user in the `users` table.
- **Format**: JSON

#### 3.2. Endpoints summary 📚

| Method | URL                        | Description                             | Auth | Notes                            |
|--------|----------------------------|-----------------------------------------|------|----------------------------------|
| GET    | `/api/v1/products`         | List products (paginated)              | Yes  | Optional `category_id` filter   |
| POST   | `/api/v1/products`         | Create a new product                   | Yes  | Validated via `StoreProductRequest` |
| GET    | `/api/v1/products/{id}`    | Get a single product                   | Yes  | Returns a `ProductResource`     |
| DELETE | `/api/v1/products/{id}`    | Soft delete a product                  | Yes  | Uses `SoftDeletes`              |
| DELETE | `/api/v1/products`         | Bulk delete products                   | Yes  | Body: `{ "ids": [1,2,3] }`      |

#### 3.3. Request / response shapes (high‑level) 📦

- **Create / update product request body** (validated by `StoreProductRequest`):

  ```json
  {
    "name": "Wireless Headphones",
    "category_id": 1,
    "description": "Optional description",
    "price": 599.0,
    "stock": 10,
    "enabled": true
  }
  ```

- **Product resource JSON** (from `ProductResource`):

  ```json
  {
    "id": 1,
    "name": "Wireless Headphones",
    "description": "Optional description",
    "price": 599.0,
    "stock": 10,
    "enabled": true,
    "category": {
      "id": 1,
      "name": "Electronics"
    },
    "created_at": "2025-01-01T00:00:00.000000Z",
    "updated_at": "2025-01-01T00:00:00.000000Z"
  }
  ```

---

### 5. Data model overview 🗄️

- **Category**
  - Fields: `id`, `name`, timestamps.
  - Relationship: `Category::products()` → `hasMany(Product::class)`.

- **Product**
  - Fields: `id`, `name`, `category_id`, `description`, `price`, `stock`, `enabled`, `deleted_at`, timestamps.
  - Traits: uses `SoftDeletes`.
  - Relationship: `Product::category()` → `belongsTo(Category::class)`.

Validation (form requests) ✅:
- `StoreProductRequest`
  - `name`: required, string, max 255
  - `category_id`: required, exists in `categories`
  - `description`: nullable, string
  - `price`: required, numeric, `min:0`
  - `stock`: required, integer, `min:0`
  - `enabled`: required, boolean
- `StoreCategoryRequest`
  - `name`: required, string, max 255

Seeding 🌱:
- Factories generate realistic dummy data (`CategoryFactory`, `ProductFactory`).
- `DatabaseSeeder`:
  - Seeds one admin user (`admin@example.com` / `password`).
  - Seeds categories and products for quick testing.

---

### 6. Excel export 📊

- Package: `maatwebsite/excel`
- Command to install (already included for this project):

  ```bash
  composer require maatwebsite/excel
  ```

- Export class: `app/Exports/ProductsExport.php`
  - Implements `FromCollection`, `WithHeadings`, `WithMapping`.
  - Columns: `ID, Name, Category ID, Category Name, Description, Price, Stock, Enabled, Created At`.
- Controller: `Admin\ProductController::export()` calls `Excel::download(new ProductsExport(), 'products.xlsx')`.
- UI: **“Export Excel”** button on `/admin/products` triggers the download.

---

### 7. Testing ✅

Run all tests:

```bash
php artisan test
```

Included tests:
- **Unit** 🧪
  - `tests/Unit/ProductApiTest.php`
    - Ensures authenticated users (HTTP Basic) can list products and receive a resource collection.
- **Feature** 🔍
  - `tests/Feature/AdminProductTest.php`
    - `/` redirects to `/admin/products`.
    - `/admin/products` loads and lists products.
  - `tests/Feature/ExampleTest.php`
    - Confirms base redirect behaviour.

All existing tests are passing.

---

### 8. Assumptions and design choices 💭

- **Authentication strategy** 🔐
  - Web admin dashboard is intentionally left **unauthenticated** for simplicity; it can be placed behind web‑server auth (e.g. Nginx basic auth) in a real deployment.
  - API uses **HTTP Basic Auth** instead of Sanctum/Passport to keep the assessment lightweight while still enforcing authenticated access.

- **Soft deletes** ♻️
  - **Products** use `SoftDeletes` to allow recovery and avoid losing data.
  - **Categories** use hard delete to keep the implementation simple. Products that reference deleted categories can still be soft‑deleted safely.

- **Front‑end stack** 🎨
  - Blade templates with Tailwind CSS and Alpine.js for a modern but simple UI.
  - Create/edit actions for products and categories are done with **modals** to avoid full page reloads and keep the UX snappy.

- **Currency & formatting** 💰
  - Prices are stored as numeric values in the database and displayed in the UI with the `RM` currency prefix and two decimal places.
  - Tables use pagination-aware row numbering (not database IDs) to keep lists visually ordered.

- **API representation** 📦
  - Uses Laravel `ProductResource` to clearly define the JSON shape, making it easier to version and document the API without adding Swagger.

- **Testing & CI friendliness** 🤖
  - Vite assets are only loaded when `public/build/manifest.json` exists, so tests and CLI usage work without a front‑end build step.

