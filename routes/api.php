<?php

use App\Http\Controllers\StoreController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::controller(StoreController::class)->group(function () {
        Route::prefix('stores')->group(function () {
            Route::get('/nearby', 'nearby')->name('store.nearby');
            Route::get('/can-deliver', 'canDeliver')->name('store.can-deliver');
            Route::get('/{store}', 'show')->name('store.show');
            Route::post('/', 'store')->name('store.store');
        });
    });
});
