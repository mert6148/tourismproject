# Elsewhere Travel

A responsive tourism starter site built with Laravel 10, Blade, Vite, and Python utilities. Visitors can browse destinations and small-group trips, read detail pages, learn about the company, and send an inquiry.

## Languages and technologies

- **PHP** — Laravel application, controllers, models, migrations, seeders, and Blade templates.
- **Blade / HTML** — server-rendered page layouts, components, and email views.
- **JavaScript** — frontend interactions and Vite entry points.
- **TypeScript** — a small number of typed frontend/support files.
- **Python** — optional API, scanner, and development/test command utilities.
- **CSS** — responsive site styling.
- **SQL** — database schema and sample-data scripts.

The project also includes Windows `.bat` and PowerShell scripts for setup and development tasks. It does not contain application source code written in Java or C#.

## Get started

Requirements: PHP 8.1+, Composer, Node.js,venv and npm.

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

On Windows, run `composer.bat` from the project directory (or double-click it) to install the locked PHP and npm dependencies, create `.env` only if missing, generate `APP_KEY` only when blank, and build frontend assets. It does not run database migrations or seeders. Run `composer.bat --help` to see options; regular Composer commands can still be passed through, for example `composer.bat audit`.

## Application status command

Run `php artisan app:status` from the project root to check the application name, environment, cache driver, app-key presence, and database connectivity. It is a read-only Artisan command and does not run PowerShell or accept arbitrary command input.

## Cache storage

The cache backend is selected with `CACHE_DRIVER` in `.env`. Use `file` for local development (the default) or `database` to store cache entries and locks in the configured database. The database cache tables are created by `php artisan migrate`. Optional `CACHE_TABLE`, `CACHE_CONNECTION`, and `CACHE_LOCK_CONNECTION` settings let you select the cache table and database connections; `CACHE_PATH` can override the file cache directory. After changing cache settings in a deployment with cached configuration, run `php artisan config:cache`.

## Python admin desktop

The optional `static/static.py` desktop client uses Python's built-in Tkinter UI and HTTPS JSON requests to manage destinations and tour packages, change reservation statuses, and review or delete contact inquiries. No additional Python package is required. The Laravel API only issues two-hour admin tokens to the account whose email exactly matches `ADMIN_EMAIL`; tokens are held in memory, revoked on successful sign-out, and expire after two hours.

1. Run `php artisan migrate`, set `ADMIN_EMAIL` in `.env`, and clear cached configuration with `php artisan config:clear`.
2. Create the admin user using `php artisan tinker` and `\App\Models\User::create(['name' => 'Site Admin', 'email' => 'admin@example.com', 'password' => \Illuminate\Support\Facades\Hash::make('use-a-unique-password')]);`. Set `ADMIN_EMAIL` to that same email. Do not commit credentials.
3. Start Laravel with `php artisan serve`, then launch the client from the project root using `python .\static\static.py`. Use `http://127.0.0.1:8000` only for local development; remote connections require HTTPS.

## Python request and toolchain API

The separate Python API validates registration/login request shapes and serves read-only .NET/Java command metadata. It does not create accounts, authenticate users, install toolchains, or execute commands. Its server binds to `127.0.0.1:8001`.

```powershell
.\.venv\Scripts\python.exe -m pip install -r requirements-python.txt
.\.venv\Scripts\python.exe app.py
```

Available endpoints: `GET /health`, `GET /api/commands`, `GET /api/commands/dotnet`, `GET /api/commands/java`, `POST /api/requests/register/validate`, and `POST /api/requests/login/validate`. Command definitions live in `routes/command_data.py`.

The checked environment already has .NET SDK `11.0.100`; Java is currently JRE `1.8.0_351`, and `javac` is not on `PATH`. No SDK/JDK installer was run. For system-wide installation, use the official [Microsoft .NET 11 SDK download](https://dotnet.microsoft.com/en-us/download/dotnet/11.0) and [Eclipse Temurin JDK 25 LTS downloads](https://adoptium.net/temurin/releases/?version=25). After installing JDK, open a new terminal and verify with `java -version` and `javac -version`.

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

## Composer security audit

Audit run on **2026-12-04** with `composer audit --no-interaction` exited with code `1`. It reported **27 advisories affecting 1 package**, `laravel/framework` **v10.50.5** (the project currently requires `^10.0`).

Severity reported by Composer: **3 high**, **19 medium**, **4 low**, **0 critical**, and **1 without a severity value**. Two entries have no CVE assigned. These are point-in-time results from the installed lock file; rerun the command after dependency changes.

| Severity | Composer advisory | CVE | Upstream advisory |
|---|---|---|---|
| High | `PKSA-7567-ypy7-f3yn` | `CVE-2026-142610` | [GHSA-c25c-x5r7-2v5m](https://github.com/advisories/GHSA-c25c-x5r7-2v5m) |
| Low | `PKSA-sgm8-1xcp-bj7c` | `CVE-2026-142622` | [GHSA-ww2c-pqp9-rvrq](https://github.com/advisories/GHSA-ww2c-pqp9-rvrq) |
| Medium | `PKSA-sr9t-nhyt-2gqs` | `CVE-2026-142637` | [GHSA-ch34-gjmh-c4hp](https://github.com/advisories/GHSA-ch34-gjmh-c4hp) |
| Medium | `PKSA-16fm-tg19-kz9f` | `CVE-2026-142644` | [GHSA-h84h-g58v-xg2h](https://github.com/advisories/GHSA-h84h-g58v-xg2h) |
| Medium | `PKSA-7fhc-d1t3-wccc` | `CVE-2026-142649` | [GHSA-h2hg-mfj4-rg7q](https://github.com/advisories/GHSA-h2hg-mfj4-rg7q) |
| Medium | `PKSA-nrwf-drgv-dtyn` | `CVE-2026-142643` | [GHSA-wwq3-m3j5-wv66](https://github.com/advisories/GHSA-wwq3-m3j5-wv66) |
| Medium | `PKSA-6gnv-zb3x-x4nv` | `CVE-2026-142624` | [GHSA-f3ph-5p6j-34xr](https://github.com/advisories/GHSA-f3ph-5p6j-34xr) |
| Medium | `PKSA-zqv1-wb2k-m778` | `CVE-2026-142623` | [GHSA-cgwv-q695-mj8g](https://github.com/advisories/GHSA-cgwv-q695-mj8g) |
| Medium | `PKSA-c3qv-pyjx-rn63` | `CVE-2026-142642` | [GHSA-hv67-wfqj-w9xv](https://github.com/advisories/GHSA-hv67-wfqj-w9xv) |
| Medium | `PKSA-4zx3-v5y3-4kd2` | `CVE-2026-142641` | [GHSA-hxc4-wvjf-r59p](https://github.com/advisories/GHSA-hxc4-wvjf-r59p) |
| Medium | `PKSA-3x2y-3rbt-8qtd` | `CVE-2026-142638` | [GHSA-9966-43cq-4mpr](https://github.com/advisories/GHSA-9966-43cq-4mpr) |
| Medium | `PKSA-4wqj-2k6d-zyg3` | `CVE-2026-142648` | [GHSA-gvpq-g4gw-8p4x](https://github.com/advisories/GHSA-gvpq-g4gw-8p4x) |
| Medium | `PKSA-xggw-63vc-6cjz` | `CVE-2026-142625` | [GHSA-cvfq-f547-rv2g](https://github.com/advisories/GHSA-cvfq-f547-rv2g) |
| Medium | `PKSA-gzfy-jkc7-87gz` | `CVE-2026-142650` | [GHSA-hmj2-jgmw-v4m4](https://github.com/advisories/GHSA-hmj2-jgmw-v4m4) |
| Medium | `PKSA-2jm5-zg8t-gmsk` | `CVE-2026-142635` | [GHSA-559m-v249-7qw2](https://github.com/advisories/GHSA-559m-v249-7qw2) |
| Low | `PKSA-zz6c-99qn-3hnd` | `CVE-2026-142626` | [GHSA-5xc4-gpwg-p8wq](https://github.com/advisories/GHSA-5xc4-gpwg-p8wq) |
| Medium | `PKSA-qvhs-ry2j-51w5` | `CVE-2026-142634` | [GHSA-6pxv-c29g-cc5h](https://github.com/advisories/GHSA-6pxv-c29g-cc5h) |
| Medium | `PKSA-ckqv-7yzv-gvdp` | `CVE-2026-142636` | [GHSA-vfxr-r8f8-gfmp](https://github.com/advisories/GHSA-vfxr-r8f8-gfmp) |
| Medium | `PKSA-ttj4-387d-f4dg` | `CVE-2026-142645` | [GHSA-v5ch-g375-82r6](https://github.com/advisories/GHSA-v5ch-g375-82r6) |
| Medium | `PKSA-z7tc-rpn4-1cc2` | `CVE-2026-142647` | [GHSA-6rv8-qj5v-p8ch](https://github.com/advisories/GHSA-6rv8-qj5v-p8ch) |
| Medium | `PKSA-nbbk-znnv-3y2b` | `CVE-2026-142611` | [GHSA-cq3g-fj94-c8p3](https://github.com/advisories/GHSA-cq3g-fj94-c8p3) |
| High | `PKSA-273f-gxck-7gpy` | `CVE-2026-142612` | [GHSA-8h64-cpq2-9h2g](https://github.com/advisories/GHSA-8h64-cpq2-9h2g) |
| Low | `PKSA-yxbx-3c9s-cjt9` | `CVE-2026-128083` | [GHSA-63hm-g96r-2m2q](https://github.com/advisories/GHSA-63hm-g96r-2m2q) |
| Low | `PKSA-d5tc-s1qs-h781` | `CVE-2026-102279` | [GHSA-jh5r-qr3c-85q8](https://github.com/advisories/GHSA-jh5r-qr3c-85q8) |
| Medium | `PKSA-m5cs-t1y6-qpcs` | None | [GHSA-crmm-hgp2-wgrp](https://github.com/advisories/GHSA-crmm-hgp2-wgrp) |
| High | `PKSA-3r5d-mb8f-1qw9` | None | [GHSA-5vg9-5847-vvmq](https://github.com/advisories/GHSA-5vg9-5847-vvmq) |
| Unspecified | `PKSA-mdq4-51ck-6kdq` | `CVE-2026-48019` | [Laravel GHSA-5vg9-5847-vvmq](https://github.com/laravel/framework/security/advisories/GHSA-5vg9-5847-vvmq) |

## Checks

```sh
composer audit
php artisan test
npm run build
```
