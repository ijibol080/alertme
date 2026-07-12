<?php

use App\Http\Controllers\Api\HazardApiController;
use App\Models\HazardCategory;
use Illuminate\Support\Facades\Route;

Route::get('/get_hazards', [HazardApiController::class, 'index'])->name('api.hazards.index');
Route::post('/add_hazard', [HazardApiController::class, 'store'])->name('api.hazards.store');
Route::get('/get_categories', fn () => HazardCategory::orderBy('name')->pluck('name'))->name('api.categories.index');
Route::get('/get_hazard_details', [HazardApiController::class, 'details'])->name('api.hazard-details.index');
Route::get('/get_location_name', [HazardApiController::class, 'locationName'])->name('api.location-name.show');
