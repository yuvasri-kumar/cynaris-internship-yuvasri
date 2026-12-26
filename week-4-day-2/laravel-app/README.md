# Week 4 Day 2 — REST API + Sanctum

## Five JSON endpoints
- `GET /api/tasks` — list (paginated)
- `POST /api/tasks` — create
- `GET /api/tasks/{task}` — show
- `PUT /api/tasks/{task}` — update
- `DELETE /api/tasks/{task}` — delete (204)

## Setup
1. `composer install`, copy `.env.example` to `.env`, create `database/database.sqlite`.
2. `php artisan key:generate`
3. `php artisan install:api` (Laravel 12 command installs/configures Sanctum and API routing).
4. Ensure `Task` migration/model/resource/controller/routes from this folder are present.
5. `php artisan migrate`
6. Create a token for an authenticated user: `$user->createToken('week4-api')->plainTextToken`.
7. Send `Accept: application/json` and `Authorization: Bearer YOUR_TOKEN`.

## HTTP status codes
- 200 list/show/update, 201 create, 204 delete, 401 unauthenticated, 404 missing resource, 422 validation errors.
- Laravel's default CORS config is in `config/cors.php` when published. Restrict allowed origins to your frontend domain in production; do not use `*` with credentials.
- Add `HasApiTokens` to `App\\Models\\User` after Sanctum installation.
- For cross-origin SPA cookie auth, configure Sanctum stateful domains and credentialed CORS; for this practical, personal access bearer tokens are demonstrated.
