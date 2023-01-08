<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Attribute;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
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
}


