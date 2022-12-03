@extends('admin.layouts.app')

@push('styles')
    <link href="{{ asset('css/profile.css') }}" rel="stylesheet"/>
@endpush

@section('content')
    <div class="main-panel" id="main-panel">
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
