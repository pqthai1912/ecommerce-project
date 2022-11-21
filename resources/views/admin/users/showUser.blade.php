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
  <div class="panel-header panel-header-sm">
  </div>

    <div class="content">
        <div class="card">
        <a href="{{route('user.index')}}" class="text-success "><i class="fa fa-solid fa-2x fa-angle-left mb-3 ml-3"></i></a>

        <div class="container-fluid ">
            <div class="wrapper row">
                @if($user->profileUsers)
                    <div class="preview col-md-6">
                            <div class="preview-pic tab-content" >
                                <div class="tab-pane active" id="pic-1"><img src="{{url(($user->profileUsers->avatar != null) ? $user->profileUsers->avatar : '/img/default-avatar.png')}}" alt="Img" height="100%"/></div>
                            </div>
                    </div>
                    <div class="details col-md-6">
                        <h3 class="product-title">{{$user->name}}</h3>
                        <h4 class="price"><span>{{$user->email}} </span></h4>
                        <p>Số điện thoại: {{($user->profileUsers->phone != null) ? $user->profileUsers->phone : 'Chưa cập nhật'}}</p>
                    </div>
                    <div class="d-block">
                        <p>Địa chỉ: {{($user->profileUsers->address != null) ? $user->profileUsers->address : 'Chưa cập nhật'}}</p>
                    </div>
                @else
                    <div class="preview col-md-6">
                        <div class="preview-pic tab-content" >
                            <div class="tab-pane active" id="pic-1"><img src="{{url('/img/default-avatar.png')}}" alt="Img" height="100%"/></div>
                        </div>
                    </div>
                    <div class="details col-md-6">
                        <h3 class="product-title">{{$user->name}}</h3>
                        <h4 class="price"><span>{{$user->email}} </span></h4>
                        <p>Số điện thoại: Chưa cập nhật</p>
                    </div>
                    <div class="d-block">
                        <p>Địa chỉ: Chưa cập nhật</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
