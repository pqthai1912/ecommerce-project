@extends('admin.layouts.app')

@section('content')
{{--    <div class="container">--}}
{{--        <div class="row justify-content-center">--}}
{{--            <div class="col-md-8">--}}
{{--                <div class="card">--}}
{{--                    <div class="card-header">{{ __('Dashboard') }}</div>--}}

{{--                    <div class="card-body">--}}
{{--                        You are a Admin User.--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
    <div class="wrapper ">
        <div class="sidebar" data-color="green">
            <div class="logo">
                <a class="simple-text logo-mini">
                    <img class="avatar border-gray rounded-circle" src="{{url('/image/avatar.jpg')}}" alt="avatar">
                </a>
                <a class="simple-text logo-normal">
                    <b> ADMIN: DI</b>
                </a>
            </div>
            <div class="sidebar-wrapper" id="sidebar-wrapper">
                <ul class="nav">
                    <li class="active">
                        <a href="./dashboard.html">
                            <i class="fa fa-dashboard"></i>
                            <p><b>Dashboard</b></p>
                        </a>
                    </li>
                    <li>
                        <a href="./user.html">
                            <i class="fa fa-vcard"></i>
                            <p>User Profile</p>
                        </a>
                    </li>
                    <li>
                        <a href="./account.html">
                            <i class="fa fa-group"></i>
                            <p>Quản lý tài khoản</p>
                        </a>
                    </li>
                    <li>
                        <a href="./type_product.html">
                            <i class="fa fa-shopping-bag"></i>
                            <p>Quản lý loại sản phẩm</p>
                        </a>
                    </li>
                    <li>
                        <a href="./brand.html">
                            <i class="fa fa-building"></i>
                            <p>Quản lý hãng sản xuất</p>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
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

                <footer class="footer">
                    <div class=" container-fluid ">
                        <div class="copyright" id="copyright">
                            &copy; 2022, Designed by DT Coded by Di
                        </div>
                    </div>
                </footer>
            </div>
        </div>
@endsection
