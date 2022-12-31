<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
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
        if(auth()->user()->role == 'admin'){
            return view('admin.editProfile', compact('user'));
        }
        return redirect()->back();
    }

    public function updateAdminDetail(Request $request)
    {
        // custom lỗi
        $messages = [
            'name.required' => 'Tên thể loại không được để trống',
//            'phone.required' => 'Số điện không được để trống',
        ];
        $rules = [
            'name' => 'required',
        ];

        // check input
        $validator = Validator::make($request->all(),$rules,$messages);

        if ($validator->fails()){
            redirect()->back()->with('error',$validator->errors()->first());
        }

        $user = User::findOrFail(Auth::user()->id);

        $details = ['name' => $request->input('name')];
        // kiểm tra có ảnh?
        if ($files = $request->file('avatar')) {

            //delete old file
            $destinationFile= 'assets/uploads/avatar'.$request->input('avatar_hidden');
            if(File::exists($destinationFile)){
                File::delete($destinationFile);
            }


            //insert new file
            $destinationPath = 'assets/uploads/avatar/'; // upload path

            $fileName = date('YmdHis') . "." . $files->getClientOriginalExtension();
            $files->move($destinationPath, $fileName);
            $finalImagePathName = $destinationPath.$fileName;

            $details['avatar'] = $finalImagePathName;
        }

        $user->update($details);

        $user->profileUser()->updateOrCreate(
            ['user_id'=>$user->id],
            ['phone'=>$request->input('phone'),
             'address'=>$request->input('address'),]);


        return redirect()->back()->with('success','Cập nhật thành công!');
    }
}

