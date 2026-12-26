# Week 4 Day 1 — Laravel Breeze Authentication

## Features
- Laravel Breeze authentication scaffolding (register, login, logout).
- Phone number field on registration and users table.
- Three protected routes: `/dashboard`, `/profile`, `/account`.
- Remember-me checkbox is included in Breeze's login view after installation.
- Email verification uses `MustVerifyEmail` and `EmailVerificationRequest`.

## Setup
1. `composer install`
2. `copy .env.example .env` (Windows) or `cp .env.example .env`
3. Create an empty SQLite file: `database/database.sqlite`
4. `php artisan key:generate`
5. `php artisan breeze:install blade`
6. `npm install && npm run build`
7. Add `phone` to the users migration/model as shown here. If using a fresh Breeze install, merge the supplied User model and migration changes carefully.
8. `php artisan migrate`
9. Configure a mail transport in `.env` (for local testing use `MAIL_MAILER=log`); `php artisan serve`

## Important
Breeze generates the complete login/logout routes and views. In the generated `resources/views/auth/login.blade.php`, keep the `remember` checkbox and pass `$request->boolean('remember')` to `Auth::attempt` (Breeze's default implementation already does this). Set `APP_URL` correctly and configure real SMTP only for a real deployment. Never commit `.env`.
