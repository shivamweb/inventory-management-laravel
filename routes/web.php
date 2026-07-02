<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\InwardController;
use App\Http\Controllers\ManageController;
use App\Http\Controllers\MaterialController;
use Illuminate\Support\Facades\Route;

// Landing page redirects to the manage screen, which is the primary dashboard.
Route::get('/', fn () => redirect()->route('manage.index'));

// Manage page (Step 3) — lists all materials with current balance and controls.
Route::get('/manage', [ManageController::class, 'index'])->name('manage.index');

// CRUD for the category master (Step 1.1).
Route::resource('categories', CategoryController::class)->except(['show']);

// CRUD for the materials table (Step 1.2 / 1.3).
Route::resource('materials', MaterialController::class)->except(['show']);

// Inward/outward entry (Step 2) + AJAX helper for cascading material dropdown.
Route::get('/inwards', [InwardController::class, 'index'])->name('inwards.index');
Route::get('/inwards/create', [InwardController::class, 'create'])->name('inwards.create');
Route::post('/inwards', [InwardController::class, 'store'])->name('inwards.store');
Route::get('/api/categories/{category}/materials', [InwardController::class, 'materialsByCategory'])
    ->name('categories.materials');
