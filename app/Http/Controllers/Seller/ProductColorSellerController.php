<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductColor;
use Illuminate\Http\Request;

class ProductColorSellerController extends Controller
{
    //
    public function updateProdColorQty(Request $request, $prod_color_id)
    {
        $productColorData =Product::findOrFail($request->product_id)
            ->productColors()->where('id',$prod_color_id)->first();
        $productColorData->update([
           'qty' => $request->qty,
        ]);
        return response()->json([
            'status'=>200,
            'message'=>'Số lượng màu này của sản phẩm đã đươc cập nhật!'
        ]);
    }

    public function deleteProdColor($prod_color_id)
    {
        $prodColor = ProductColor::findOrFail($prod_color_id); // tìm màu tương ứng id
        $prodColor->delete();

        return  response()->json(['success'=>'Đã xóa màu này!']);
    }
}
