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
            <a class="navbar-brand" href="#pablo">Danh sách tài khoản</a>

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
                            <img src="{{asset('img/user2-160x160.jpg') }}" class="img-circle" alt="User Image">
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
                            <img src="{{asset('img/user3-128x128.jpg') }}" class="img-circle" alt="User Image">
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
                            <img src="{{asset('img/user2-160x160.jpg') }}" class="img-circle" alt="User Image">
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
                            <img src="{{asset('img/user2-160x160.jpg') }}" class="img-circle" alt="User Image">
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
        <div class="row">
          <div class="col-md-12">
            <div class="card">
              <div class="card-body">
                <h4 class="card-title text-success text-uppercase"> <b>Danh sách tài khoản nhà bán hàng</b></h4>
                <div class="row">
                  <div class="col-md-4">
                    <a href="#addAccount" class="btn btn-success" data-toggle="modal"><i class="fa fa-plus-circle fa-lg" aria-hidden="true"></i> <span style="font-size: 1.2rem;">&nbsp;Tạo/Duyệt tài khoản mới?</span></a>
                  </div>
                  <div class="col-md-4"></div>
                  <div class="col-md-4">
                    <form>
                      <div class="input-group no-border">
                      <input type="text" value="" class="form-control" placeholder="Search...">
                      <div class="input-group-append">
                        <div class="input-group-text">
                        <i class="fa fa-search fa-lg"></i>
                        </div>
                      </div>
                      </div>
                    </form>
                  </div>
                </div>
                <div class="table-responsive">
                  <table class="table">
                    <thead class="text-success">
                      <th><b>STT</b></th>
                      <th><b>Tên nhà bán hàng</b></th>
                      <th><b>Tên tài khoản</b></th>
                      <th><b>Loại sản phẩm</b></th>
					            <th class="text-right"><b>Thao tác</b></th>
                    </thead>
                    <tbody>
                      <tr>
                        <td>
                          Số thứ tự hoặc mã
                        </td>
                        <td>
                          Shizuka
                        </td>
                        <td>
                          components
                        <td>
                          Bao gồm: vga, cpu, mainboard, ...
                        </td>
						            <td class="text-right ">
                          <a href="#editAccount" data-toggle="modal" style="margin-right:2vw"><i class="fa fa-pencil fa-2x text-warning" ></i></a>
						              <a href="#deleteAccount" data-toggle="modal"><i class="fa fa-trash fa-2x text-danger" ></i></a>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          Số thứ tự hoặc mã
                        </td>
                        <td>
                          Shizuka
                        </td>
                        <td>
                          gears
                        <td>
                          $36,738
                        </td>
						            <td class="text-right ">
                          <a href="#editAccount" data-toggle="modal" style="margin-right:2vw"><i class="fa fa-pencil fa-2x text-warning" ></i></a>
						              <a href="#deleteAccount" data-toggle="modal"><i class="fa fa-trash fa-2x text-danger" ></i></a>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          Số thứ tự hoặc mã
                        </td>
                        <td>
                          Shizuka
                        </td>
                        <td>
                          PC
                        <td>
                          $36,738
                        </td>
						            <td class="text-right ">
                          <a href="#editAccount" data-toggle="modal" style="margin-right:2vw"><i class="fa fa-pencil fa-2x text-warning" ></i></a>
						              <a href="#deleteAccount" data-toggle="modal"><i class="fa fa-trash fa-2x text-danger" ></i></a>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          Số thứ tự hoặc mã
                        </td>
                        <td>
                          Shizuka
                        </td>
                        <td>
                          screens
                        <td>
                          $36,738
                        </td>
						            <td class="text-right">
                          <a href="#editAccount" data-toggle="modal" style="margin-right:2vw"><i class="fa fa-pencil fa-2x text-warning" ></i></a>
						              <a href="#deleteAccount" data-toggle="modal"><i class="fa fa-trash fa-2x text-danger" ></i></a>
                        </td>
                      </tr>
                    </tbody>
                  </table>
                  <div class="clearfix">
                    <ul class="pagination" style="float:right">
                      <li class="page-item"><a href="#" class="page-link">Previous</a></li>
                      <li class="page-item active"><a href="#" class="page-link">1</a></li>
                      <li class="page-item"><a href="#" class="page-link">2</a></li>
                      <li class="page-item"><a href="#" class="page-link">3</a></li>
                      <li class="page-item"><a href="#" class="page-link">4</a></li>
                      <li class="page-item"><a href="#" class="page-link">5</a></li>
                      <li class="page-item"><a href="#" class="page-link">Next</a></li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
		<!-- Add Modal -->
		<div id="addAccount" class="modal fade">
			<div class="modal-dialog">
				<div class="modal-content">
					<form>
						<div class="modal-header text-justify">
							<h4 class="modal-title text-success"><b>TẠO TÀI KHOẢN</b></h4>
							<button type="button" class="close align-middle" data-dismiss="modal" aria-hidden="true">&times;</button>
						</div>
						<div class="modal-body">
							<div class="form-group">
								<label>Tên nhà bán hàng</label>
								<input type="text" class="form-control" required>
							</div>
							<div class="form-group">
								<label>Tên tài khoản - Email</label>
								<input type="email" class="form-control" required>
							</div>
							<div class="form-group">
								<label>Mật khẩu</label>
								<input type="text" class="form-control" required></textarea>
							</div>
							<div class="form-group">
								<label>Loại mật khẩu</label>
								<input type="text" class="form-control" required>
							</div>
						</div>
						<div class="modal-footer">
							<input type="button" class="btn btn-default" data-dismiss="modal" value="Hủy">
							<input type="submit" class="btn btn-success" value="Tạo">
						</div>
					</form>
				</div>
			</div>
		</div>
		<!-- Edit Modal -->
    <div id="editAccount" class="modal fade">
			<div class="modal-dialog">
				<div class="modal-content">
					<form>
						<div class="modal-header text-justify">
							<h4 class="modal-title text-warning"><b>CẬP NHẬT TÀI KHOẢN</b></h4>
							<button type="button" class="close align-middle" data-dismiss="modal" aria-hidden="true">&times;</button>
						</div>
						<div class="modal-body">
							<div class="form-group">
								<label>Tên nhà bán hàng</label>
								<input type="text" class="form-control" required>
							</div>
							<div class="form-group">
								<label>Tên tài khoản - Email</label>
								<input type="email" class="form-control" required>
							</div>
							<div class="form-group">
								<label>Mật khẩu</label>
								<input type="text" class="form-control" required></textarea>
							</div>
							<div class="form-group">
								<label>Loại sản phẩm</label>
								<input type="text" class="form-control" required>
							</div>
						</div>
						<div class="modal-footer">
							<input type="button" class="btn btn-default" data-dismiss="modal" value="Hủy">
							<input type="submit" class="btn btn-warning" value="Cập nhật">
						</div>
					</form>
				</div>
			</div>
		</div>
		<!-- Delete Modal HTML -->
		<div id="deleteAccount" class="modal fade">
			<div class="modal-dialog">
				<div class="modal-content">
					<form>
						<div class="modal-header">
							<h4 class="modal-title text-danger">XÓA TÀI KHOẢN</h4>
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
						</div>
						<div class="modal-body">
							<p>Bạn có chắc muốn xóa tài khoản ... hem?</p>
							<p class="text-danger"><small>Xóa rồi thì không thể phục hồi nữa</small></p>
						</div>
						<div class="modal-footer">
							<input type="button" class="btn btn-default" data-dismiss="modal" value="Cancel">
							<input type="submit" class="btn btn-danger" value="Xóa">
						</div>
					</form>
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
    <script>
      $(document).ready(function() {
          $(".tab").removeClass("active");
          // $(".tab").addClass("active"); // instead of this do the below 
          $("#tab-3").addClass("active");   
      });
    </script>
@endsection
