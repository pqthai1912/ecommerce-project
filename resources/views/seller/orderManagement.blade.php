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
        <a class="navbar-brand" href="#pablo">QUẢN LÝ ĐƠN ĐẶT HÀNG</a>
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
            <h4 class="card-title text-primary text-uppercase"> <b>Danh sách ĐƠN ĐẶT HÀNG</b></h4>
            <div class="row">
              <div class="col-md-4"></div>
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
                <thead class="text-primary">
                  <th><b>STT/Mã đơn hàng</b></th>
                  <th><b>Các sản phẩm</b></th>
                  <th><b>Tổng giá tiền</b></th>
                  <th><b>Tên khách hàng</b></th>
                  <th><b>Trạng thái</b></th>
                  <th class="text-right"><b>Thao tác</b></th>
                </thead>
                <tbody>
                  <tr>
                    <td>
                      Số thứ tự hoặc mã
                    </td>
                    <td>
                      <div>Doraemon<span> x1</span></div>
                      <div>Nobita<span> x1</span></div>
                      <div>Shizuka<span> x1</span></div>
                      <div>Suneo<span> x1</span></div>
                      <div>Jian<span> x1</span></div>
                    </td>
                    <td>
                      99000
                    <td>
                      Kaito
                    </td>
                    <td class="status-center">
                      <a href="#addAccount" data-toggle="modal" class="pending-SellerAccount">Chờ xác nhận</a>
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
                    <td class="status-center">
                      <span href="#addAccount" class="approved-SellerAccount">Đã xác nhận</span>
                    </td>
                    <td class="text-right ">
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
        $("#tab-5").addClass("active");
    });
</script>
@endsection
