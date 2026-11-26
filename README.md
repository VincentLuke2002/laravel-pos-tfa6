# Northstar POS Laravel Foundations

Northstar POS is a four-page Laravel 13 project created for IT0049 TFA5. It demonstrates Laravel routing, controllers, Blade layouts, and temporary static-array data before a real database is introduced.

## Required pages

- `/` - landing page
- `/about` - project overview
- `/customers` - five customer records from a static PHP array
- `/users` - five staff records from a static PHP array

The customer and user views use Blade `@foreach` loops to render the records supplied by their controllers.

## Requirements

- PHP 8.3 or newer
- Composer

## Run locally

Open this folder in VS Code and run:

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan serve --port=8083
```

Open `http://localhost:8083` in a browser.

The project uses static arrays for the assignment pages, so no database setup is required.

## Project structure

- `routes/web.php` registers all four routes.
- `app/Http/Controllers/PageController.php` handles the landing and about pages.
- `app/Http/Controllers/CustomerController.php` contains the temporary customer array.
- `app/Http/Controllers/UserController.php` contains the temporary staff array.
- `resources/views/layouts/app.blade.php` provides the shared page structure and navigation.
- `resources/views/pages` contains the landing and about views.
- `resources/views/customers/index.blade.php` displays customers with `@foreach`.
- `resources/views/users/index.blade.php` displays staff with `@foreach`.
- `public/css/app.css` contains the responsive visual design.

## Verify the project

```powershell
php artisan route:list
php artisan test
```
