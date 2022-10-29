<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Auth; // them cai nay
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    // ham dang nhap: override từ login của AuthenticatesUsers
    public function login(Request $request)
    {
        $input = $request->all();
        $this->validate($request,[
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if(auth()->attempt(array('email'=>$input['email'],'password'=> $input['password'])))
        {
            // lấy type ra so sánh, nhưng type này đã chuyển từ int thành string
            if(auth()->user()->type == 'admin'){
                return redirect()->route('admin.home');
            }elseif (auth()->user()->type == 'employee'){
                return redirect()->route('employee.home');
            }else{
                return redirect()->route('home');
            }
        }else{
            // bổ sung thêm 1 số check lỗi???
            return redirect()->route('login')
                ->with('error','Email-Address And Password Are Wrong.');
        }
    }

    // ham dang xuat
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/home');
    }

}
