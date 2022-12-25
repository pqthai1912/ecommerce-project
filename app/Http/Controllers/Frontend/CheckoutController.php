<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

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
            return view('frontend.checkOut', compact('chosen_carts','prod_checked'));
        return redirect()->route('home')->with('error', 'Bạn không có quyền vào trang đó');
    }

    public function store(Request $request, $prod_checked)
    {
        // thuc hien luu thong tin len don dat hang

        // custom lỗi
        $messages = [
            'name.required' => 'Họ tên không được để trống',
            'email.required' => 'Email không được để trống',
            'email.email' => 'Email không đúng định dạng',
            'phone.required'=> 'Số điện thoại không được để trống',
            'phone.numeric'=> 'Số điện thoại phải là chữ số',
            'phone.digits'=> 'Số điện thoại phải đủ 10 chữ số',
            'address.required'=> 'Địa chỉ không được để trống',
            'city.required'=> 'Tỉnh/Thành phố không được để trống',
            'district.required'=> 'Quận/Huyện không được để trống',
            'payment.required' => 'Vui lòng chọn Phương thức thanh toán',
        ];
        $rules = [
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required|numeric|digits:10',
            'address' => 'required',
            'city' => 'required',
            'district' => 'required',
            'payment' => 'required',
        ];

        // check input
        $validator = Validator::make($request->all(),$rules,$messages);

        if ($validator->fails()){
            return redirect()->back()->withInput()->with('error',
               $validator->errors()->first()
            ); // withInput() để lấy lại các trường đã nhập trc đó kết hợp vs old('name') bên kia
        }
        // vs COD
//        dd($request);
        if($request->input(['payment']) == 1){
            $product_checked = json_decode(urldecode($prod_checked));
            Order::create([
                'carts' => json_encode($product_checked),
                'name'=> $request->input(['name']),
                'email'=> $request->input(['email']),
                'phone'=> $request->input(['phone']),
                'address'=> $request->input(['address']),
                'city'=> $request->input(['city']),
                'ward'=> $request->input(['district']),
                'message'=> $request->input(['message']),
                'price'=> $request->input(['price']),
            ]);

            foreach ($product_checked as $cart_id){
                $cart = Cart::where('id',$cart_id);
                $cart->update(['is_ordered' => '1']); // cap nhat lai la 1 => da dat hang, chung nao seller xac nhan thi moi xoa gio hang tren csdl
//                dd($cart);
            }

            return redirect()->route('home')->with('success', 'Đặt hàng thành công!');

        }

        return redirect()->route('home')->with('error', 'Đã có lỗi xảy ra, không thể thanh toán được');
    }
}
