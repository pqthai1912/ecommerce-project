<?php

use App\Http\Controllers\Admin\BrandsController;
use App\Http\Controllers\Admin\CategoriesController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FacebookController;
use App\Http\Controllers\GoogleController;
//use App\Http\Controllers\Auth\FacebookController;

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

Route::get('/', function () {
    return redirect()->route('home');
});

// từ vị trí này trở đi đều phải thông qua login mới vào được
Auth::routes(['verify' => true]);

// route user
Route ::get('/home', [HomeController::class, 'index'])->name('home');


// route seller
Route::middleware(['auth','user-access:seller'])->group(function(){
    Route::get('/seller/home', [HomeController::class, 'sellerHome'])->name('seller.home');
});

// route admin
Route::group(['prefix' => 'admin'], function() {
    Route::middleware(['auth','user-access:admin'])->group(function(){
        Route::get('{name?}', [HomeController::class, 'adminHome'])
            ->where('name', 'dashboard')
            ->name('dashboard'); // default admin URL
//        Route::get('dashboard', [HomeController::class, 'adminHome'])->name('admin.home');

        // "admin::admin.area.index"
        // https://localhost/ecommerce/public/admin/category
        Route::resource('category', CategoriesController::class);

        // "admin::admin.area.index"
        // https://localhost/ecommerce/public/admin/brand
        Route::resource('brand', BrandsController::class);
    });

});

Route::controller(FacebookController::class)->group(function(){
    Route::get('auth/facebook', 'redirectToFacebook')->name('auth.facebook');
    Route::get('auth/facebook/callback', 'handleFacebookCallback');
});

Route::controller(GoogleController::class)->group(function(){
    Route::get('auth/google', 'redirectToGoogle')->name('auth.google');
    Route::get('auth/google/callback', 'handleGoogleCallback');
});
