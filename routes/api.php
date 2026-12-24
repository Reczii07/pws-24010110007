<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CityController;
use App\Http\Controllers\Api\DistrictController;
use App\Http\Controllers\Api\ProvinceController;
use Illuminate\Support\Facades\Route;

// Autentikasi (Modul 11)
Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('refresh', [AuthController::class, 'refresh']);

    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

// Resource: wajib login (auth:api)
Route::middleware('auth:api')->group(function () {
    // Semua user yang login boleh membaca (termasuk route relasi)
    Route::apiResource('provinces', ProvinceController::class)->only(['index', 'show']);
    Route::apiResource('cities', CityController::class)->only(['index', 'show']);
    Route::apiResource('districts', DistrictController::class)->only(['index', 'show']);
    Route::get('provinces/{province}/cities', [CityController::class, 'byProvince']);
    Route::get('cities/{city}/districts', [DistrictController::class, 'byCity']);

    // Hanya admin yang boleh menulis provinces
    Route::middleware('can:manage-provinces')->group(function () {
        Route::apiResource('provinces', ProvinceController::class)->except(['index', 'show']);
    });

    // Hanya admin yang boleh restore cities & districts
    Route::middleware('can:restore-regions')->group(function () {
        Route::post('cities/{id}/restore', [CityController::class, 'restore']);
        Route::post('districts/{id}/restore', [DistrictController::class, 'restore']);
    });

    // Admin dan operator boleh menulis cities & districts
    Route::middleware('can:manage-regions')->group(function () {
        Route::apiResource('cities', CityController::class)->except(['index', 'show']);
        Route::apiResource('districts', DistrictController::class)->except(['index', 'show']);
    });
});