<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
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
                return view('frontend.detailProduct',compact('product','attributes_name','attributes'));
            }
            else{
                return redirect()->route('home')->with('error','Sản phẩm này không tồn tại');
            }
        }
        else{
            return redirect()->route('home')->with('error','Loại sản phẩm này không tồn tại');
        }
    }
}

// mai bổ sung thông tin lên chi tiết sản phẩm
