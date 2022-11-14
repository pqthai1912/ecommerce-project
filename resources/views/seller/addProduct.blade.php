@extends('seller.layouts.app')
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
        <a class="navbar-brand" href="#pablo">Thêm sản phẩm</a>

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
      <div class="card-body">
        <h4 class="card-title text-primary text-uppercase modal-header" style="padding: 0px"> <b>Thêm sản phẩm</b></h4>
        <ul class="nav nav-tabs" role="tablist">
          <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#home">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#menu1">Menu 1</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#menu2">Menu 2</a>
          </li>
        </ul>
        <!-- Tab panes -->
        <div class="tab-content">
          <div id="home" class="container tab-pane active"><br>
            <form lass="row">
              <div class="row justify-content-md-center">
                <div class="col-md col-sm col-xs">					
                      <div class="form-group">
                        <label><b>Mã sản phẩm</b></label>
                        <input type="text" class="form-control" required>
                      </div>
                      <div class="mb-3">
                        <label class="form-label"><b>Hình ảnh</b></label>
                        <input id="file-upload-button" type="file" accept="image/*"class="form-control" required multiple>
                      </div>
                      <div class="form-group">
                        <label><b>Tên sản phẩm</b></label>
                        <input type="email" class="form-control" required>
                      </div>
                      <div class="form-group">
                        <label><b>Loại sản phẩm</b></label>
                        <select class="form-control">
                          <option>1</option>
                          <option>2</option>
                          <option>3</option>
                          <option>4</option>
                          <option>5</option>
                        </select>
                      </div>
                </div>
                <div style="border-left: 1px solid rgb(114, 114, 114); height: 310px;">
                </div>
                <div class="col-md col-sm col-xs">			
                      
                      <div class="mb-3">
                        <label class="form-label"><b>Giá bán</b></label>
                        <input type="number" class="form-control" required>
                      </div>
                      <div class="form-group">
                        <label><b>Kích cỡ (Nếu có)</b></label>
                        <input type="email" class="form-control" required>
                      </div>
                      <div class="form-group">
                        <label><b>Màu sắc (Nếu có)</b></label>
                        <input type="email" class="form-control" required>
                      </div>
                      <div class="form-group">
                        <label><b>Mô tả</b></label>
                        <textarea class="form-control" required></textarea>
                      </div>
                </div>
              </div>
              <div class="modal-footer justify-content-md-start">
                <input type="submit" class="btn btn-primary" value="Thêm">
              </div>
            </form>
          </div>
          <div id="menu1" class="container tab-pane fade"><br>
            <h3>Menu 1</h3>
            <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
          </div>
          <div id="menu2" class="container tab-pane fade"><br>
            <h3>Menu 2</h3>
            <p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam.</p>
          </div>
          </div>

      </div>
    </div>     
  </div>
  <footer class="footer">
    <div class=" container-fluid ">
      <div class="copyright" id="copyright">
        &copy; 2022, Designed by DT Coded by Di
      </div>
    </div>
  </footer>
</div>
@endsection
