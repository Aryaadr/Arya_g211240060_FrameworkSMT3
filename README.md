# Library Management — Laravel Framework Coursework

A semester-three framework programming exercise built with Laravel. The project explores routing, controllers, Blade views, database-backed management workflows and basic authentication through a library management example.

## Features

- Book management: listing, adding, editing and deleting records.
- Member management: listing, adding, editing and deleting records.
- Loan management: listing, adding, updating and deleting borrowing records.
- Login and logout flows.
- An authenticated library dashboard route.

## Tech stack

- PHP and Laravel
- Blade templates
- Composer
- Vite and npm
- Relational database

## Project structure

- `app/` — application logic and controllers.
- `routes/web.php` — web routes.
- `resources/` — templates and frontend resources.
- `database/` — database-related files.
- `tests/` — application tests.

## Getting started

Use a PHP version compatible with `composer.json`, plus Composer, Node.js, npm and a dedicated local development database.

```bash
git clone https://github.com/Aryaadr/Arya_g211240060_FrameworkSMT3.git
cd Arya_g211240060_FrameworkSMT3
composer install
npm install
```

Copy `.env.example` to `.env` and configure a local database connection before running:

```bash
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

Open the local URL printed in your terminal. Review the application's database setup and seed data if the pages require initial records.

## Scope

This is an academic learning project, not a production library service. It is intended to demonstrate fundamental Laravel framework programming and CRUD workflows.
