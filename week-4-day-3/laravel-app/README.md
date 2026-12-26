# Week 4 Day 3 — Production Deployment

This folder contains a production environment template and Hostinger deployment guide.

## Before deployment
- Set `APP_ENV=production` and `APP_DEBUG=false`.
- Generate a unique key with `php artisan key:generate` on the production environment.
- Configure database, mail, session, cache and HTTPS URL.
- Never upload `.env.example` as `.env` or commit production secrets.

## Optimization commands
```bash
php artisan optimize
php artisan config:cache
php artisan route:cache
php artisan view:cache
```
Clear stale caches with `php artisan optimize:clear` before rebuilding.

## Hostinger
Follow `deploy/README-HOSTINGER.md`. The live URL and FTP/SSH credentials are account-specific, so they must be supplied by the project owner at deployment time. This package does not claim a live deployment has been performed.
