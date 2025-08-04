<?php

    /*
    |--------------------------------------------------------------------------
    | Web Routes
    |--------------------------------------------------------------------------
    |
    | Here is where you can register web routes for your application. These
    | routes are loaded by the RouteServiceProvider within a group which
    | contains the "web" middleware group. Now create something great!
    |
    */

    use App\Http\Controllers\Front\HomeController;

    Route::get('/clear', function() {
        Artisan::call('cache:clear');
        Artisan::call('config:clear');
        Artisan::call('config:cache');
        Artisan::call('view:clear');
        return "Cleared!";
    });

    // Route::get('',[HomeController::class,'index'])->name('front.home');
    // Redirect root URL to external login page
Route::get('', function () {
    return redirect()->away('https://demo.portalindo.digital/panel/login');
})->name('front.home');

