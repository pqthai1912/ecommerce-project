<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConfirmController extends Controller
{
    // hủy nguyên 1 bill
    public function cancelBill($id){
        $order = Order::findOrFail($id);
        //Xử lý cộng lại số lượng sản phẩm cho đơn hàng đã bị hủy
            // cần xử lý 1 vòng lặp for để lấy id r check vs id dưới
            DB::transaction(function () use ( $order) {
//                $product_order = $order->order_items->pluck('product_id','qty')->toArray();
                $product_order = $order->order_items()->select('id','product_id','qty', 'del_flag')->get();
//                dd($product_order);
                $re_sum = 0;
                foreach ($product_order as $product){
                    $product_updated = Product::findOrFail($product->product_id); // goi ra colection
                    Product::where('id',$product->product_id)->update(['qty' => $product->qty + $product_updated->qty]); // builder
                    OrderItem::where('id', $product->id)->update(['del_flag' => '1']);
//                    $re_sum = $order->price - ($product_updated->selling_price * $product->qty); // $product->qty của order_item
                }
                $order->update(['price'=>$re_sum]);
//                if ($re_sum < 100000 ){
//                    // thêm 20k vào hóa đơn
//                    if ($re_sum > 0)
//                        $order->update(['price'=>$re_sum + 20000]);
//                }else{
//                    // cập nhật giá thôi
//                    $order->update(['price'=>$re_sum]);
//                }
//                $order->delete();
//                OrderItem::whereIn($order->order_items->pluck('id')->toArray())->update('del_flag', '1');
//                $order_item->update('del_flag', '1');
            });
        return response()->json(['status'=>3,'message'=>'Đã hủy đơn hàng này.', 'id' =>$id]);
    }

    // khi đơn hàng đã giao tới-> client accept->history
    public function acceptPayment($id)
    {
        DB::transaction(function () use ($id) {
            OrderItem::findOrfail($id)->update(['process_status'=>'3']); // đã giao
            // cập nhật lại số lượng đã bán
            $orderItem = OrderItem::where('id',$id)->first();
            $product = Product::where('id', $orderItem->product_id)->first();
            Product::where('id', $orderItem->product_id)->update(['sold'=>$product->sold + 1]);
        });
        return redirect()->back()->with('success', 'Đơn hàng đã được giao thành công. Cám ơn bạn đã chọn mua hàng ở DT Ecommerce.');
    }
}
