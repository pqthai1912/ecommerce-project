<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    //
    public function index($prod_checked)
    {
//        $cart_products = Cart::where('')
        $prod_checked_dec = json_decode(urldecode($prod_checked)); // giải mã tham số r parse về array
        $chosen_carts =  Cart::whereIn('id',$prod_checked_dec)->get(); // wherein dùng cho mảng

//        $amount = Cart::select(DB::raw('sum(jumlah * harga) as total'))->get();

//        dd($chosen_carts);
        if($chosen_carts)
            return view('frontend.checkOut', compact('chosen_carts'));
        return redirect()->route('home')->with('error', 'Bạn không có quyền vào trang đó');
    }
}
