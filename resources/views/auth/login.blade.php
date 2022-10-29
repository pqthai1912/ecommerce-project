@extends('layouts.auth.app')

@section('content')
<div class="container py-5 h-100">
    <div class="row d-flex justify-content-center align-items-center">
        <div class="col col-xl-10">
            <div class="card" style="border-radius: 1rem;">
                <div class="row">
                    {{-- left image--}}
                    <div class="col-md-6 col-lg-5 d-none d-md-block">
                        <img src="./img/AG.jpg"
                             alt="Avatar login" class="img-fluid" style="border-radius: 1rem 0 0 1rem;" />
                    </div>

                    {{-- form--}}
                    <div class="col-md-6 col-lg-7">
                        <div class="card-body p-lg-4">
                            <form novalidate method="POST" action="{{ route('login') }}">
                                @csrf
                                <div class="mb-3">
                                    <i class="fa fa-cubes fa-2x me-1" style="color: #ff1994;"></i>
                                    <span class="h3 fw-normal mb-0">DT STORE</span>
                                </div>

                                <h4 class="fw-bold text-center mb-3" style="letter-spacing: 1px;">Sign into your account</h4>

                                @if ($errors->any())
                                <div class="alert">
                                    <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
                                    {!! implode('', $errors->all(':message')) !!}
                                </div>
                                @endif


                                <div class="input-field">
                                    <input id="email" type="text" class="form-control inputEmail" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                                    <label>{{ __('Email') }}</label>

                                </div>
                                <div class="input-field">
                                    <input id="password" type="password" class="form-control pswrd inputEmail" name="password" required autocomplete="current-password">

                                    <label>Password</label>
                                    <span class="show"><p style="background-color: #ffffff; color:#198754; margin:auto" > SHOW </p></span>

                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

                                            <label class="form-check-label" for="remember">
                                                {{ __('Remember Me') }}
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-grid pt-1 mb-2">

                                    <button class="btn btn-success btn-lg btn-block" type="submit">{{ __('Login') }}</button>
                                </div>
                                @if (Route::has('password.request'))
                                    <a class="mt-4 small text-muted" href="{{ route('password.request') }}">{{ __('Forgot Your Password?') }}</a>
                                @endif

                                @if (Route::has('register'))
                                    <p class="mb-2 pb-lg-2" style="color: #693981;">Don't have an account? <a href="{{ route('register') }}"
                                                                                                              style="color: #693981;">{{ __('Register here') }}</a></p>
                                @endif

                                <div class="or-seperator" style><b>Or</b></div>
                                <div class="row-md-6 justify-content-center text-center">
                                    <a class="signInWithFb" href="{{ route('auth.facebook') }}" style="text-decoration: none;"><button class="btn btn-primary btn-lg btn-block" style="background-color: #3b5998; text-decoration: none !important;" type="submit"><i class="fa fa-facebook-f me-2"></i><span class="signInFb">Sign in with facebook</span></button></a>
                                </div>
                                <div class="row-md-6 justify-content-center text-center">
                                    <a class="signInWithFb" href="{{ route('auth.google') }}" style="text-decoration: none;"><button class="btn btn-lg btn-block btn-danger" style="background-color: #dd4b39;" type="submit"><i class="fa fa-google me-2"></i> Sign in with google</button></a>
                                </div>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    window.fbAsyncInit = function() {
        FB.init({
            appId      : '590482725776123',
            cookie     : true,
            xfbml      : true,
            version    : '{v14.0}'
        });

        FB.AppEvents.logPageView();

    };
    (function(d, s, id){
        var js, fjs = d.getElementsByTagName(s)[0];
        if (d.getElementById(id)) {return;}
        js = d.createElement(s); js.id = id;
        js.src = "https://connect.facebook.net/en_US/sdk.js";
        fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));
</script>
@endsection
