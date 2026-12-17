<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\LookupController;
use App\Http\Controllers\MarketplaceController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Public Marketplace Browsing
Route::get('/', [MarketplaceController::class, 'home'])->name('home');
Route::get('/listings', [MarketplaceController::class, 'index'])->name('listings.index');
Route::get('/category/{category:slug}', [MarketplaceController::class, 'byCategory'])->name('listings.category');
Route::get('/city/{city:slug}', [MarketplaceController::class, 'byCity'])->name('listings.city');
Route::get('/city/{city:slug}/category/{category:slug}', [MarketplaceController::class, 'byCityAndCategory'])
    ->withoutScopedBindings()
    ->name('listings.city.category');

// Dynamic Dropdown Lookups
Route::prefix('ajax')->name('ajax.')->group(function () {
    Route::get('/categories', [LookupController::class, 'categories'])->name('categories');
    Route::get('/subcategories/{category}', [LookupController::class, 'subcategories'])->name('subcategories');
    Route::get('/states/{country}', [LookupController::class, 'states'])->name('states');
    Route::get('/cities/{state}', [LookupController::class, 'cities'])->name('cities');
    Route::get('/areas/{city}', [LookupController::class, 'areas'])->name('areas');
});

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

// Authenticated Seller Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/my-listings', [ListingController::class, 'myListings'])->name('listings.my');
    Route::get('/listings/create', [ListingController::class, 'create'])->name('listings.create');
    Route::post('/listings', [ListingController::class, 'store'])->name('listings.store');
    Route::get('/listings/{listing:slug}/edit', [ListingController::class, 'edit'])->name('listings.edit');
    Route::put('/listings/{listing:slug}', [ListingController::class, 'update'])->name('listings.update');
    Route::delete('/listings/{listing:slug}', [ListingController::class, 'destroy'])->name('listings.destroy');
});

// Individual Listing Details (placed after /listings/create so "create" is not matched as a slug)
Route::get('/listings/{listing:slug}', [MarketplaceController::class, 'show'])->name('listings.show');

// Serve public listing images cleanly when storage symlink is unavailable (e.g. non-NTFS drives)
Route::get('/media/{path}', function (string $path) {
    $normalized = ltrim(str_replace('\\', '/', $path), '/');

    if (
        str_contains($normalized, "\0")
        || str_contains($normalized, '..')
        || ! preg_match('/^listings\/[A-Za-z0-9_-]+\.(jpg|jpeg|png|webp)$/i', $normalized)
    ) {
        abort(404);
    }

    $disk = Storage::disk('public');
    if (! $disk->exists($normalized)) {
        abort(404);
    }

    $listingsRoot = realpath($disk->path('listings'));
    $resolvedFile = realpath($disk->path($normalized));
    if (
        $listingsRoot === false
        || $resolvedFile === false
        || ! str_starts_with($resolvedFile, $listingsRoot . DIRECTORY_SEPARATOR)
        || ! is_file($resolvedFile)
    ) {
        abort(404);
    }

    return $disk->response($normalized);
})->where('path', '.*')->name('media.show');
