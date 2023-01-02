@extends('layouts.app')

@section('content')

<div class="container">
    <ul class="nav nav-tabs" style="margin-top: 20px;">
      <li class="active"><a class="cart-menu" data-toggle="tab" href="#info">Thông tin tài khoản</a></li>
      <li class="pending"><a data-toggle="tab" href="#changePassword">Đổi mật khẩu</a></li>
    </ul>
  
    <div class="tab-content">
      <div id="info" class="tab-pane fade in active">
        <main class="main-content">
                <!-- container -->
                <div class="container card-edit">
                    <form id="post-update-edit" method="post">
                        <div class="row">
                            <div class="col-md-5 col-xs-5 border-right">
                                <div class="d-flex flex-column align-items-center text-center p-4 py-6 profile-info-left">
                                <div class="text-center">
                                    <p class="profile-ava mt-3">Cập nhật hình ảnh</p>
                                    <div class="profile-img w-shadow">
                                        <div class="profile-img-overlay"></div>
                                            <img id="blah" width="150px" src="./img/AvataDuy.jpg" alt="Avatar" class="avatar img-circle">
                                        <div class="profile-img-caption">
                                            <label for="updateProfilePic" class="upload">
                                                <i class='bx bxs-camera'></i> Upload
                                                <input value="" name="image" type="file" id="updateProfilePicInput" accept="image/" class="text-center upload" onchange="readURL(this);">
                                            </label>
                                        </div>
                                    </div>
                                    <p class="profile-fullname mt-3">User</p>
                                    <p class="profile-username mb-3 text-muted">Email@gmail.com</p>
                                </div> 
                                </div>                           
                            </div>
                            <div class="col-md-7 col-xs-7 border-right">
                                <div class=" p-3 py-5">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <p class="profile-edit text-center">Chỉnh sửa thông tin cá nhân</p>
                                    </div>
                                    <input name="_id" id="_id" type="hidden" value="">
                                    <div class="row mt-3">
                                        <div class="form-group">
                                            <label for="name">Username</label>
                                            <input value="" name="name" required class="form-control" type="text" placeholder="Nhập tên" id="name">
                                        </div>
                                    </div>
                                    <div class="row mt-3">                  
                                        <div class="form-group">
                                            <label for="email">Email</label>
                                            <input value="" name="email" required class="form-control" type="email" placeholder="Nhập Email" id="email">
                                        </div>                                                        
                                    </div>
                                    <div class="row mt-3">                  
                                        <div class="form-group">
                                            <label for="phone">Số điện thoại</label>
                                            <input value="" name="phone" required class="form-control" type="text" placeholder="Nhập số điện thoại" id="phone">
                                        </div>                                                        
                                    </div>
                                    <div class="row mt-3">                  
                                        <div class="form-group">
                                            <label for="address">Địa chỉ</label>
                                            <input value="" name="address" required class="form-control" type="text" placeholder="Nhập địa chỉ" id="address">
                                        </div>                                                        
                                    </div>		
                                    <div class="text-center btn-edit"><button class="btn btn-primary profile-button" type="submit">Cập nhật thông tin</button></div>
                                </div>
                            </div>       
                        </div>
                    </form>
                </div>
                <!-- /container -->
            
        </main>
        
      </div>

      <div id="changePassword" class="tab-pane fade">
        <main class="main-content">
            
                <!-- container -->
                <div class="container card-edit">
                    <form id="post-update-edit" method="post">
                        <div class="row justify-content-center" style="margin: auto; max-width: 700px;">
                            <div class=" p-3 py-5">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <p class="profile-edit text-center">Đổi mật khẩu</p>
                                </div>
                                <input name="_id" id="_id" type="hidden" value="">
                                <div class="row mt-3">
                                    <div class="form-group">
                                        <label for="">Mật khẩu hiện tại</label>
                                        <input value="" name="password" required class="form-control" type="password" placeholder="Nhập mật khẩu hiện tại" id="password">
                                    </div>
                                </div>
                                <div class="row mt-3">                  
                                    <div class="form-group">
                                        <label for="">Mật khẩu mới</label>
                                        <input value="" name="newPassword" required class="form-control" type="password" placeholder="Nhập mật khẩu mới" id="newPassword">
                                    </div>                                                        
                                </div>
                                <div class="row mt-3">                  
                                    <div class="form-group">
                                        <label for="phone">Xác nhận mật khẩu mới</label>
                                        <input value="" name="confirmNewPassword" required class="form-control" type="password" placeholder="Nhập xác nhận mật khẩu mới" id="confirmNewPassword">
                                    </div>                                                        
                                </div>		
                                <div class="text-center btn-edit"><button class="btn btn-primary profile-button" type="submit">Đổi mật khẩu</button></div>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- /container -->
        </main>
      </div>
    </div>
</div>

@endsection
