<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\ChatWindow;
use App\Livewire\Dashboard;
use App\Livewire\Favorites;
use App\Livewire\ListingManager;
use App\Livewire\PostAdWizard;
use App\Livewire\PromotionCheckout;
use App\Livewire\SavedSearches;
use App\Livewire\VendorDashboard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('app.login');
})->middleware('auth')->name('logout');

Route::prefix('app')->middleware(['web'])->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', Login::class)->name('app.login');
        Route::get('register', Register::class)->name('app.register');
    });

    Route::middleware('auth')->group(function () {
        Route::get('dashboard', Dashboard::class)->name('app.dashboard');
        Route::get('post-ad', PostAdWizard::class)->name('app.post-ad');
        Route::get('my-listings', ListingManager::class)->name('app.my-listings');
        Route::get('favorites', Favorites::class)->name('app.favorites');
        Route::get('messages', ChatWindow::class)->name('app.messages');
        Route::get('saved-searches', SavedSearches::class)->name('app.saved-searches');
        Route::get('vendor', VendorDashboard::class)->name('app.vendor');
        Route::get('promote/{listing}', PromotionCheckout::class)->name('app.promote');
    });
});
