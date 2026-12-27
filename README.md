# StockPilot: inventory and stock management

Tracks products, purchases, sales and stock levels, and warns when something runs low.

**Built with:** PHP 8.3+, Laravel 13, MySQL, Blade, Bootstrap 5

![Product page](docs/screenshot.png)

## Features

- Products with SKU, category, supplier, price and reorder level
- Purchases, sales and stock adjustments, with a full history of who changed what
- Low-stock alerts on the dashboard and as a product filter
- Code 128 barcodes, printable labels, and search that opens a product when you scan its barcode
- Movement report with date and type filters. Stock and movements export as PDF, Excel or CSV
- Admin and staff roles. Staff record purchases and sales. Only an admin changes products, lists, users and adjustments

## How the code works

| Part | File | What it does |
| --- | --- | --- |
| Stock changes | `app/Support/StockService.php` | The only code that changes a stock level. |
| Products | `app/Http/Controllers/ProductController.php` | Search, forms, barcodes and labels. |
| Categories and suppliers | `app/Http/Controllers/ListController.php` | One controller serves both, because the screens are the same. |
| Reports | `app/Http/Controllers/ReportController.php` | The page and the export share one filtered query, so they always match. |
| File exports | `app/Support/Export.php` | Turns rows into CSV, Excel or PDF, and stops text from running as a spreadsheet formula. |
| Roles | `app/Http/Middleware/RequireRole.php` | Used as `role:admin` in `routes/web.php`. |

What happens when a sale is recorded:

1. `ProductController::move()` checks the input.
2. `StockService::move()` starts a transaction and locks the product row.
3. If the sale would make stock negative, it stops with an error and nothing is saved.
4. Otherwise it saves the new stock level and adds a row to `movements`, including the stock left afterwards.

The lock matters when two people sell the last item at the same time: the second sale waits, then sees that nothing is left. History rows are never edited. A mistake is corrected with an adjustment, which needs a reason.

Database: `categories` and `suppliers` -> `products` -> `movements`, plus `users`.

## Run it

You need PHP 8.3 or newer (with `pdo_mysql`, `gd`, `zip` and `intl`), Composer and MySQL.

```
composer install
cp .env.example .env
php artisan key:generate
```

Create a MySQL database called `stockpilot`. In `.env`, fill in `DB_USERNAME`, `DB_PASSWORD` and a `SEED_PASSWORD` of your choice. Then:

```
php artisan migrate --seed
php artisan serve
```

Open http://localhost:8000 and log in as `admin@example.com` or `staff@example.com` with your `SEED_PASSWORD`. All sample data is made up.

## Tests

```
php artisan test
```

The tests use SQLite in memory (`pdo_sqlite`). The migrations and sample data were also run on MySQL 8.0.

## Limits

- One warehouse, and one product per purchase or sale entry (no multi-line invoices).
