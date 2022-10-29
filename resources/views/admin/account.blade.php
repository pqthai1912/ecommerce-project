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
                    <li class="active">
                        <a href="./account.html">
                            <i class="fa fa-group"></i>
                            <p><b>Quản lý tài khoản</b></p>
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
                        <a class="navbar-brand" href="#pablo">Tài khoản</a>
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
                                <h4 class="card-title text-success text-uppercase"> <b>Danh sách tài khoản nhân viên</b></h4>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead class="text-success">
                                        <th><b><a href="#addAccount" class="btn btn-success" data-toggle="modal"><i class="fa fa-plus-circle fa-lg" aria-hidden="true"></i> <span>Tạo tài khoản mới</span></a></b></th>
                                        <th></th>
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
                                        <th><b>Họ và tên</b></th>
                                        <th><b>Tên tài khoản - Email</b></th>
                                        <th><b>Số điện thoại</b></th>
                                        <th class="text-right"><b>Thao tác</b></th>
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
                                                Dakota Rice
                                            </td>
                                            <td>
                                                Niger
                                            </td>
                                            <td>
                                                Oud-Turnhout
                                            </td>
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
                                                Dakota Rice
                                            </td>
                                            <td>
                                                Niger
                                            </td>
                                            <td>
                                                Oud-Turnhout
                                            </td>
                                            <td>
                                                $36,738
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
                                    <label>Họ và tên</label>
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
                                    <label>Số điện thoại</label>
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
                                    <label>Họ và tên</label>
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
                                    <label>Số điện thoại</label>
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
    </div>
@endsection
