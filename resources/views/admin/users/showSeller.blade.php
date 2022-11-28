@extends('admin.layouts.app')

@section('content')
<div class="main-panel" id="main-panel">
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-transparent  bg-primary  navbar-absolute">
    <div class="container-fluid">
      <div class="navbar-wrapper">
        <div class="navbar-toggle">
          <button type="button" class="navbar-toggler">
            <span class="navbar-toggler-bar bar1"></span>
            <span class="navbar-toggler-bar bar2"></span>
            <span class="navbar-toggler-bar bar3"></span>
          </button>
        </div>
        <a class="navbar-brand" href="#pablo">Thông tin chi tiết</a>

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
                        <img src="./img/user2-160x160.jpg" class="img-circle" alt="User Image">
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
                        <img src="./img/user3-128x128.jpg" class="img-circle" alt="User Image">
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
                        <img src="./img/user4-128x128.jpg" class="img-circle" alt="User Image">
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
                        <img src="./img/user4-128x128.jpg" class="img-circle" alt="User Image">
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
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation" aria-controls="navigation-index" aria-expanded="false" aria-label="Toggle navigation">
      </button>
    </div>
  </nav>
  <!-- End Navbar -->
  <div class="panel-header panel-header-sm"></div>

    <div class="content">
      <div class="row">
        <div class="col-md-4">
          <div class="card card-user">
            <div class="image">
              <img src="{{asset('img/background-Login.jpg')}}" alt="...">
            </div>
            <div class="card-body">
              <div class="author">
                  <img class="avatar border-gray" src="{{url(($seller->logo != null) ? $seller->logo : '/img/logoStore.png')}}" alt="Img">
                  <h5 class="title">{{$seller->store_name}}</h5>
                  <div>
                      @if(!$seller->approved)
                          <form action="{{route('seller.update',$seller->id)}}" method="post">
                              @csrf
                              @method('PUT')
                              <button class="btn btn-success">Duyệt</button>
                          </form>
                          <form action="{{route('seller.destroy',$seller->id)}}" method="post">
                              @csrf
                              @method('DELETE')
                              <button class="btn btn-danger">Từ chối</button>
                          </form>
                      @endif
                  </div>

              </div>
            </div>
          </div>
        </div>
        <div class="col-md-8">
          <div class="card">
            <div class="card-header">
              <a href="{{route('seller.index')}}" class="text-success"><i class="fa fa-solid fa-2x fa-angle-left mb-2"></i></a>
              <h5 class="title">Hồ sơ nhà bán</h5>
            </div>
            <div class="card-body">
              <form>
                <div class="row">
                  <div class="col-md-6 pr-1">
                    <div class="form-group">
                        <label>Họ tên</label>
                        <input type="text" class="form-control" disabled="" placeholder="Username" value="{{$seller->name}}">
                    </div>
                  </div>
                  <div class="col-md-6 pl-1">
                    <div class="form-group">
                      <label for="identity_card">CCCD/CMND</label>
                      <input type="text" class="form-control" disabled="" placeholder="identity_card" value="{{$seller->identity_card}}">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-6 pr-1">
                    <div class="form-group">
                      <label>Tên cửa hàng</label>
                      <input type="text" class="form-control" disabled="" placeholder="store_name" value="{{$seller->store_name}}">
                    </div>
                  </div>
                  <div class="col-md-6 pl-1">
                    <div class="form-group">
                      <label for="Logo">Email</label>
                      <input type="text" class="form-control" disabled="" placeholder="Email" value="{{($seller->user->email != null) ? $seller->user->email : 'Chưa cập nhật email'}}">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label>Số điện thoại</label>
                      <input type="text" class="form-control" disabled="" placeholder="Home Address" value="{{$seller->phone}}">
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-group">
                      <label>Địa chỉ bán hàng</label>
                      <input type="text" class="form-control" disabled="" placeholder="Home Address" value="{{$seller->address}}">
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>

</div>

@endsection
