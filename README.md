# 6CS056-Workshop — Training Institute Management System

Complete Week 1 to Week 6 workshop implementations for **6CS056 Advanced Full Stack Development** using **Laravel 13**, **Eloquent ORM**, **Blade**, **Fetch API**, and **Tailwind CSS v4**.

## Branches

| Branch | Week | Topic |
|---|---|---|
| `Workshop1` | Week 1 | Basic Student & Course CRUD with Route Closures & Validation |
| `Workshop2` | Week 2 | MVC Refactor: Controllers, Form Requests, Resource Routes, Casts/Accessors, Layouts & Partials |
| `Workshop3` | Week 3 | REST API: `routes/api.php`, API Controllers, API Resources (`StudentResource`, `CourseResource`), Form Requests |
| `Workshop4` | Week 4 | Authentication, Roles (`admin`/`user`), Course Ownership, `AdminSeeder`, `manage-course` Gate |
| `Workshop5` | Week 5 | RIA: Course AJAX Search & Student Server-Side Pagination (Debouncing + `AbortController`) |
| `Workshop6` | Week 6 | Mobile-First Responsive Styling with Tailwind CSS v4 & Vite |
| `main` | Latest | Mirrors `Workshop6` with repository overview |

## Quick Start

```bash
git checkout Workshop6
composer install
cp .env.example .env
php artisan key:generate
# Configure MySQL (WorkshopDB) or set DB_CONNECTION=sqlite in .env
php artisan migrate --seed
npm install && npm run build
php artisan serve
```

## Demo Admin Account (Seeded)
- **Email:** `admin@example.com`
- **Password:** `Admin@123`
