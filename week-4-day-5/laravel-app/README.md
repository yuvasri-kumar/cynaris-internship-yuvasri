# Week 4 Day 5 — Full-stack Capstone: HireHub Job Board

This Laravel project is the capstone implementation. It includes authentication scaffolding instructions, employer-owned job CRUD, public browsing, job applications, relational migrations, responsive-ready Blade views, and five feature tests.

## Install and run
1. `composer install`
2. Copy `.env.example` to `.env`, create `database/database.sqlite`, then run `php artisan key:generate`.
3. `composer require laravel/breeze --dev`
4. `php artisan breeze:install blade`
5. `npm install && npm run build`
6. `php artisan migrate`
7. `php artisan test`
8. `php artisan serve`

## Deliverables to add before final submission
- Add screenshots to `screenshots/`.
- Add your actual live demo URL after deployment.
- Confirm all tests pass locally.
- Update this README with your GitHub repository and PR links.
- Add an employer dashboard and authorized private resume-download endpoint if the client requires application management.
