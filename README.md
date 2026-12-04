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

## Email and trip requests

Set `TOURISM_CONTACT_EMAIL` to the real address that should receive contact messages and trip requests. Configure `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_ENCRYPTION`, and `MAIL_FROM_ADDRESS` for your mail provider in `.env`. Contact form messages are emailed to the travel team. Trip pages accept no-obligation requests with guest count and preferred date; requests are stored as `pending`, and no payment or confirmed booking is implied. The visitor and travel team receive email notifications when mail delivery is configured.

Run `php artisan migrate` after updating to create the `reservations` table. Existing MySQL installations should apply this migration instead of re-importing the full SQL dump.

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
