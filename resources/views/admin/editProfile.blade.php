@extends('admin.layouts.app')

@push('styles')
    <link href="{{ asset('css/profile.css') }}" rel="stylesheet"/>
@endpush

@section('content')
    <div class="main-panel" id="main-panel">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-transparent  bg-primary  navbar-absolute">
            <div class="container-fluid">
                <div class="navbar-wrapper">
                    <!-- Hiện thanh menu khi thu nhỏ -->
                    <div class="navbar-toggle">
                        <button type="button" class="navbar-toggler">
                            <span class="navbar-toggler-bar bar1"></span>
                            <span class="navbar-toggler-bar bar2"></span>
                            <span class="navbar-toggler-bar bar3"></span>
                        </button>
                    </div>
                    <a class="navbar-brand" href="#pablo">Hồ sơ cá nhân</a>

                    <ul class="nav navbar-nav" id="notify-menu">
                        <!-- Messages: style can be found in dropdown.less-->
                        <li class="dropdown messages-menu">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-envelope-o fa-lg"></i>
                                <span class="label label-success label-float">4</span>
                            </a>
                            <ul class="dropdown-menu">
                                <li class="header">You have 4 messages</li>
                                <li>
                                    <!-- inner menu: contains the actual data -->
                                    <ul class="menu">
                                        <li><!-- start message -->
                                            <a href="#" class="lineMessage">
                                                <div class="pull-left">
                                                    <img src="{{asset('img/user2-160x160.jpg') }}" class="img-circle"
                                                         alt="User Image">
                                                </div>
                                                <h4>
                                                    Support Team
                                                    <small><i class="fa fa-clock-o"></i> 5 mins</small>
                                                </h4>
                                                <p>Why not buy a new awesome theme?</p>
                                            </a>
                                        </li>
                                        <!-- end message -->
                                        <li>
                                            <a href="#" class="lineMessage">
                                                <div class="pull-left">
                                                    <img src="{{asset('img/user3-128x128.jpg') }}" class="img-circle"
                                                         alt="User Image">
                                                </div>
                                                <h4>
                                                    AdminLTE Team
                                                    <small><i class="fa fa-clock-o"></i> 2 hours</small>
                                                </h4>
                                                <p>Why not buy a new awesome theme?</p>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="lineMessage">
                                                <div class="pull-left">
                                                    <img src="{{asset('img/user2-160x160.jpg') }}" class="img-circle"
                                                         alt="User Image">
                                                </div>
                                                <h4>
                                                    Developers
                                                    <small><i class="fa fa-clock-o"></i> Today</small>
                                                </h4>
                                                <p>Why not buy a new awesome theme?</p>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="lineMessage">
                                                <div class="pull-left">
                                                    <img src="{{asset('img/user2-160x160.jpg') }}" class="img-circle"
                                                         alt="User Image">
                                                </div>
                                                <h4>
                                                    Developers
                                                    <small><i class="fa fa-clock-o"></i> Today</small>
                                                </h4>
                                                <p>Why not buy a new awesome theme?</p>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="SeeAll footer"><a href="#">See All Messages</a></li>
                            </ul>
                        </li>
                        <!-- Notifications: style can be found in dropdown.less -->
                        <li class="dropdown notifications-menu">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-bell-o fa-lg"></i>
                                <span class="label label-warning">9</span>
                            </a>
                            <ul class="dropdown-menu">
                                <li class="header">You have 10 notifications</li>
                                <li>
                                    <!-- inner menu: contains the actual data -->
                                    <ul class="menu">
                                        <li>
                                            <a href="#" class="lineMessage">
                                                <i class="fa fa-users text-aqua"></i> 5 new members joined today
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="SeeAll footer"><a href="#">View all</a></li>
                            </ul>
                        </li>
                        <!-- Tasks: style can be found in dropdown.less -->

                        <!-- User Account: style can be found in dropdown.less -->
                        <!-- Control Sidebar Toggle Button -->
                    </ul>
                </div>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation"
                        aria-controls="navigation-index" aria-expanded="false" aria-label="Toggle navigation">
                </button>
            </div>
        </nav>
        <!-- End Navbar -->
        <div class="panel-header panel-header-sm">
        </div>

        <div class="content">

            <form action="{{route('profileAdminEdit')}}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-4">
                        <div class="card card-user m-auto">
                            <div class="card-body">
                                <div class="picture-container">
                                    <div class="picture">
                                        <input name="avatar_hidden" type="hidden" class="" value="{{ $user->profileUser->avatar ?? '/img/avatar.jpg'}}">
                                        <img src="{{ url($user->profileUser->avatar ?? '/img/avatar.jpg')}}"
                                             class="picture-src" id="avatar-profile" title="">
                                        <input name="avatar" type="file" id="gallery-photo-add" class=""
                                               accept="image/*">
                                    </div>
                                    <h6 class="">Chọn ảnh</h6>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="title">Hồ sơ quản trị viên</h5>
                                @include('flash-message')

                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Họ tên</label>
                                            <input name="name" type="text" class="form-control" placeholder="Company"
                                                   value="{{$user->name}}">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Email</label>
                                            <input name="email" type="email" class="form-control" placeholder="Email"
                                                   value="{{$user->email}}" readonly>
                                        </div>
                                    </div>
                                </div>

                                @if($user->profileUser)
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Số điện thoại</label>
                                                <input name="phone" type="text" class="form-control"
                                                       placeholder="Nhập số điện thoại"
                                                       value="{{($user->profileUser->phone != null) ? $user->profileUser->phone : ''}}"  maxlength="10">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Địa chỉ</label>
                                                <input name="address" type="text" class="form-control"
                                                       placeholder="Nhập địa chỉ"
                                                       value="{{($user->profileUser->address != null) ? $user->profileUser->address : ''}}">
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Số điện thoại</label>
                                                <input name="phone" type="text" class="form-control"
                                                       placeholder="Nhập số điện thoại" value="">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Address</label>
                                                <input name="address" type="text" class="form-control"
                                                       placeholder="Địa chỉ" value="">
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                {{--                  <div class="row">--}}
                                {{--                    <div class="col-md-4 pr-1">--}}
                                {{--                      <div class="form-group">--}}
                                {{--                        <label>City</label>--}}
                                {{--                        <input type="text" class="form-control" placeholder="City" value="Mike">--}}
                                {{--                      </div>--}}
                                {{--                    </div>--}}
                                {{--                    <div class="col-md-4 px-1">--}}
                                {{--                      <div class="form-group">--}}
                                {{--                        <label>Country</label>--}}
                                {{--                        <input type="text" class="form-control" placeholder="Country" value="Andrew">--}}
                                {{--                      </div>--}}
                                {{--                    </div>--}}
                                {{--                  </div>--}}
                                <button type="submit" class="btn btn-success btn--m btn--inline"
                                        aria-disabled="false">Lưu
                                </button>

                            </div>
                        </div>
                    </div>
                </div>
            </form>


        </div>

    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>

    <script>
        $(document).ready(function () {
            // change image
            var imagesPreview = function (input) {

                if (input.files) {
                    var filesAmount = input.files.length;

                    for (i = 0; i < filesAmount; i++) {
                        var reader = new FileReader();

                        reader.onload = function (e) {
                            $('#avatar-profile').attr('src', e.target.result);
                        };

                        reader.readAsDataURL(input.files[i]);
                    }
                }

            };

            $('#gallery-photo-add').on('change', function () {
                imagesPreview(this);
            });


            $(".tab").removeClass("active");
            // $(".tab").addClass("active"); // instead of this do the below
            $("#tab-2").addClass("active");
        });
    </script>
@endsection
