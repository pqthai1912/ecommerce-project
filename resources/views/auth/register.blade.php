@extends('layouts.auth.app')

@section('content')
    <div class="container py-5 h-100">
      <div class="row d-flex justify-content-center align-items-center">
        <div class="col col-xl-10">
          <div class="card" style="border-radius: 1rem;">
            <div class="row">
              <div class="col-md-6 col-lg-5 d-none d-md-block">
                <img src="../img/AG.jpg"
                  alt="Avatar login" class="img-fluid" style="border-radius: 1rem 0 0 1rem;" />
              </div>
              <div class="col-md-6 col-lg-7">
                <div class="card-body p-2 p-lg-4">
                  <form novalidate method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="d-flex mb-3 pb-1">
                      <div class="col-md-1">
                        <a href="./login" class="link-dark"><i class="fa fa-solid fa-2x me-3 fa-angle-left"></i></a>
                      </div>
                      <div class="col-md-11">
                        <i class="fa fa-cubes fa-2x me-1" style="color: #ff1994;"></i>
                        <span class="h3 fw-normal mb-0">DT STORE</span>
                      </div>
                    </div>

                    <h4 class="fw-bold text-center mb-3 pb-3" style="letter-spacing: 1px;">Register your account</h4>
                    @if ($errors->any())
                                <div class="alert">
                                    <span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>
                                    {!! implode('', $errors->all(':message')) !!}
                                </div>
                    @endif
                    
                    <div class="form-floating mb-3">
                      <input type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" id="name" placeholder="Name" required autocomplete="name" autofocus>
                      <label for="name">{{ __('Name') }}</label>
                    </div>
                    <div class="form-floating mb-3">
                      <input type="email" class="form-control" id="email" placeholder="Email Address" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email">
                      <label for="email">{{ __('Email Address') }}</label>
                    </div>
                    <div class="form-floating mb-3">
                      <input type="password" class="form-control" id="password" placeholder="Password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="password">
                      <label for="password">{{ __('Password') }}</label>
                    </div>
                    <div class="form-floating mb-3">
                      <input id="password-confirm" type="password" class="form-control" placeholder="Confirm Password" class="@error('password-confirm') is-invalid @enderror" name="password_confirmation" required autocomplete="new-password">
                      <label for="password-confirm">{{ __('Confirm Password') }}</label>
                    </div>
                    <div class="d-grid pt-1 mb-2">
                      <button class="btn btn-success btn-lg btn-block" type="submit">{{ __('Register') }}</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection
