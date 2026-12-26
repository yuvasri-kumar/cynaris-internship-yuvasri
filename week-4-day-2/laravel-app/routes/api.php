<?php
use Illuminate\\Support\\Facades\\Route;
use App\\Http\\Controllers\\Api\\TaskController;
Route::middleware('auth:sanctum')->apiResource('tasks', TaskController::class);
