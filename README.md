# DE — AI Sales & Automation Solutions

Production-oriented corporate website and content management system for DE, built with Laravel 12, Filament 5, Tailwind CSS 4, Livewire, Alpine.js, and MySQL/SQLite.

## Included in this first release

- Arabic-first public website with native RTL, English switching, and light/dark themes
- Services and product landing pages managed from Filament
- Private demo requests and contact messages
- Rate-limited, validated forms with CSRF protection
- Filament admin dashboard with services, products, leads, messages, and settings
- Secure admin-only access and an interactive administrator creation command
- Seeded DE services, products, contact details, and SEO-ready page metadata
- Feature tests for public pages and lead submission

## Local installation

Requirements: PHP 8.2+, Composer 2, Node.js 20+, and SQLite or MySQL.

```bash
git clone https://github.com/abdulazizalsari/de.git
cd de
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
npm install
npm run build
php artisan de:make-admin
php artisan serve
```

Public website: `http://127.0.0.1:8000`

Administration: `http://127.0.0.1:8000/admin`

## MySQL configuration

Set these values in `.env` before running migrations:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=de
DB_USERNAME=your_database_user
DB_PASSWORD=your_secure_password
```

## Hostinger deployment

1. Point the web root to the Laravel `public` directory.
2. Use PHP 8.2 or newer and enable the Laravel-required PHP extensions.
3. Configure production `.env` values and never commit that file.
4. Run `composer install --no-dev --optimize-autoloader`.
5. Run `npm ci && npm run build` during deployment.
6. Run `php artisan migrate --force`.
7. Run `php artisan storage:link`.
8. Run `php artisan optimize`.
9. Create the first administrator with `php artisan de:make-admin`.
10. Configure a cron job to run `php artisan schedule:run` every minute when scheduled jobs are added.

## Quality checks

```bash
php artisan test
./vendor/bin/pint --test
npm run build
```

## Security notes

- There is no public customer registration or public customer login.
- Admin accounts are created manually and must use a strong unique password.
- Product applications such as CRM, accounting, and store chat remain separate projects with separate databases and authentication.
- Set `APP_DEBUG=false`, secure cookies, HTTPS, database backups, and a real mail provider in production.

## Contact

DE — Konya, Türkiye  
Phone and WhatsApp: +90 552 899 99 08
