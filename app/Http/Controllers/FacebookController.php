<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Exception;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FacebookController extends Controller
{
    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function handleFacebookCallback()
    {
        try {

            $user = Socialite::driver('facebook')->user();

            $finduser = User::where('id_social', $user->id)->first();

            // kiểm tra user có tồn tại để bik là login hay register
            if($finduser){

                Auth::login($finduser);

                return redirect()->intended('home');

            }else{
                $newUser = User::updateOrCreate(['email' => $user->email],[
                    'name' => $user->name,
                    'id_social'=> $user->id,
                    'password' => encrypt(str_random(8)),
                    'type_login' => '2', //facebook
                ]);
                $newUser->forceFill(['email_verified_at' => date('Y-m-d H:i:s')])->save(); // dùng forceFill để truy cập vào lớp protected

                Auth::login($newUser);

                return redirect()->intended('home');
            }

        } catch (Exception $e) {
            dd($e->getMessage());
//            return redirect()->intended('login');
        }
    }
}
