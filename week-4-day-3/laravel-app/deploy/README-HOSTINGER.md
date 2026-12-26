# Hostinger deployment checklist

1. Create the MySQL database and database user in hPanel. Keep credentials private.
2. Upload the Laravel project so the web document root points to the project's `public/` directory. If hosting layout requires `public_html`, put Laravel application files outside `public_html` and copy only the contents of Laravel `public/` into `public_html`; update `index.php` paths to the application directory.
3. Upload `vendor/` after running `composer install --no-dev --optimize-autoloader` locally, or run Composer on the server if SSH/Composer is available.
4. Create production `.env` on the server; set `APP_ENV=production`, `APP_DEBUG=false`, correct `APP_URL`, database credentials, mail settings and a unique `APP_KEY`.
5. Set directories to 755 and files to 644. Ensure `storage/` and `bootstrap/cache/` are writable by the PHP process (Hostinger may require different ownership/group permissions; do not use 777).
6. Run `php artisan migrate --force`, `php artisan optimize`, `php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache`.
7. Test home, login, registration, CRUD, API, email and 404/500 handling over HTTPS.
8. For a new deployment, run `php artisan optimize:clear` before rebuilding caches if stale config/routes exist.

Do not commit or include `.env`, passwords, API tokens, or production database dumps in Git/ZIP.
