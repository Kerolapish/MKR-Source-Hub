# MKR Source Hub

An agritech sourcing and contractor management system for **MKR Hartamas Sdn. Bhd.** The Laravel 12 application provides a dashboard, hardware catalog, supplier contacts, a priced bill-of-materials builder, and contractor project history.

## Laravel application

The Laravel version lives in `laravel/`. The original PHP version remains at the repository root so it can keep running while the Laravel version is tested.

### Requirements

- PHP 8.2 or newer with `pdo_mysql`, `mbstring`, `openssl`, and `zip`
- Composer 2
- MySQL or MariaDB
- XAMPP Apache and MySQL for the included local setup

Node/npm is not required for this app's current UI; Tailwind CSS and Lucide are loaded from their CDNs.

### Local setup

1. Start Apache and MySQL in the XAMPP Control Panel.
2. Keep the existing `mkr_source_hub` database. It already contains the tables and data used by the legacy app.
3. If `laravel/.env` does not exist, create it from the example and generate an application key:
   ```powershell
   Set-Location laravel
   Copy-Item .env.example .env
   php artisan key:generate
   ```
   Configure the database settings in `laravel/.env`:
   ```dotenv
   APP_URL=http://localhost/MKR-Source-Hub/laravel/public
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=mkr_source_hub
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. From the `laravel/` directory, install PHP dependencies if needed:
   ```powershell
   composer install
   ```
   If Composer reports that ZIP support is missing, enable `extension=zip` in XAMPP's `php.ini` and reopen the terminal.
5. Open the Laravel version at [http://localhost/MKR-Source-Hub/laravel/public/](http://localhost/MKR-Source-Hub/laravel/public/). The original app remains available at [http://localhost/MKR-Source-Hub/](http://localhost/MKR-Source-Hub/).

The Laravel models use the existing `suppliers`, `hardware_items`, `contractors`, `projects`, and `contractor_projects` tables. Migration guards preserve tables that already exist; do not run `migrate:fresh` against the shared database.

For a brand-new database, import `sql/schema.sql` to create the full schema and sample records. For an existing installation, run `sql/migrations/001_preserve_contractor_project_history.sql` once if it has not already been applied.

### Tests

From `laravel/`, run:

```powershell
php artisan test
```

Tests use an in-memory SQLite database and do not write to the shared MySQL database.

## Legacy PHP application

The original PHP version is retained at the repository root during the Laravel migration. It uses PDO and the same MySQL database. Its main pages are `index.php`, `sourcing.php`, and `contractors.php`.

## License

Internal project for MKR Hartamas Sdn. Bhd.
