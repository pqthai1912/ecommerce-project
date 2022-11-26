<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href= "{{url('/img/logoStore.png')}}">

    <title>{{ config('app.name', 'DT store - Admin') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Montserrat:400,700,200" rel="stylesheet" />
{{--    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-alpha/css/bootstrap.css">//cái này gây ra lỗi font--}}
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto|Varela+Round">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    @stack('styles')

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.perfect-scrollbar/1.5.5/perfect-scrollbar.min.js" integrity="sha512-X41/A5OSxoi5uqtS6Krhqz8QyyD8E/ZbN7B4IaBSgqPLRbWVuXJXr9UwOujstj71SoVxh5vxgy7kmtd17xrJRw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    @stack('javascript')

    <!-- Styles -->
    {{-- <link href="{{ asset('css/app.css') }}" rel="stylesheet"> --}}
    <link href="{{ asset('css/admin.css') }}" rel="stylesheet" />

</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    {{--nav--}}
    <div class="sidebar" data-color="green">
        <div class="logo">
            <a class="simple-text logo-mini">
                <img class="avatar border-gray rounded-circle" src="{{url('/img/avatar.jpg')}}" alt="avatar">
            </a>
            <span class="simple-text logo-normal">
            <a class="admin-home" href="#"><b title="Trang chủ">ADMIN: DI</b></a>&nbsp; &nbsp;
                <a href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fa fa-sign-out fa-lg" title="Đăng xuất" data-fa-transform="shrink-8 down-6"></i></a>

                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </span>
        </div>
        <div class="sidebar-wrapper" id="sidebar-wrapper">
            <ul class="nav sidebar-menu" data-widget="tree">
                <li class="tab" id="tab-1">
                    <a href="{{ route('dashboard') }}">
                        <i class="fa fa-dashboard"></i>
                            <p>Trang chủ</p>
                    </a>
                </li>
{{--                <li class="tab" id="tab-2">--}}
{{--                    <a href="{{route('profileAdmin')}}">--}}
{{--                        <i class="fa fa-vcard"></i>--}}
{{--                        <p>Hồ sơ cá nhân</p>--}}
{{--                    </a>--}}
{{--                </li>--}}

                <li class="treeview tab">
                    <a href="#" class="align-middle">
                        <i class="fa fa-vcard"></i>
                        <p>Tài khoản của tôi</p>
                        <i class="fa fa-angle-left fa-xl"></i>
                    </a>
                    <ul class="treeview-menu">
                        <li id="tab-2"> <a href="{{route('profileAdmin')}}">
                                <i class="fa fa-circle-o"></i>
                                <p>Hồ sơ cá nhân</p>
                            </a></li>
                        <li id="tab-9"><a href="{{ route('changePwdAdmin')}}"><i class="fa fa-circle-o"></i>Đổi mật khẩu</a></li>
                    </ul>
                </li>

                <li class="treeview tab">
                    <a href="#" class="align-middle">
                      <i class="fa fa-dashboard"></i>
                      <p>Quản lý tài khoản</p>
                      <i class="fa fa-angle-left fa-xl"></i>
                    </a>
                    <ul class="treeview-menu">
                      <li id="tab-3"><a href="{{ route('user.index')}}"><i class="fa fa-circle-o"></i> Tài khoản người dùng</a></li> <!--class="active"-->
                      <li id="tab-4"><a href="{{ route('seller.index')}}"><i class="fa fa-circle-o"></i> Tài khoản đăng ký bán hàng</a></li>
                    </ul>
                </li>

                <li class="tab" id="tab-5">
                    <a href="{{ route('category.index') }}">
                        <i class="fa fa-shopping-bag"></i>
                        <p>Quản lý loại sản phẩm</p>
                    </a>
                </li>

                <li class="tab" id="tab-6">
                    <a href="{{ route('product.index') }}">
                      <i class="fa fa-shopping-bag"></i>
                      <p>Quản lý sản phẩm</p>
                    </a>
                  </li>

                <li class="tab" id="tab-7">
                    <a href="{{ route('brand.index') }}">
                        <i class="fa fa-shopping-bag"></i>
                        <p>Quản lý thương hiệu</p>
                    </a>
                </li>
                <li class="tab" id="tab-8">
                    <a href="{{ route('color.index') }}">
                        <i class="fa fa-shopping-bag"></i>
                        <p>Quản lý mã màu</p>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    {{--container--}}
    <main>
        @yield('content')
    </main>
</div>
{{--footer--}}
<footer class="footer pr-3" style="background-color: #EBECF1;">
    <div class="copyright" id="copyright">
        &copy; 2022, Designed by DT Coded by DT store
    </div>
</footer>
    <!-- Chart JS -->
    <script  type="text/javascript" src="{{asset('js/chartjs.min.js')}}" defer></script>
    <!--  Notifications Plugin    -->
    <!--<script src="../assets/js/plugins/bootstrap-notify.js"></script>-->
    <!-- Control Center for Now Ui Dashboard: parallax effects, scripts for the example pages etc -->
    <script type="text/javascript" src="{{asset('js/admin.js')}}" defer></script><!-- Now Ui Dashboard DEMO methods, don't include it in your project! -->
    @yield('js-dashboard')

</body>
</html>
