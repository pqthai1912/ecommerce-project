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
                    <li class="active">
                        <a href="./type_product.html">
                            <i class="fa fa-shopping-bag"></i>
                            <p><b>Quản lý loại sản phẩm</b></p>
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
                        <a class="navbar-brand" href="#pablo">Loại sản phẩm</a>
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
                                <h4 class="card-title text-success text-uppercase"> <b>Danh sách loại sản phẩm</b></h4>
                                <div class="row">
                                    <div class="col-md-4">
                                        <a href="#addTypeProduct" class="btn btn-success" data-toggle="modal"><i class="fa fa-plus-circle fa-lg" aria-hidden="true"></i> <span style="font-size: 1.2rem;">&nbsp;Tạo loại sản phẩm mới</span></a>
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
                                        <th><b>Loại sản phẩm</b></th>
                                        <th><b>Thông tin</b></th>
                                        <th class="text-right"><b>Thao tác</b></th>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td>
                                                Số thứ tự hoặc mã
                                            </td>
                                            <td>
                                                components
                                            <td>
                                                Bao gồm: vga, cpu, mainboard, ...
                                            </td>
                                            <td class="text-right ">
                                                <a href="#editTypeProduct" data-toggle="modal" style="margin-right:2vw"><i class="fa fa-pencil fa-2x text-warning" ></i></a>
                                                <a href="#deleteTypeProduct" data-toggle="modal"><i class="fa fa-trash fa-2x text-danger" ></i></a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Số thứ tự hoặc mã
                                            </td>
                                            <td>
                                                gears
                                            <td>
                                                $36,738
                                            </td>
                                            <td class="text-right ">
                                                <a href="#editTypeProduct" data-toggle="modal" style="margin-right:2vw"><i class="fa fa-pencil fa-2x text-warning" ></i></a>
                                                <a href="#deleteTypeProduct" data-toggle="modal"><i class="fa fa-trash fa-2x text-danger" ></i></a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Số thứ tự hoặc mã
                                            </td>
                                            <td>
                                                PC
                                            <td>
                                                $36,738
                                            </td>
                                            <td class="text-right ">
                                                <a href="#editTypeProduct" data-toggle="modal" style="margin-right:2vw"><i class="fa fa-pencil fa-2x text-warning" ></i></a>
                                                <a href="#deleteTypeProduct" data-toggle="modal"><i class="fa fa-trash fa-2x text-danger" ></i></a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                Số thứ tự hoặc mã
                                            </td>
                                            <td>
                                                screens
                                            <td>
                                                $36,738
                                            </td>
                                            <td class="text-right ">
                                                <a href="#editTypeProduct" data-toggle="modal" style="margin-right:2vw"><i class="fa fa-pencil fa-2x text-warning" ></i></a>
                                                <a href="#deleteTypeProduct" data-toggle="modal"><i class="fa fa-trash fa-2x text-danger" ></i></a>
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
            <div id="addTypeProduct" class="modal fade">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form>
                            <div class="modal-header text-justify">
                                <h4 class="modal-title text-success"><b>TẠO LOẠI SẢN PHẨM</b></h4>
                                <button type="button" class="close align-middle" data-dismiss="modal" aria-hidden="true">&times;</button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Mã loại sản phẩm</label>
                                    <input type="text" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Tên loại sản phẩm</label>
                                    <input type="email" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Thông tin</label>
                                    <textarea class="form-control" required></textarea>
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
            <div id="editTypeProduct" class="modal fade">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form>
                            <div class="modal-header text-justify">
                                <h4 class="modal-title text-warning"><b>CẬP NHẬT LOẠI SẢN PHẨM</b></h4>
                                <button type="button" class="close align-middle" data-dismiss="modal" aria-hidden="true">&times;</button>
                            </div>
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>Mã loại sản phẩm</label>
                                    <input type="text" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Tên loại sản phẩm</label>
                                    <input type="email" class="form-control" required>
                                </div>
                                <div class="form-group">
                                    <label>Thông tin</label>
                                    <textarea class="form-control" required></textarea>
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
            <div id="deleteTypeProduct" class="modal fade">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form>
                            <div class="modal-header">
                                <h4 class="modal-title text-danger">XÓA LOẠI SẢN PHẨM</h4>
                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                            </div>
                            <div class="modal-body">
                                <p>Bạn có chắc muốn xóa loại sản phẩm ... hem?</p>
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
