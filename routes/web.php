<?php

use App\Http\Controllers\Admin\BrandsController;
use App\Http\Controllers\Admin\CategoriesController;
use App\Http\Controllers\Admin\ColorsController;
use App\Http\Controllers\Admin\ProductColorController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\ProductsController;
use App\Http\Controllers\Admin\SellersController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\FacebookController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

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

// route user
Route ::get('/home', [HomeController::class, 'index'])->name('home');


// từ vị trí này trở đi đều phải thông qua login mới vào được
Auth::routes(['verify' => true]);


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

        // "admin::admin.area.index"
        // https://localhost/ecommerce/public/admin/product
        Route::resource('product', ProductsController::class);
        Route::get('product-image/{product_image_id}/delete',[ProductImageController::class, 'destroyImage'])->name('productImageDel');
        Route::post('product/product-color/{prod_color_id}',[ProductColorController::class, 'updateProdColorQty'])->name('productColorEdit');
        Route::get('product/product-color/{prod_color_id}/delete',[ProductColorController::class, 'deleteProdColor'])->name('productColorDel');


        // "admin::admin.area.index"
        // https://localhost/ecommerce/public/admin/color
        Route::resource('color', ColorsController::class);

        // "admin::admin.area.index"
        // https://localhost/ecommerce/public/admin/user
        Route::resource('user', UsersController::class);

        // "admin::admin.area.index"
        // https://localhost/ecommerce/public/admin/seller
        Route::resource('seller', SellersController::class);

        // "admin::admin.area.index"
        // https://localhost/ecommerce/public/admin/profile
        Route::get('profile',[ProfileController::class, 'index'])->name('profileAdmin');
        Route::post('profile',[ProfileController::class, 'updateAdminDetail'])->name('profileAdminEdit');

        // "admin::admin.area.index"
        // https://localhost/ecommerce/public/admin/change-password
        Route::get('change-password',[ChangePasswordController::class, 'changePassword'])->name('changePwdAdmin');
        Route::post('change-password',[ChangePasswordController::class, 'updatePassword'])->name('changePwdAdminEdit');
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
