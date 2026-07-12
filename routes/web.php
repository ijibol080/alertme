<?php

use App\Http\Controllers\HazardController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::get('/dashboard', [HazardController::class, 'dashboard'])->name('dashboard');
Route::get('/hazards/categories', [HazardController::class, 'categories'])->name('hazards.categories');
Route::post('/hazards/categories', [HazardController::class, 'storeCategory'])->name('hazards.categories.store');
Route::delete('/hazards/categories/{category}', [HazardController::class, 'destroyCategory'])->name('hazards.categories.destroy');
Route::resource('hazards', HazardController::class)->except(['show']);

Route::post('/add_hazard.php', [\App\Http\Controllers\Api\HazardApiController::class, 'store']);
Route::get('/get_hazards.php', [\App\Http\Controllers\Api\HazardApiController::class, 'index']);
Route::get('/get_categories.php', fn () => \App\Models\HazardCategory::orderBy('name')->pluck('name'));
Route::get('/get_hazard_details.php', [\App\Http\Controllers\Api\HazardApiController::class, 'details']);
Route::get('/get_location_name.php', [\App\Http\Controllers\Api\HazardApiController::class, 'locationName']);
