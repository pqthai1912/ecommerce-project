<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class FrontendController extends Controller
{
    //hien thi trang chi tiet san pham
    public function productView($cate_slug, $prod_id)
    {
        if(Category::where('slug',$cate_slug)->exists()){
            // tim sp vs id tuong ung
            if(Product::where('id', $prod_id)->exists()){
                $product = Product::where('id', $prod_id)->first();
                $ratings = Rating::where('product_id', $product->id)->get();
                $rating_sum = Rating::where('product_id', $product->id)->sum('stars_rated');
                $rating_value = 0;
                if($ratings->count() > 0){
                    $rating_value = $rating_sum/$ratings->count();

                }
                // rating 1-5
                $rating_sum_1star = Rating::where('product_id', $product->id)->where('stars_rated', '1')->count();
                $rating_sum_2star = Rating::where('product_id', $product->id)->where('stars_rated', '2')->count();
                $rating_sum_3star = Rating::where('product_id', $product->id)->where('stars_rated', '3')->count();
                $rating_sum_4star = Rating::where('product_id', $product->id)->where('stars_rated', '4')->count();
                $rating_sum_5star = Rating::where('product_id', $product->id)->where('stars_rated', '5')->count();


                $attributes_name = [];
                $attributes = json_decode($product->attributes ?? ''); // lấy thuộc tính của sản phẩm này

                if($attributes != ''){
                    foreach ($attributes as $attr){
                        $attributes_filter = Attribute::where(['id'=>$attr,'status' => '1'])->get();
                        if($attributes_filter){
                            $attributes_name[] = $attributes_filter[0]->name;
                        }
                    }
                }
                $user_rating = Rating::where('product_id', $product->id)
                    ->where('user_id', Auth::id())->first();

                // paginate comment + star
                $rating_paginate = Rating::where('product_id', $product->id)->orderBy('created_at', 'desc')->paginate(10);

                // relate product by the loai
                $related_product = Product::where('category_id',$product->category_id)->get();

                // relate product by seller
                $related_product_seller = Product::where('seller_id',$product->seller_id)->get();

                return view('frontend.detailProduct',compact('product','attributes_name',
                    'attributes','ratings','rating_value', 'user_rating', 'rating_sum_1star', 'rating_sum_2star',
                    'rating_sum_3star', 'rating_sum_4star','rating_sum_5star', 'related_product', 'related_product_seller',
                    'rating_paginate'
                ));
            }
            else{
                return redirect()->route('home')->with('error','Sản phẩm này không tồn tại');
            }
        }
        else{
            return redirect()->route('home')->with('error','Loại sản phẩm này không tồn tại');
        }
    }

    // hiển thị thông báo đặt hàng thành công
    public function order_submitted()
    {
        if($order_id = Session::get('order_id')){
            $order = Order::where('id', $order_id)->first();
            return view('frontend.orderSubmitted', compact('order'));
        }
        // kiểm tra xem thanh toán = pth j, nếu có tham số trả về thì là do vnpay kích hoạt
        if(isset($_GET['vnp_TxnRef'])){
            // lưu lại giá trị here???
            $order2 = Order::where('bill_id', $_GET['vnp_TxnRef']);
            $order2->update(['payed'=>'1']); // cập nhật lại là đã thanh toán r
            $order_payed = $order2->first();
            return view('frontend.orderSubmitted', compact('order_payed'));
        }
        return redirect()->route('home');
    }

    // hiển thi chat bot
    public function chatBot()
    {
        return view('frontend.chatbot');
    }

    // hiển thị gian hàng
    public function showStall()
    {
        return view('frontend.stall');
    }
}


