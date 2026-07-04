<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\ConversationController;
use App\Http\Controllers\Api\V1\ListingController;
use App\Http\Controllers\Api\V1\ReportController;
use App\Http\Controllers\Api\V1\ReviewController;
use App\Http\Controllers\Api\V1\SitemapController;
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\VendorController;
use App\Http\Middleware\EnsurePhoneVerified;
use App\Http\Middleware\RateLimitContactReveal;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('auth/otp/send', [AuthController::class, 'sendOtp']);
    Route::post('auth/otp/verify', [AuthController::class, 'verifyOtp']);

    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('categories/{slug}', [CategoryController::class, 'show']);

    Route::get('listings', [ListingController::class, 'index']);
    Route::get('listings/search', [ListingController::class, 'search']);
    Route::get('listings/{slug}', [ListingController::class, 'show']);

    Route::get('vendors/{slug}', [VendorController::class, 'show']);
    Route::get('vendors/{slug}/listings', [VendorController::class, 'listings']);

    Route::get('users/{id}', [UserController::class, 'show']);

    Route::get('sitemap', [SitemapController::class, 'index']);
    Route::get('sitemap/categories', [SitemapController::class, 'categories']);
    Route::get('sitemap/listings', [SitemapController::class, 'listings']);

    Route::middleware(['web', 'auth'])->group(function () {
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::get('auth/me', [AuthController::class, 'me']);

        Route::put('profile', [UserController::class, 'update']);
        Route::get('me/listings', [UserController::class, 'listings']);

        Route::post('reports', [ReportController::class, 'store']);

        Route::middleware(EnsurePhoneVerified::class)->group(function () {
            Route::post('listings', [ListingController::class, 'store']);
            Route::post('listings/{listing}/approve', [ListingController::class, 'approve']);
            Route::post('listings/{listing}/contact', [ListingController::class, 'revealContact'])
                ->middleware(RateLimitContactReveal::class);

            Route::post('vendors', [VendorController::class, 'store']);

            Route::get('conversations', [ConversationController::class, 'index']);
            Route::post('listings/{listing}/conversations', [ConversationController::class, 'store']);
            Route::get('conversations/{conversation}', [ConversationController::class, 'show']);
            Route::post('conversations/{conversation}/messages', [ConversationController::class, 'sendMessage']);

            Route::post('reviews', [ReviewController::class, 'store']);
        });
    });
});
