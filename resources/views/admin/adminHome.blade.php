@extends('admin.layouts.app')

@section('content')
<div class="main-panel" id="main-panel">
      <!-- Navbar -->
      <nav class="navbar navbar-expand-lg navbar-transparent bg-primary navbar-absolute">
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
            <a class="navbar-brand" href="#pablo">Dashboard</a>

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
      <div class="panel-header panel-header-lg">
        <canvas id="bigDashboardChart"></canvas>
      </div>
      <div class="content">
        <div class="row">
          <div class="col-lg-4">
            <div class="card card-chart">
              <div class="card-header">
                <h5 class="card-category">Global Sales</h5>
                <h4 class="card-title">Shipped Products</h4>
              </div>
              <div class="card-body">
                <div class="chart-area">
                  <canvas id="lineChartExample"></canvas>
                </div>
              </div>
              <div class="card-footer">
                <div class="stats">
                  <i class="fa fa-refresh"></i> Just Updated
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card card-chart">
              <div class="card-header">
                <h5 class="card-category">2018 Sales</h5>
                <h4 class="card-title">All products</h4>
              </div>
              <div class="card-body">
                <div class="chart-area">
                  <canvas id="lineChartExampleWithNumbersAndGrid"></canvas>
                </div>
              </div>
              <div class="card-footer">
                <div class="stats">
                  <i class="fa fa-refresh"></i> Just Updated
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4 col-md-6">
            <div class="card card-chart">
              <div class="card-header">
                <h5 class="card-category">Email Statistics</h5>
                <h4 class="card-title">24 Hours Performance</h4>
              </div>
              <div class="card-body">
                <div class="chart-area">
                  <canvas id="barChartSimpleGradientsNumbers"></canvas>
                </div>
              </div>
              <div class="card-footer">
                <div class="stats">
                  <i class="fa fa-refresh"></i> Last 7 days
                </div>
              </div>
            </div>
          </div>
		  <div class="col-md-12">
        <div class="card">
          <!--<div class="card-header">
            <div class="row">
                <div class="col-md-4 text-success">
                  <h5><b>Thống kê theo</b></h5>
                </div>
                <div class="col-md-4">
                  <select id="sort" class="form-control form-control-sm col-md-4">
                    <option>Ngày</option>
                    <optgroup label="Tháng">
                      <option>Tháng 1</option>
                      <option>Tháng 2</option>
                      <option>Tháng 3</option>
                      <option>Tháng 4</option>
                      <option>Tháng 5</option>
                      <option>Tháng 6</option>
                      <option>Tháng 7</option>
                      <option>Tháng 8</option>
                      <option>Tháng 9</option>
                      <option>Tháng 10</option>
                      <option>Tháng 11</option>
                      <option>Tháng 12</option>
                    </optgroup>
                    <optgroup label="Năm">
                      <option>2020</option>
                      <option>2021</option>
                      <option>2022</option>
                    </optgroup>
                    </select>
                </div>
                <div class="col-md-4">
                  <div class="input-group no-border">
                    <input type="text" value="" class="form-control" placeholder="Search...">
                    <div class="input-group-append">
                      <div class="input-group-text">
                      <i class="fa fa-search fa-lg"></i>
                      </div>
                    </div>
                    </div>
                </div>

              </div>
          </div>-->

          <div class="card-body">
            <div class="table-responsive">
            <table class="table">
				    <thead>
					    <th class="text-success col-md-2"><h6><b>Thống kê theo</b></h6></th>
						<th>
							<select id="sort" class="form-control form-control-sm col-md-4">
							<option>Ngày</option>
							<optgroup label="Tháng">
								<option>Tháng 1</option>
								<option>Tháng 2</option>
								<option>Tháng 3</option>
								<option>Tháng 4</option>
								<option>Tháng 5</option>
								<option>Tháng 6</option>
								<option>Tháng 7</option>
								<option>Tháng 8</option>
								<option>Tháng 9</option>
								<option>Tháng 10</option>
								<option>Tháng 11</option>
								<option>Tháng 12</option>
							</optgroup>
							<optgroup label="Năm">
								<option>2020</option>
								<option>2021</option>
								<option>2022</option>
							</optgroup>
							</select>
						</th>
						<th></th>
					    <th class="text-right">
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
              </th>
                    </thead>
					<thead>
						<th></th>
						<th></th>
						<th></th>
						<th class="text-right text-white bg-success col-md-3">
							  <b> Tổng tiền: 189500000 VND</b>
						</th>
                    </thead>
                    <thead class="text-success">
                      <th>
                        <b>Mã đơn hàng</b>
                      </th>
                      <th>
                        <b>Chi tiết đơn hàng</b>
                      </th>
                      <th>
                        <b>Thời gian</b>
                      </th>
                      <th class="text-right">
                        <b>Tiền đơn hàng</b>
                      </th>
                    </thead>
                    <tbody>
                      <tr>
                        <td>
                          DH001
                        </td>
                        <td>
                          Đơn hàng tên số 1<br>
                          Đơn hàng tên số 2 <br>
                          Đơn hàng tên số 3
                        </td>
                        <td>
                          05/07/2022 17:07
                        </td>
                        <td class="text-right">
                          288000
                        </td>
                      </tr>
                      <tr>
                        <td>
                          DH001
                        </td>
                        <td>
                          Đơn hàng tên số 1<br>
                          Đơn hàng tên số 2 <br>
                          Đơn hàng tên số 3
                        </td>
                        <td>
                          05/07/2022 17:07
                        </td>
                        <td class="text-right">
                          288000
                        </td>
                      </tr>
					            <tr>
                        <td>
                          DH001
                        </td>
                        <td>
                          Đơn hàng tên số 1<br>
                          Đơn hàng tên số 2 <br>
                          Đơn hàng tên số 3
                        </td>
                        <td>
                          05/07/2022 17:07
                        </td>
                        <td class="text-right">
                          288000
                        </td>
                      </tr>
                    </tbody>
                  </table>
					<div class="clearfix">
						<ul class="pagination" style="float:right">
							<li class="page-item"><a href="#" class="page-link">Previous</a></li>
							<li class="page-item"><a href="#" class="page-link">1</a></li>
							<li class="page-item"><a href="#" class="page-link">2</a></li>
							<li class="page-item active"><a href="#" class="page-link">3</a></li>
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
</div>
@section('js-dashboard')
    <script type="text/javascript" src="{{asset('js/demo.js')}}" defer></script>
    <script>
        $(document).ready(function() {
            // Javascript method's body can be found in assets/js/demos.js
            demo.initDashboardPageCharts();
        });

    </script>
@endsection
<script>
  $(document).ready(function() {
      $(".tab").removeClass("active");
      // $(".tab").addClass("active"); // instead of this do the below
      $("#tab-1").addClass("active");
  });
</script>
@endsection
