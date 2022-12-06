<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {

    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // kiểm tra user có hay k
        $products = Product::all();
        $product_limit = Product::where('trending','1')->take(10)->get();
        if (Auth::check()){
            $user = Auth::user();
            $seller = Seller::where('user_id',$user->id)->first();
            return view('home',compact('user','seller', 'products'));
        }
        return view('home', compact('products','product_limit'));
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function sellerHome()
    {
        $this->middleware(['auth','verified']);
        return view('seller.sellerHome');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function adminHome()
    {
        $this->middleware(['auth','verified']);
        return view('admin.adminHome');
    }
}
