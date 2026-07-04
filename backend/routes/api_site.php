<?php

use App\Http\Controllers\Api\Site\V1\CategoryController;
use App\Http\Controllers\Api\Site\V1\ListingController;
use App\Http\Controllers\Api\Site\V1\SitemapController;
use App\Http\Controllers\Api\Site\V1\UserController;
use App\Http\Controllers\Api\Site\V1\VendorController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('categories/{slug}', [CategoryController::class, 'show'])
        ->where('slug', '.+');

    Route::get('listings', [ListingController::class, 'index']);
    Route::get('listings/search', [ListingController::class, 'search']);
    Route::get('listings/{slug}', [ListingController::class, 'show']);

    Route::get('vendors/{slug}', [VendorController::class, 'show']);

    Route::get('users/{id}', [UserController::class, 'show'])
        ->whereNumber('id');

    Route::get('sitemap', [SitemapController::class, 'index']);
    Route::get('sitemap/categories', [SitemapController::class, 'categories']);
    Route::get('sitemap/listings', [SitemapController::class, 'listings']);
});
