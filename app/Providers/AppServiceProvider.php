<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Seller;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Using view composer to set following variables globally
        view()->composer('*',function($view) {
//            $view->with('user', Auth::user());
            // admin -> notifications -> tài khoản bán hàng cần duyệt
            $view->with('seller_isApproved', Seller::where('approved','0')->count());

            //trang chủ
            $view->with('products', Product::all());
            $view->with('categories', Category::where('status','1')->get());
        });
    }
}
