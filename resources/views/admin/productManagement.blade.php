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
            <a class="navbar-brand" href="#">Quản trị sản phẩm</a>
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
                <h4 class="card-title text-success text-uppercase"> <b>Danh sách các loại sản phẩm</b></h4>
                <div class="row">
                  <div class="col-md-4">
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
                      <th><b>Hình ảnh</b></th>
                      <th><b>Tên sản phẩm</b></th>
                      <th><b>Nhà bán hàng</b></th>
                      <th><b>Thông tin</b></th>
					            <th class="text-right"><b>Thao tác</b></th>
                    </thead>
{{--                      CHỈNH CODE GIAO DIỆN SAO CHO CHẠY LÀ ĐƯỢC--}}
                    <tbody>
                      <tr>
                        <td>
                          Số thứ tự hoặc mã
                        </td>
                        <td>
                          <img src="./img/avatar.jpg" class="img-type-product">
                        </td>
                        <td>
                          components
                        <td>
                          Nhà bán hàng Di
                        </td>
						            <td class="text-right ">
                          <a href="#editTypeProduct" data-toggle="modal" style="margin-right:2vw"><i class="fa fa-pencil fa-2x text-warning" ></i></a>
						              <a href="#deleteTypeProduct" data-toggle="modal"><i class="fa fa-trash fa-2x text-danger" ></i></a>
                        </td>
                      </tr>

                    </tbody>
                  </table>
{{--                  <div class="clearfix">--}}
{{--                    <ul class="pagination" style="float:right">--}}
{{--                      <li class="page-item"><a href="#" class="page-link">Previous</a></li>--}}
{{--                      <li class="page-item active"><a href="#" class="page-link">1</a></li>--}}
{{--                      <li class="page-item"><a href="#" class="page-link">2</a></li>--}}
{{--                      <li class="page-item"><a href="#" class="page-link">3</a></li>--}}
{{--                      <li class="page-item"><a href="#" class="page-link">4</a></li>--}}
{{--                      <li class="page-item"><a href="#" class="page-link">5</a></li>--}}
{{--                      <li class="page-item"><a href="#" class="page-link">Next</a></li>--}}
{{--                    </ul>--}}
{{--                  </div>--}}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
        {{--Modal box CRD--}}
        <div class="modal fade" id="ajaxModel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title" id="modelHeading"></h4>
                    </div>
                    <div class="modal-body">
                        <form id="productForm" name="productForm" class="form-horizontal">
                            <input type="hidden" name="product_id" id="product_id">
                            <div class="form-group">
                                <label for="name" class="col-sm-2 control-label">Name</label>
                                <div class="col-sm-12">
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name" value="" maxlength="50" required="">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label">Details</label>
                                <div class="col-sm-12">
                                    <textarea id="detail" name="detail" required="" placeholder="Enter Details" class="form-control"></textarea>
                                </div>
                            </div>

                            <div class="col-sm-offset-2 col-sm-10">
                                <button type="submit" class="btn btn-primary" id="saveBtn" value="create">Save changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
		<!-- Add Modal -->
{{--		<div id="addTypeProduct" class="modal fade">--}}
{{--			<div class="modal-dialog">--}}
{{--				<div class="modal-content">--}}
{{--					<form>--}}
{{--						<div class="modal-header text-justify">--}}
{{--							<h4 class="modal-title text-success"><b>TẠO LOẠI SẢN PHẨM</b></h4>--}}
{{--							<button type="button" class="close align-middle" data-dismiss="modal" aria-hidden="true">&times;</button>--}}
{{--						</div>--}}
{{--						<div class="modal-body">--}}
{{--							<div class="form-group">--}}
{{--								<label>Mã sản phẩm</label>--}}
{{--								<input type="email" class="form-control" required>--}}
{{--							</div>--}}
{{--              <div class="mb-3">--}}
{{--								<label class="form-label">Hình ảnh</label>--}}
{{--								<input id="file-upload-button" type="file" accept="image/*"class="form-control" required>--}}
{{--              </div>--}}
{{--              <!-- <div class="form-group">--}}
{{--                <input class="inputImg" type="file" class="custom-file-input" id="customFile" name="filename" accept="image/*">--}}
{{--                <label class="custom-file-label" for="customFile">Choose file</label>--}}
{{--              </div> -->--}}
{{--							<div class="form-group">--}}
{{--								<label>Tên loại sản phẩm</label>--}}
{{--								<input type="email" class="form-control" required>--}}
{{--							</div>--}}
{{--							<div class="form-group">--}}
{{--								<label>Thông tin</label>--}}
{{--								<textarea class="form-control" required></textarea>--}}
{{--							</div>--}}
{{--						</div>--}}
{{--						<div class="modal-footer">--}}
{{--							<input type="button" class="btn btn-default" data-dismiss="modal" value="Hủy">--}}
{{--							<input type="submit" class="btn btn-success" value="Tạo">--}}
{{--						</div>--}}
{{--					</form>--}}
{{--				</div>--}}
{{--			</div>--}}
{{--		</div>--}}
{{--		<!-- Edit Modal -->--}}
{{--    <div id="editTypeProduct" class="modal fade">--}}
{{--			<div class="modal-dialog">--}}
{{--				<div class="modal-content">--}}
{{--					<form>--}}
{{--						<div class="modal-header text-justify">--}}
{{--							<h4 class="modal-title text-warning"><b>CẬP NHẬT LOẠI SẢN PHẨM</b></h4>--}}
{{--							<button type="button" class="close align-middle" data-dismiss="modal" aria-hidden="true">&times;</button>--}}
{{--						</div>--}}
{{--						<div class="modal-body">--}}
{{--							<div class="form-group">--}}
{{--								<label>Mã loại sản phẩm</label>--}}
{{--								<input type="text" class="form-control" required>--}}
{{--							</div>--}}
{{--              <div class="mb-3">--}}
{{--								<label class="form-label">Hình ảnh</label>--}}
{{--								<input id="file-upload-button" type="file" accept="image/*"class="form-control" required>--}}
{{--              </div>--}}
{{--							<div class="form-group">--}}
{{--								<label>Tên loại sản phẩm</label>--}}
{{--								<input type="email" class="form-control" required>--}}
{{--							</div>--}}
{{--							<div class="form-group">--}}
{{--								<label>Thông tin</label>--}}
{{--								<textarea class="form-control" required></textarea>--}}
{{--							</div>--}}
{{--						</div>--}}
{{--						<div class="modal-footer">--}}
{{--							<input type="button" class="btn btn-default" data-dismiss="modal" value="Hủy">--}}
{{--							<input type="submit" class="btn btn-warning" value="Cập nhật">--}}
{{--						</div>--}}
{{--					</form>--}}
{{--				</div>--}}
{{--			</div>--}}
{{--		</div>--}}
{{--		<!-- Delete Modal HTML -->--}}
{{--		<div id="deleteTypeProduct" class="modal fade">--}}
{{--			<div class="modal-dialog">--}}
{{--				<div class="modal-content">--}}
{{--					<form>--}}
{{--						<div class="modal-header">--}}
{{--							<h4 class="modal-title text-danger">XÓA LOẠI SẢN PHẨM</h4>--}}
{{--							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>--}}
{{--						</div>--}}
{{--						<div class="modal-body">--}}
{{--							<p>Bạn có chắc muốn xóa loại sản phẩm ... hem?</p>--}}
{{--							<p class="text-danger"><small>Xóa rồi thì không thể phục hồi nữa</small></p>--}}
{{--						</div>--}}
{{--						<div class="modal-footer">--}}
{{--							<input type="button" class="btn btn-default" data-dismiss="modal" value="Hủy">--}}
{{--							<input type="submit" class="btn btn-danger" value="Xóa">--}}
{{--						</div>--}}
{{--					</form>--}}
{{--				</div>--}}
{{--			</div>--}}
{{--		</div>--}}

      <footer class="footer">
        <div class=" container-fluid ">
          <div class="copyright" id="copyright">
            &copy; 2022, Designed by DT Coded by Di
          </div>
        </div>
      </footer>
    </div>

    <script type="text/javascript">
        $(function () {

            /*------------------------------------------
             --------------------------------------------
             Pass Header Token
             --------------------------------------------
             --------------------------------------------*/
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            /*------------------------------------------
            --------------------------------------------
            Render DataTable
            --------------------------------------------
            --------------------------------------------*/
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('category.index') }}",
                columns: [
                    {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                    {data: 'name', name: 'name'},
                    {data: 'detail', name: 'detail'},
                    {data: 'action', name: 'action', orderable: false, searchable: false},
                ]
            });

            /*------------------------------------------
            --------------------------------------------
            Click to Button
            --------------------------------------------
            --------------------------------------------*/
            $('#createNewProduct').click(function () {
                $('#saveBtn').val("create-product");
                $('#product_id').val('');
                $('#productForm').trigger("reset");
                $('#modelHeading').html("Create New Product");
                $('#ajaxModel').modal('show');
            });

            /*------------------------------------------
            --------------------------------------------
            Click to Edit Button
            --------------------------------------------
            --------------------------------------------*/
            $('body').on('click', '.editProduct', function () {
                var product_id = $(this).data('id');
                $.get("{{ route('category.index') }}" +'/' + product_id +'/edit', function (data) {
                    $('#modelHeading').html("Edit Product");
                    $('#saveBtn').val("edit-user");
                    $('#ajaxModel').modal('show');
                    $('#product_id').val(data.id);
                    $('#name').val(data.name);
                    $('#detail').val(data.detail);
                })
            });

            /*------------------------------------------
            --------------------------------------------
            Create Product Code
            --------------------------------------------
            --------------------------------------------*/
            $('#saveBtn').click(function (e) {
                e.preventDefault();
                $(this).html('Sending..');

                $.ajax({
                    data: $('#productForm').serialize(),
                    url: "{{ route('category.store') }}",
                    type: "POST",
                    dataType: 'json',
                    success: function (data) {

                        $('#productForm').trigger("reset");
                        $('#ajaxModel').modal('hide');
                        table.draw();

                    },
                    error: function (data) {
                        console.log('Error:', data);
                        $('#saveBtn').html('Save Changes');
                    }
                });
            });

            /*------------------------------------------
            --------------------------------------------
            Delete Product Code
            --------------------------------------------
            --------------------------------------------*/
            $('body').on('click', '.deleteProduct', function () {

                var product_id = $(this).data("id");
                confirm("Are You sure want to delete !");

                $.ajax({
                    type: "DELETE",
                    url: "{{ route('category.store') }}"+'/'+product_id,
                    success: function (data) {
                        table.draw();
                    },
                    error: function (data) {
                        console.log('Error:', data);
                    }
                });
            });

        });
    </script>
@endsection
