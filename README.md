# Mosaic POS From Arrays to Eloquent

Mosaic POS is a four-page Laravel 13 project created for IT0049 TFA6. It upgrades the TFA5 foundation from temporary controller arrays to a real SQLite database powered by migrations, a seeder, and Eloquent models.

## Required pages

- `/` - database overview with live customer and user counts
- `/about` - migration-to-Blade data flow
- `/customers` - customer records retrieved through the `Customer` model
- `/users` - staff records retrieved through the `User` model

## Database design

The `customers` table contains `full_name`, `email`, `phone`, and timestamps. The `users` table contains a unique `username`, `full_name`, and timestamps. `DatabaseSeeder` creates five records in each table.

## Requirements

- PHP 8.3 or newer
- Composer
- PHP SQLite extension

## Local setup

```powershell
git clone https://github.com/VincentLuke2002/laravel-pos-tfa6.git
cd laravel-pos-tfa6
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item database\database.sqlite -ItemType File -Force
php artisan migrate:fresh --seed
php artisan serve --port=8086
```

Open `http://127.0.0.1:8086`.

## Project structure

- `database/migrations` defines the customer and user schemas.
- `database/seeders/DatabaseSeeder.php` creates the ten required sample records.
- `app/Models/Customer.php` and `app/Models/User.php` provide Eloquent access.
- `app/Http/Controllers/CustomerController.php` and `UserController.php` retrieve model collections.
- `resources/views` contains the shared layout and four pages.
- `public/css/app.css` contains the responsive Mosaic interface.

## Verification

```powershell
php artisan route:list
php artisan test
vendor\bin\pint --test
```
