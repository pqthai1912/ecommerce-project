@extends('admin.layouts.app')

@section('content')
  <div class="wrapper ">
    <div class="sidebar" data-color="green">
      <div class="logo">
        <a class="simple-text logo-mini">
          <img class="avatar border-gray rounded-circle" src="./img/avatar.jpg" alt="avatar">
        </a>
        <a class="simple-text logo-normal">
          <b> ADMIN: DI</b>
        </a>
      </div>
      <div class="sidebar-wrapper" id="sidebar-wrapper">
        <ul class="nav">
          <li>
            <a href="./dashboard.html">
              <i class="fa fa-dashboard"></i>
              <p>Dashboard</p>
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
          <li  class="active">
            <a href="./brand.html">
              <i class="fa fa-building"></i>
              <p><b>Quản lý hãng sản xuất</b></p>
            </a>
          </li>
        </ul>
      </div>
    </div>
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
            <a class="navbar-brand" href="#pablo">Hãng sản xuất</a>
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
                <h4 class="card-title text-success text-uppercase"> <b>Danh sách hãng sản xuất</b></h4>
                <div class="table-responsive">
                  <table class="table">
                    <thead class="text-success">
                    <th><b><a href="#addBrand" class="btn btn-success" data-toggle="modal"><i class="fa fa-plus-circle fa-lg" aria-hidden="true"></i> <span>Tạo hãng sản xuất mới</span></a></b></th>
                      <th></th>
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
                    <thead class="text-success">
                      <th><b>STT</b></th>
                      <th class="col-md-4"><b>Mã</b></th>
                      <th><b>Tên hãng</b></th>
					            <th class="text-right"><b>Thao tác</b></th>
                    </thead>
                    <tbody>
                      <tr>
                        <td>
                          1
                        </td>
                        <td>
                          AS
                        </td>
                        <td>
                          ASUS
                        </td>
						            <td class="text-right ">
                          <a href="#editBrand" data-toggle="modal" style="margin-right:2vw"><i class="fa fa-pencil fa-2x text-warning" ></i></a>
						              <a href="#deleteBrand" data-toggle="modal"><i class="fa fa-trash fa-2x text-danger" ></i></a>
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
		<!-- Add Modal -->
		<div id="addBrand" class="modal fade">
			<div class="modal-dialog">
				<div class="modal-content">
					<form>
						<div class="modal-header text-justify">
							<h4 class="modal-title text-success"><b>THÊM HÃNG SẢN XUẤT</b></h4>
							<button type="button" class="close align-middle" data-dismiss="modal" aria-hidden="true">&times;</button>
						</div>
						<div class="modal-body">
							<div class="form-group">
								<label>Mã hãng</label>
								<input type="text" class="form-control" required>
							</div>
							<div class="form-group">
								<label>Tên hãng</label>
								<input type="email" class="form-control" required>
							</div>
							<!-- <div class="form-group">
								<label>Thông tin</label>
								<textarea class="form-control"></textarea>
							</div>					 -->
						</div>
						<div class="modal-footer">
							<input type="button" class="btn btn-default" data-dismiss="modal" value="Hủy">
							<input type="submit" class="btn btn-success" value="Thêm">
						</div>
					</form>
				</div>
			</div>
		</div>
		<!-- Edit Modal -->
    <div id="editBrand" class="modal fade">
			<div class="modal-dialog">
				<div class="modal-content">
					<form>
						<div class="modal-header text-justify">
							<h4 class="modal-title text-warning"><b>CẬP NHẬT HÃNG SẢN XUẤT</b></h4>
							<button type="button" class="close align-middle" data-dismiss="modal" aria-hidden="true">&times;</button>
						</div>
						<div class="modal-body">
							<div class="form-group">
								<label>Mã hãng</label>
								<input type="text" class="form-control" required>
							</div>
							<div class="form-group">
								<label>Tên hãng</label>
								<input type="email" class="form-control" required>
							</div>
							<!-- <div class="form-group">
								<label>Thông tin</label>
								<textarea class="form-control"></textarea>
							</div>					 -->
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
		<div id="deleteBrand" class="modal fade">
			<div class="modal-dialog">
				<div class="modal-content">
					<form>
						<div class="modal-header">
							<h4 class="modal-title text-danger">XÓA HÃNG SẢN XUẤT</h4>
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
						</div>
						<div class="modal-body">
							<p>Bạn có chắc muốn xóa hãng ... hem?</p>
							<p class="text-danger"><small>Xóa rồi thì không thể phục hồi nữa</small></p>
						</div>
						<div class="modal-footer">
							<input type="button" class="btn btn-default" data-dismiss="modal" value="Hủy">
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
  </div>
@endsection
