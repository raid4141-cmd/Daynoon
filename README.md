# Sharing — المشترك

![PHP](https://img.shields.io/badge/PHP-8.3+-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green)
![Tests](https://img.shields.io/badge/tests-passing-brightgreen)

Arabic RTL installment management system built with Laravel, Blade, and Tailwind CSS.

**Repository:** [github.com/YOUR_USERNAME/Sharing](https://github.com/YOUR_USERNAME/Sharing)

> After renaming the GitHub repository to **Sharing**, update `YOUR_USERNAME` in this README and in `composer.json` / `package.json` repository fields.

## About

**Sharing** (المشترك) helps you manage customers, contracts, installments, and payments with:

- Arabic RTL interface with dark mode
- Dashboard with statistics and overdue alerts
- Customer, contract, installment, and payment management
- Reports by day, month, and year (print-ready)
- Activity log and configurable settings
- WhatsApp contact links for customers
- PWA support for iPhone, iPad, and mobile install

## Requirements

- PHP 8.3+
- Composer
- Node.js 20+
- SQLite (default)
- PHP GD extension (for icon generation)

## Setup

```bash
composer run setup
```

Or step by step:

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan icons:generate
npm install
npm run build
php artisan serve
```

Open [http://127.0.0.1:8000/login](http://127.0.0.1:8000/login)

Default admin (after seeding):

- Email: `admin@sharing.test`
- Password: `password`

## Branding

Application branding is centralized in:

| Location | Purpose |
|---|---|
| `config/branding.php` | Arabic/English names, taglines, export and backup prefixes |
| `.env` | `APP_NAME`, `BRAND_NAME_AR`, `BRAND_NAME_EN`, `BRAND_COPYRIGHT` |
| Settings page | Editable company display names at runtime |
| `app/Support/branding.php` | Helpers: `brand_title()`, `brand_export_filename()`, `brand_backup_filename()` |

Export and backup filenames use the `sharing` prefix.

Regenerate favicon, PWA icons, and splash screens:

```bash
php artisan icons:generate
```

## Development

```bash
composer dev
```

Run tests:

```bash
composer test
npm run build
```

Production:

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
composer run optimize
```

## GitHub rename

To rename the repository to **Sharing**:

1. GitHub → Settings → General → Repository name → `Sharing`
2. Update local remote: `git remote set-url origin https://github.com/YOUR_USERNAME/Sharing.git`
3. Replace `YOUR_USERNAME` in README and package metadata

## License

MIT — Sharing (المشترك)
