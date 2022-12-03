@extends('admin.layouts.app')

@section('content')
    <div class="main-panel" id="main-panel">
        <div class="panel-header panel-header-sm">
        </div>
        <div class="content">
            <div class="row">
                <div class="col-12">
                    <div class="card card-chart">
                        <div class="card-header ">
                            <div class="row">
                                <div class="col-sm-6 text-left">
                                    <h5 class="card-category">Total Shipments</h5>
                                    <h2 class="card-title">Performance</h2>
                                </div>
                                <div class="col-sm-6">
                                    <div class="btn-group btn-group-toggle float-right" data-toggle="buttons">
                                        <label class="btn btn-sm btn-primary btn-simple active" id="0">
                                            <input type="radio" name="options" checked>
                                            <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">Accounts</span>
                                            <span class="d-block d-sm-none">
                              <i class="tim-icons icon-single-02"></i>
                            </span>
                                        </label>
                                        <label class="btn btn-sm btn-primary btn-simple" id="1">
                                            <input type="radio" class="d-none d-sm-none" name="options">
                                            <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">Purchases</span>
                                            <span class="d-block d-sm-none">
                              <i class="tim-icons icon-gift-2"></i>
                            </span>
                                        </label>
                                        <label class="btn btn-sm btn-primary btn-simple" id="2">
                                            <input type="radio" class="d-none" name="options">
                                            <span class="d-none d-sm-block d-md-block d-lg-block d-xl-block">Sessions</span>
                                            <span class="d-block d-sm-none">
                              <i class="tim-icons icon-tap-02"></i>
                            </span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="chart-area">
                                <canvas id="chartBig1"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4">
                    <div class="card card-chart">
                        <div class="card-header">
                            <h5 class="card-category">Total Shipments</h5>
                            <h3 class="card-title"><i class="tim-icons icon-bell-55 text-primary"></i> 763,215</h3>
                        </div>
                        <div class="card-body">
                            <div class="chart-area">
                                <canvas id="chartLinePurple"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card card-chart">
                        <div class="card-header">
                            <h5 class="card-category">Daily Sales</h5>
                            <h3 class="card-title"><i class="tim-icons icon-delivery-fast text-info"></i> 3,500€</h3>
                        </div>
                        <div class="card-body">
                            <div class="chart-area">
                                <canvas id="CountryChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card card-chart">
                        <div class="card-header">
                            <h5 class="card-category">Completed Tasks</h5>
                            <h3 class="card-title"><i class="tim-icons icon-send text-success"></i> 12,100K</h3>
                        </div>
                        <div class="card-body">
                            <div class="chart-area">
                                <canvas id="chartLineGreen"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6 col-md-12">
                    <div class="card card-tasks">
                        <div class="card-header ">
                            <h6 class="title d-inline">Tasks(5)</h6>
                            <p class="card-category d-inline">today</p>
                            <div class="dropdown">
                                <button type="button" class="btn btn-link dropdown-toggle btn-icon" data-toggle="dropdown">
                                    <i class="tim-icons icon-settings-gear-63"></i>
                                </button>
                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuLink">
                                    <a class="dropdown-item" href="#pablo">Action</a>
                                    <a class="dropdown-item" href="#pablo">Another action</a>
                                    <a class="dropdown-item" href="#pablo">Something else</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body ">
                            <div class="table-full-width table-responsive">
                                <table class="table">
                                    <tbody>
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <label class="form-check-label">
                                                    <input class="form-check-input" type="checkbox" value="">
                                                    <span class="form-check-sign">
                                    <span class="check"></span>
                                  </span>
                                                </label>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="title">Update the Documentation</p>
                                            <p class="text-muted">Dwuamish Head, Seattle, WA 8:47 AM</p>
                                        </td>
                                        <td class="td-actions text-right">
                                            <button type="button" rel="tooltip" title="" class="btn btn-link" data-original-title="Edit Task">
                                                <i class="tim-icons icon-pencil"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <label class="form-check-label">
                                                    <input class="form-check-input" type="checkbox" value="" checked="">
                                                    <span class="form-check-sign">
                                    <span class="check"></span>
                                  </span>
                                                </label>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="title">GDPR Compliance</p>
                                            <p class="text-muted">The GDPR is a regulation that requires businesses to protect the personal data and privacy of Europe citizens for transactions that occur within EU member states.</p>
                                        </td>
                                        <td class="td-actions text-right">
                                            <button type="button" rel="tooltip" title="" class="btn btn-link" data-original-title="Edit Task">
                                                <i class="tim-icons icon-pencil"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <label class="form-check-label">
                                                    <input class="form-check-input" type="checkbox" value="">
                                                    <span class="form-check-sign">
                                    <span class="check"></span>
                                  </span>
                                                </label>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="title">Solve the issues</p>
                                            <p class="text-muted">Fifty percent of all respondents said they would be more likely to shop at a company </p>
                                        </td>
                                        <td class="td-actions text-right">
                                            <button type="button" rel="tooltip" title="" class="btn btn-link" data-original-title="Edit Task">
                                                <i class="tim-icons icon-pencil"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <label class="form-check-label">
                                                    <input class="form-check-input" type="checkbox" value="">
                                                    <span class="form-check-sign">
                                    <span class="check"></span>
                                  </span>
                                                </label>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="title">Release v2.0.0</p>
                                            <p class="text-muted">Ra Ave SW, Seattle, WA 98116, SUA 11:19 AM</p>
                                        </td>
                                        <td class="td-actions text-right">
                                            <button type="button" rel="tooltip" title="" class="btn btn-link" data-original-title="Edit Task">
                                                <i class="tim-icons icon-pencil"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <label class="form-check-label">
                                                    <input class="form-check-input" type="checkbox" value="">
                                                    <span class="form-check-sign">
                                    <span class="check"></span>
                                  </span>
                                                </label>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="title">Export the processed files</p>
                                            <p class="text-muted">The report also shows that consumers will not easily forgive a company once a breach exposing their personal data occurs. </p>
                                        </td>
                                        <td class="td-actions text-right">
                                            <button type="button" rel="tooltip" title="" class="btn btn-link" data-original-title="Edit Task">
                                                <i class="tim-icons icon-pencil"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <label class="form-check-label">
                                                    <input class="form-check-input" type="checkbox" value="">
                                                    <span class="form-check-sign">
                                    <span class="check"></span>
                                  </span>
                                                </label>
                                            </div>
                                        </td>
                                        <td>
                                            <p class="title">Arival at export process</p>
                                            <p class="text-muted">Capitol Hill, Seattle, WA 12:34 AM</p>
                                        </td>
                                        <td class="td-actions text-right">
                                            <button type="button" rel="tooltip" title="" class="btn btn-link" data-original-title="Edit Task">
                                                <i class="tim-icons icon-pencil"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12">
                    <div class="card ">
                        <div class="card-header">
                            <h4 class="card-title"> Simple Table</h4>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table tablesorter " id="">
                                    <thead class=" text-primary">
                                    <tr>
                                        <th>
                                            Name
                                        </th>
                                        <th>
                                            Country
                                        </th>
                                        <th>
                                            City
                                        </th>
                                        <th class="text-center">
                                            Salary
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr>
                                        <td>
                                            Dakota Rice
                                        </td>
                                        <td>
                                            Niger
                                        </td>
                                        <td>
                                            Oud-Turnhout
                                        </td>
                                        <td class="text-center">
                                            $36,738
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Minerva Hooper
                                        </td>
                                        <td>
                                            Curaçao
                                        </td>
                                        <td>
                                            Sinaai-Waas
                                        </td>
                                        <td class="text-center">
                                            $23,789
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Sage Rodriguez
                                        </td>
                                        <td>
                                            Netherlands
                                        </td>
                                        <td>
                                            Baileux
                                        </td>
                                        <td class="text-center">
                                            $56,142
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Philip Chaney
                                        </td>
                                        <td>
                                            Korea, South
                                        </td>
                                        <td>
                                            Overland Park
                                        </td>
                                        <td class="text-center">
                                            $38,735
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Doris Greene
                                        </td>
                                        <td>
                                            Malawi
                                        </td>
                                        <td>
                                            Feldkirchen in Kärnten
                                        </td>
                                        <td class="text-center">
                                            $63,542
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Mason Porter
                                        </td>
                                        <td>
                                            Chile
                                        </td>
                                        <td>
                                            Gloucester
                                        </td>
                                        <td class="text-center">
                                            $78,615
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            Jon Porter
                                        </td>
                                        <td>
                                            Portugal
                                        </td>
                                        <td>
                                            Gloucester
                                        </td>
                                        <td class="text-center">
                                            $98,615
                                        </td>
                                    </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>


{{--<div class="main-panel" id="main-panel">--}}
{{--      <!-- Navbar -->--}}
{{--      <nav class="navbar navbar-expand-lg navbar-transparent bg-primary navbar-absolute">--}}
{{--        <div class="container-fluid">--}}
{{--          <div class="navbar-wrapper">--}}
{{--		  <!-- Hiện thanh menu khi thu nhỏ -->--}}
{{--            <div class="navbar-toggle">--}}
{{--              <button type="button" class="navbar-toggler">--}}
{{--                <span class="navbar-toggler-bar bar1"></span>--}}
{{--                <span class="navbar-toggler-bar bar2"></span>--}}
{{--                <span class="navbar-toggler-bar bar3"></span>--}}
{{--              </button>--}}
{{--            </div>--}}
{{--            <a class="navbar-brand" href="#pablo">Dashboard</a>--}}

{{--            <ul class="nav navbar-nav" id="notify-menu">--}}
{{--              <!-- Messages: style can be found in dropdown.less-->--}}
{{--              <li class="dropdown messages-menu">--}}
{{--                <a href="#" class="dropdown-toggle" data-toggle="dropdown">--}}
{{--                  <i class="fa fa-envelope-o fa-lg"></i>--}}
{{--                  <span class="label label-success label-float">4</span>--}}
{{--                </a>--}}
{{--                <ul class="dropdown-menu">--}}
{{--                  <li class="header">You have 4 messages</li>--}}
{{--                  <li>--}}
{{--                    <!-- inner menu: contains the actual data -->--}}
{{--                    <ul class="menu">--}}
{{--                      <li><!-- start message -->--}}
{{--                        <a href="#" class="lineMessage">--}}
{{--                          <div class="pull-left">--}}
{{--                            <img src="{{asset('img/user2-160x160.jpg') }}" class="img-circle" alt="User Image">--}}
{{--                          </div>--}}
{{--                          <h4>--}}
{{--                            Support Team--}}
{{--                            <small><i class="fa fa-clock-o"></i> 5 mins</small>--}}
{{--                          </h4>--}}
{{--                          <p>Why not buy a new awesome theme?</p>--}}
{{--                        </a>--}}
{{--                      </li>--}}
{{--                      <!-- end message -->--}}
{{--                      <li>--}}
{{--                        <a href="#" class="lineMessage">--}}
{{--                          <div class="pull-left">--}}
{{--                            <img src="{{asset('img/user3-128x128.jpg') }}" class="img-circle" alt="User Image">--}}
{{--                          </div>--}}
{{--                          <h4>--}}
{{--                            AdminLTE Team--}}
{{--                            <small><i class="fa fa-clock-o"></i> 2 hours</small>--}}
{{--                          </h4>--}}
{{--                          <p>Why not buy a new awesome theme?</p>--}}
{{--                        </a>--}}
{{--                      </li>--}}
{{--                      <li>--}}
{{--                        <a href="#" class="lineMessage">--}}
{{--                          <div class="pull-left">--}}
{{--                            <img src="{{asset('img/user2-160x160.jpg') }}" class="img-circle" alt="User Image">--}}
{{--                          </div>--}}
{{--                          <h4>--}}
{{--                            Developers--}}
{{--                            <small><i class="fa fa-clock-o"></i> Today</small>--}}
{{--                          </h4>--}}
{{--                          <p>Why not buy a new awesome theme?</p>--}}
{{--                        </a>--}}
{{--                      </li>--}}
{{--                      <li>--}}
{{--                        <a href="#" class="lineMessage">--}}
{{--                          <div class="pull-left">--}}
{{--                            <img src="{{asset('img/user2-160x160.jpg') }}" class="img-circle" alt="User Image">--}}
{{--                          </div>--}}
{{--                          <h4>--}}
{{--                            Developers--}}
{{--                            <small><i class="fa fa-clock-o"></i> Today</small>--}}
{{--                          </h4>--}}
{{--                          <p>Why not buy a new awesome theme?</p>--}}
{{--                        </a>--}}
{{--                      </li>--}}
{{--                    </ul>--}}
{{--                  </li>--}}
{{--                  <li class="SeeAll footer"><a href="#">See All Messages</a></li>--}}
{{--                </ul>--}}
{{--              </li>--}}
{{--              <!-- Notifications: style can be found in dropdown.less -->--}}
{{--              <li class="dropdown notifications-menu">--}}
{{--                <a href="#" class="dropdown-toggle" data-toggle="dropdown">--}}
{{--                  <i class="fa fa-bell-o fa-lg"></i>--}}
{{--                  <span class="label label-warning">9</span>--}}
{{--                </a>--}}
{{--                <ul class="dropdown-menu">--}}
{{--                  <li class="header">You have 10 notifications</li>--}}
{{--                  <li>--}}
{{--                    <!-- inner menu: contains the actual data -->--}}
{{--                    <ul class="menu">--}}
{{--                      <li>--}}
{{--                        <a href="#" class="lineMessage">--}}
{{--                          <i class="fa fa-users text-aqua"></i> 5 new members joined today--}}
{{--                        </a>--}}
{{--                      </li>--}}
{{--                    </ul>--}}
{{--                  </li>--}}
{{--                  <li class="SeeAll footer"><a href="#">View all</a></li>--}}
{{--                </ul>--}}
{{--              </li>--}}
{{--              <!-- Tasks: style can be found in dropdown.less -->--}}

{{--              <!-- User Account: style can be found in dropdown.less -->--}}
{{--              <!-- Control Sidebar Toggle Button -->--}}
{{--            </ul>--}}
{{--          </div>--}}
{{--		      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation" aria-controls="navigation-index" aria-expanded="false" aria-label="Toggle navigation">--}}
{{--          </button>--}}
{{--        </div>--}}
{{--      </nav>--}}
{{--      <!-- End Navbar -->--}}
{{--      <div class="panel-header panel-header-lg">--}}
{{--        <canvas id="bigDashboardChart"></canvas>--}}
{{--      </div>--}}
{{--      <div class="content">--}}
{{--        <div class="row">--}}
{{--          <div class="col-lg-4">--}}
{{--            <div class="card card-chart">--}}
{{--              <div class="card-header">--}}
{{--                <h5 class="card-category">Global Sales</h5>--}}
{{--                <h4 class="card-title">Shipped Products</h4>--}}
{{--              </div>--}}
{{--              <div class="card-body">--}}
{{--                <div class="chart-area">--}}
{{--                  <canvas id="lineChartExample"></canvas>--}}
{{--                </div>--}}
{{--              </div>--}}
{{--              <div class="card-footer">--}}
{{--                <div class="stats">--}}
{{--                  <i class="fa fa-refresh"></i> Just Updated--}}
{{--                </div>--}}
{{--              </div>--}}
{{--            </div>--}}
{{--          </div>--}}
{{--          <div class="col-lg-4 col-md-6">--}}
{{--            <div class="card card-chart">--}}
{{--              <div class="card-header">--}}
{{--                <h5 class="card-category">2018 Sales</h5>--}}
{{--                <h4 class="card-title">All products</h4>--}}
{{--              </div>--}}
{{--              <div class="card-body">--}}
{{--                <div class="chart-area">--}}
{{--                  <canvas id="lineChartExampleWithNumbersAndGrid"></canvas>--}}
{{--                </div>--}}
{{--              </div>--}}
{{--              <div class="card-footer">--}}
{{--                <div class="stats">--}}
{{--                  <i class="fa fa-refresh"></i> Just Updated--}}
{{--                </div>--}}
{{--              </div>--}}
{{--            </div>--}}
{{--          </div>--}}
{{--          <div class="col-lg-4 col-md-6">--}}
{{--            <div class="card card-chart">--}}
{{--              <div class="card-header">--}}
{{--                <h5 class="card-category">Email Statistics</h5>--}}
{{--                <h4 class="card-title">24 Hours Performance</h4>--}}
{{--              </div>--}}
{{--              <div class="card-body">--}}
{{--                <div class="chart-area">--}}
{{--                  <canvas id="barChartSimpleGradientsNumbers"></canvas>--}}
{{--                </div>--}}
{{--              </div>--}}
{{--              <div class="card-footer">--}}
{{--                <div class="stats">--}}
{{--                  <i class="fa fa-refresh"></i> Last 7 days--}}
{{--                </div>--}}
{{--              </div>--}}
{{--            </div>--}}
{{--          </div>--}}
{{--		  <div class="col-md-12">--}}
{{--        <div class="card">--}}
{{--          <!--<div class="card-header">--}}
{{--            <div class="row">--}}
{{--                <div class="col-md-4 text-success">--}}
{{--                  <h5><b>Thống kê theo</b></h5>--}}
{{--                </div>--}}
{{--                <div class="col-md-4">--}}
{{--                  <select id="sort" class="form-control form-control-sm col-md-4">--}}
{{--                    <option>Ngày</option>--}}
{{--                    <optgroup label="Tháng">--}}
{{--                      <option>Tháng 1</option>--}}
{{--                      <option>Tháng 2</option>--}}
{{--                      <option>Tháng 3</option>--}}
{{--                      <option>Tháng 4</option>--}}
{{--                      <option>Tháng 5</option>--}}
{{--                      <option>Tháng 6</option>--}}
{{--                      <option>Tháng 7</option>--}}
{{--                      <option>Tháng 8</option>--}}
{{--                      <option>Tháng 9</option>--}}
{{--                      <option>Tháng 10</option>--}}
{{--                      <option>Tháng 11</option>--}}
{{--                      <option>Tháng 12</option>--}}
{{--                    </optgroup>--}}
{{--                    <optgroup label="Năm">--}}
{{--                      <option>2020</option>--}}
{{--                      <option>2021</option>--}}
{{--                      <option>2022</option>--}}
{{--                    </optgroup>--}}
{{--                    </select>--}}
{{--                </div>--}}
{{--                <div class="col-md-4">--}}
{{--                  <div class="input-group no-border">--}}
{{--                    <input type="text" value="" class="form-control" placeholder="Search...">--}}
{{--                    <div class="input-group-append">--}}
{{--                      <div class="input-group-text">--}}
{{--                      <i class="fa fa-search fa-lg"></i>--}}
{{--                      </div>--}}
{{--                    </div>--}}
{{--                    </div>--}}
{{--                </div>--}}

{{--              </div>--}}
{{--          </div>-->--}}

{{--          <div class="card-body">--}}
{{--            <div class="table-responsive">--}}
{{--            <table class="table">--}}
{{--				    <thead>--}}
{{--					    <th class="text-success col-md-2"><h6><b>Thống kê theo</b></h6></th>--}}
{{--						<th>--}}
{{--							<select id="sort" class="form-control form-control-sm col-md-4">--}}
{{--							<option>Ngày</option>--}}
{{--							<optgroup label="Tháng">--}}
{{--								<option>Tháng 1</option>--}}
{{--								<option>Tháng 2</option>--}}
{{--								<option>Tháng 3</option>--}}
{{--								<option>Tháng 4</option>--}}
{{--								<option>Tháng 5</option>--}}
{{--								<option>Tháng 6</option>--}}
{{--								<option>Tháng 7</option>--}}
{{--								<option>Tháng 8</option>--}}
{{--								<option>Tháng 9</option>--}}
{{--								<option>Tháng 10</option>--}}
{{--								<option>Tháng 11</option>--}}
{{--								<option>Tháng 12</option>--}}
{{--							</optgroup>--}}
{{--							<optgroup label="Năm">--}}
{{--								<option>2020</option>--}}
{{--								<option>2021</option>--}}
{{--								<option>2022</option>--}}
{{--							</optgroup>--}}
{{--							</select>--}}
{{--						</th>--}}
{{--						<th></th>--}}
{{--					    <th class="text-right">--}}
{{--							<form>--}}
{{--							  <div class="input-group no-border">--}}
{{--								<input type="text" value="" class="form-control" placeholder="Search...">--}}
{{--								<div class="input-group-append">--}}
{{--								  <div class="input-group-text">--}}
{{--									<i class="fa fa-search fa-lg"></i>--}}
{{--								  </div>--}}
{{--								</div>--}}
{{--							  </div>--}}
{{--							</form>--}}
{{--              </th>--}}
{{--                    </thead>--}}
{{--					<thead>--}}
{{--						<th></th>--}}
{{--						<th></th>--}}
{{--						<th></th>--}}
{{--						<th class="text-right text-white bg-success col-md-3">--}}
{{--							  <b> Tổng tiền: 189500000 VND</b>--}}
{{--						</th>--}}
{{--                    </thead>--}}
{{--                    <thead class="text-success">--}}
{{--                      <th>--}}
{{--                        <b>Mã đơn hàng</b>--}}
{{--                      </th>--}}
{{--                      <th>--}}
{{--                        <b>Chi tiết đơn hàng</b>--}}
{{--                      </th>--}}
{{--                      <th>--}}
{{--                        <b>Thời gian</b>--}}
{{--                      </th>--}}
{{--                      <th class="text-right">--}}
{{--                        <b>Tiền đơn hàng</b>--}}
{{--                      </th>--}}
{{--                    </thead>--}}
{{--                    <tbody>--}}
{{--                      <tr>--}}
{{--                        <td>--}}
{{--                          DH001--}}
{{--                        </td>--}}
{{--                        <td>--}}
{{--                          Đơn hàng tên số 1<br>--}}
{{--                          Đơn hàng tên số 2 <br>--}}
{{--                          Đơn hàng tên số 3--}}
{{--                        </td>--}}
{{--                        <td>--}}
{{--                          05/07/2022 17:07--}}
{{--                        </td>--}}
{{--                        <td class="text-right">--}}
{{--                          288000--}}
{{--                        </td>--}}
{{--                      </tr>--}}
{{--                      <tr>--}}
{{--                        <td>--}}
{{--                          DH001--}}
{{--                        </td>--}}
{{--                        <td>--}}
{{--                          Đơn hàng tên số 1<br>--}}
{{--                          Đơn hàng tên số 2 <br>--}}
{{--                          Đơn hàng tên số 3--}}
{{--                        </td>--}}
{{--                        <td>--}}
{{--                          05/07/2022 17:07--}}
{{--                        </td>--}}
{{--                        <td class="text-right">--}}
{{--                          288000--}}
{{--                        </td>--}}
{{--                      </tr>--}}
{{--					            <tr>--}}
{{--                        <td>--}}
{{--                          DH001--}}
{{--                        </td>--}}
{{--                        <td>--}}
{{--                          Đơn hàng tên số 1<br>--}}
{{--                          Đơn hàng tên số 2 <br>--}}
{{--                          Đơn hàng tên số 3--}}
{{--                        </td>--}}
{{--                        <td>--}}
{{--                          05/07/2022 17:07--}}
{{--                        </td>--}}
{{--                        <td class="text-right">--}}
{{--                          288000--}}
{{--                        </td>--}}
{{--                      </tr>--}}
{{--                    </tbody>--}}
{{--                  </table>--}}
{{--					<div class="clearfix">--}}
{{--						<ul class="pagination" style="float:right">--}}
{{--							<li class="page-item"><a href="#" class="page-link">Previous</a></li>--}}
{{--							<li class="page-item"><a href="#" class="page-link">1</a></li>--}}
{{--							<li class="page-item"><a href="#" class="page-link">2</a></li>--}}
{{--							<li class="page-item active"><a href="#" class="page-link">3</a></li>--}}
{{--							<li class="page-item"><a href="#" class="page-link">4</a></li>--}}
{{--							<li class="page-item"><a href="#" class="page-link">5</a></li>--}}
{{--							<li class="page-item"><a href="#" class="page-link">Next</a></li>--}}
{{--						</ul>--}}
{{--					</div>--}}
{{--                </div>--}}
{{--              </div>--}}
{{--            </div>--}}
{{--          </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--</div>--}}

{{--@section('js-dashboard')--}}

    <script>
        $(document).ready(function() {
            // Javascript method's body can be found in assets/js/demos.js
            demo.initDashboardPageCharts();
        });

    </script>
@endsection

{{--<script>--}}
{{--  $(document).ready(function() {--}}
{{--      $(".tab").removeClass("active");--}}
{{--      // $(".tab").addClass("active"); // instead of this do the below--}}
{{--      $("#tab-1").addClass("active");--}}
{{--  });--}}
{{--</script>--}}
{{--@endsection--}}
