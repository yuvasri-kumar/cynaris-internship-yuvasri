<?php
use Illuminate\\Support\\Facades\\Route;use App\\Http\\Controllers\\JobController;use App\\Http\\Controllers\\ApplicationController;
Route::get('/',[JobController::class,'index'])->name('jobs.index');
Route::get('/jobs/create',[JobController::class,'create'])->middleware('auth')->name('jobs.create');
Route::post('/jobs',[JobController::class,'store'])->middleware('auth')->name('jobs.store');
Route::get('/jobs/{job}',[JobController::class,'show'])->name('jobs.show');
Route::get('/jobs/{job}/edit',[JobController::class,'edit'])->middleware('auth')->name('jobs.edit');
Route::put('/jobs/{job}',[JobController::class,'update'])->middleware('auth')->name('jobs.update');
Route::delete('/jobs/{job}',[JobController::class,'destroy'])->middleware('auth')->name('jobs.destroy');
Route::post('/jobs/{job}/applications',[ApplicationController::class,'store'])->name('applications.store');
require __DIR__.'/auth.php';
