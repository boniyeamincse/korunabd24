# News Website (Laravel + Blade)

This project is a Laravel-based news website starter with authentication, role management, and a custom homepage UI.

## Seeded Roles

The database seeder creates these roles:

- Super Admin
- Admin
- Editor
- Reporter/Author
- Moderator

## Demo Users (Created by Seeder)

All seeded users use password: `password`

- super.admin@news.local (Super Admin)
- admin@news.local (Admin)
- editor@news.local (Editor)
- reporter.author@news.local (Reporter/Author)
- moderator@news.local (Moderator)

## Quick Start

1. Install dependencies:

```bash
composer install
npm install
```

2. Configure environment:

```bash
cp .env.example .env
php artisan key:generate
```

3. Run migrations and seed roles/users:

```bash
php artisan migrate --seed
```

4. Start development servers:

```bash
composer run dev
```

## Seed Only (If Database Already Migrated)

```bash
php artisan db:seed
```

## Notes

- Roles and users are created idempotently, so you can run the seeder multiple times safely.
- Email verification is marked complete for all seeded demo users.