# Elsewhere Travel

A responsive tourism starter site built with Laravel 10, Blade, and Vite. Visitors can browse destinations and small-group trips, read detail pages, learn about the company, and send an inquiry.

## Get started

Requirements: PHP 8.1+, Composer, Node.js, and npm.

1. Install dependencies:

   ```sh
   composer install
   npm install
   ```

2. Create your local environment file and app key (PowerShell):

   ```powershell
   if (!(Test-Path .env)) { Copy-Item .env.example .env }
   php artisan key:generate
   ```

3. Configure a database in `.env`. For a quick local SQLite setup, set `DB_CONNECTION=sqlite` and create the file if it does not exist:

   ```powershell
   if (!(Test-Path database\database.sqlite)) { New-Item -ItemType File database\database.sqlite }
   ```

4. Create the tables and sample content, then build the frontend:

   ```sh
   php artisan migrate --seed
   npm run build
   ```

5. Start the development server:

   ```sh
   php artisan serve
   ```

The sample destinations and trip packages are managed by `DatabaseSeeder`; rerun `php artisan db:seed` to add or refresh them. Contact form submissions are validated and saved to `contact_inquiries`. The seeded photography is served by Unsplash, so those images require an internet connection.

## Importing the MySQL schema

For a MySQL or MariaDB setup, import `database/tourismproject.sql` into phpMyAdmin or run it with the MySQL client. The script creates the `tourismproject` database, Laravel framework tables, tourism tables, sample destinations and trips, and records the existing migrations. Set `DB_CONNECTION=mysql` and `DB_DATABASE=tourismproject` in `.env`, then set the database host and credentials for your environment. Import into a new database to preserve any existing data.

## Tourism content

- `Destination` stores destination copy, image URLs, location labels, and homepage featuring/order.
- `TourPackage` belongs to a destination and stores trip descriptions, durations, prices, and featuring/order.
- `ContactInquiry` stores visitor contact messages.

Public pages are available at `/`, `/destinations`, `/trips`, `/about`, and `/contact`. Destination and trip detail pages use their slugs.

## Checks

```sh
php artisan test
npm run build
```
