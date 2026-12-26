# Week 4 Day 4 — Testing and Debugging

## Install tools
```bash
composer require --dev barryvdh/laravel-debugbar
php artisan vendor:publish --provider="Barryvdh\\Debugbar\\ServiceProvider"
```
Keep `DEBUGBAR_ENABLED=false` in production. Debugbar can expose queries and request data, so never enable it publicly.

## Tests
```bash
php artisan test
```
The sample test file demonstrates homepage and CRUD assertions. For a fully integrated authentication test suite, install Breeze in this project as in Day 1, then replace the registration/login redirect checks with valid POST registration/login tests using `RefreshDatabase`. Do not report a 100% pass rate until `php artisan test` has actually passed in your environment.

## Debugging and logs
- `dump($value)` displays a value and continues execution.
- `dd($value)` displays a value and stops execution; remove it before commit.
- `logger()->info('Task created', ['task_id' => $task->id]);`
- Inspect `storage/logs/laravel.log`.
- Use `DB::listen(...)` temporarily to inspect query count; remove diagnostic listeners before production.
