# GROCLY - E-Commerce Platform

## Project Architecture

### Frontend
```
resources/views/        → Blade templates (UI pages)
resources/css/          → Stylesheets
resources/js/           → JavaScript
public/                 → Compiled assets, entry point (index.php)
product_image/          → Product images
package.json            → Node.js dependencies
vite.config.js          → Vite bundler config
```

### Backend
```
app/Http/Controllers/   → Controllers (Admin, Auth, Trader)
app/Models/             → Eloquent models (User, Product, Order, etc.)
app/Services/           → Business logic services (Apex, etc.)
app/Http/Middleware/    → Middleware (AdminOnly, etc.)
app/Mail/               → Mail classes
app/Helpers/            → Helper functions
routes/web.php          → Web routes
config/                 → Configuration (database, apex, auth, etc.)
bootstrap/              → App bootstrapping
storage/                → Logs, cache, sessions
tests/                  → PHPUnit tests
vendor/                 → Composer dependencies
artisan                 → CLI entry point
composer.json           → PHP dependencies
```

### Database
```
database/migrations/    → Schema migrations
database/seeders/       → Data seeders
database/factories/     → Model factories
database/sql/           → Raw SQL schema files
```

### Infrastructure
```
.env                    → Environment configuration
Docker (adb-free)       → Oracle DB + ORDS + APEX container
Oracle Instant Client   → OCI8 connection (wallet-based)
```

## Tech Stack
- **Framework:** Laravel 11 (PHP 8.4)
- **Database:** Oracle Autonomous Database (ATP) via OCI8
- **Frontend:** Blade templates, Vanilla JS, CSS
- **APEX:** Oracle APEX 24.2 (Admin dashboard, Trader report)
- **Server:** Nginx + PHP-FPM (via Herd)

## Key Flows
- **Customer:** Browse products → Cart → Checkout → Order
- **Trader:** Manage products → View orders → Reports
- **Admin:** Manage traders → Approve registrations → APEX dashboard (Analytics)
