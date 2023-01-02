<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ProfileStoreController extends Controller
{
    //trả về 1 trong 3 trang profile admin/seller/client
    /**
     * Display the specified resource.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     * */
    public function index()
    {
        $user = Auth::user();
        $seller = $user->profileSeller;
        if(auth()->user()->role == 'seller'){
            return view('seller.editStore', compact('user','seller'));
        }
        return redirect()->back();
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        // custom lỗi
        $messages = [
            'name.required' => 'Vui lòng nhập họ tên người quản lý gian hàng',
            'phone.required'=> 'Số điện thoại không được để trống',
            'phone.numeric'=> 'Số điện thoại phải là chữ số',
            'phone.digits'=> 'Số điện thoại phải đủ 10 chữ số',
            'store_name.required' => 'Vui lòng nhập tên cửa hàng',
            'store_name.unique' => 'Tên cửa hàng đã tồn tại',
            'address.required' => 'Vui lòng nhập địa chỉ',
        ];

        $rules = [
            'name' => 'required',
            'phone' => 'required|numeric|digits:10',
            'store_name' => 'required|unique:sellers,store_name,'.$user->profileSeller->id, //'email' => 'unique:table,email_column_to_check,id_to_ignore'
            //Rule::unique('sellers')->ignoreModel($this->sellers()) // luật bỏ qua đối vs giá trị đang hiện có
            'address' => 'required',
        ];

        // check input
        $validator = Validator::make($request->all(),$rules,$messages);

        if ($validator->fails()){
            return redirect()->back()->with('error',$validator->errors()->first());
        }

        $details = [
            'name'=>$request->input('name'),
            'phone'=>$request->input('phone'),
            'store_name'=>$request->input('store_name'),
            'slug'=>Str::slug(strtolower($request->input('store_name'))),
            'address'=>$request->input('address'),];

        // kiểm tra có ảnh?
        if ($files = $request->file('logo')) {
            //insert new file
            $destinationPath = 'assets/uploads/logo/'; // upload path

            $fileName = date('YmdHis') . "." . $files->getClientOriginalExtension();
            $files->move($destinationPath, $fileName);
            $finalImagePathName = $destinationPath.$fileName;

            $details['logo'] = $finalImagePathName;
        }

        Seller::where('user_id', $user->id)->update($details);

        return redirect()->back()->with('success','Cập nhật thành công!');
    }
}
