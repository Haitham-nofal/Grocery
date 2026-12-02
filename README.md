# Grocery

Grocery e-commerce REST API built with Laravel (catalog, cart, checkout, orders).
Built in a backend team coordinating with a frontend team through feature branches and reviewed pull requests.

## Features I built

- Category, subcategory and product APIs with search and filtering, using the repository pattern (interface and implementation) and API Resources
- Shared JSON and pagination response trait, and validation with Form Requests
- Low-stock alerts: a product observer detects when quantity drops to 10 or less, dispatches a queued job (3 tries), and the job sends an email
- Order history and a reorder endpoint that returns the cart data
- Admin reports: sales (total sales, orders, average order value, monthly trend, payment breakdown), orders, inventory, delivery SLA and customers, using SQL aggregation
- Admin login middleware

## Tech stack

PHP 8.2, Laravel 12, MySQL, Laravel Sanctum, Laravel Scout, spatie/laravel-permission, queues (database driver)

## Setup

```bash
git clone <repo-url> grocery
cd grocery
composer install
cp .env.example .env
php artisan key:generate
# set DB_*, MAIL_* in .env, then:
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Run the queue worker so low-stock emails are sent:

```bash
php artisan queue:work
```

## Development settings

- The low-stock email goes to the address in `mail.admin_address` (falls back to a development email in the job). Set your own admin address in `.env` and config before using it for real.
- `SCOUT_DRIVER` is set to `null` or `meilisearch` in the example env; pick the one you run.

## Example endpoints

| Method | Endpoint | Description |
| --- | --- | --- |
| GET | /orders/history | Order history |
| POST | /orders/{order}/reorder | Reorder a previous order into the cart |

The full list of routes is in `routes/api.php`.

## Scope note

This is a team project. The admin dashboard (services, delivery, support, promotions) was written by teammates and is not part of my contribution.
