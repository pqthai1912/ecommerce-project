<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    //hien thi trang chi tiet san pham
    public function productView($cate_slug, $prod_id)
    {
        if(Category::where('slug',$cate_slug)->exists()){
            // tim sp vs id tuong ung
            if(Product::where('id', $prod_id)->exists()){
                $product = Product::where('id', $prod_id)->first();
                return view('frontend.detailProduct',compact('product'));
            }
            else{
                return redirect('/')->with('error','Sản phẩm này không tồn tại');
            }
        }
        else{
            return redirect('/')->with('error','Loại sản phẩm này không tồn tại');
        }
    }
}

// mai bổ sung thông tin lên chi tiết sản phẩm
