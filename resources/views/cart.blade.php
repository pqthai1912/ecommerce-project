@extends('layouts.app')

@section('content')

    <div id="breadcrumb" class="section">
        <!-- container -->
        <div class="container">
            <ul class="nav nav-tabs">
                <li class="active"><a class="cart-menu" data-toggle="tab" href="#cart">Giỏ hàng <span>(4)</span></a></li>
                <li class="pending"><a data-toggle="tab" href="#pending">Chờ xác nhận <span>(1)</span></a></li>
                <li><a data-toggle="tab" href="#approved">Đã xác nhận <span>(9)</span></a></li>
                <li><a data-toggle="tab" href="#history">Lịch sử mua hàng <span>(99)</span></a></li>
            </ul>

            <div class="tab-content">
                <div id="cart" class="tab-pane fade in active">
                    <main class="main-content">
                        <section class="summary-cart">
                            <div class="container">
                                <div class="row">
                                    <aside class="col-lg-9 col-sm-8 no-padding">
                                        <div class="card">
                                            <div class="table-responsive">
                                                <table class="table table-borderless table-shopping-cart cart-title">
                                                    <thead class="text-muted">
                                                    <tr class="text-uppercase cart-title-product">
                                                        <th scope="col">Sản phẩm</th>
                                                        <th scope="col" width="100">Số lượng</th>
                                                        <th scope="col" width="120">Giá</th>
                                                        <th scope="col" class="text-right d-none d-md-block" width="200">Thao tác</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>
                                                            <figure class="itemside align-items-center">
                                                                <div class="aside">
                                                                    <input type="checkbox" value="">
                                                                    <img src="./img/product01.png" class="img-sm">
                                                                </div>
                                                                <figcaption class="info">
                                                                    <a href="#" class="title text-dark">Camera Canon EOS M50 Kit</a>
                                                                    <p class="text-muted small">Matrix: 25 Mpx <br> Brand: Canon</p>
                                                                </figcaption>
                                                            </figure>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" value="1">
                                                        </td>
                                                        <td>
                                                            <div class="price-wrap">
                                                                <var class="price cart-price">1156.00</var>
                                                                <del class="text-muted">315.20</del>
                                                            </div> <!-- price-wrap .// -->
                                                        </td>
                                                        <td class="text-right d-none d-md-block">
                                                            <a href="" class="btn btn-light"><i class="fa fa-trash" style="margin-right: 5px;"></i>Xóa</a>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>
                                                            <figure class="itemside align-items-center">
                                                                <div class="aside">
                                                                    <input type="checkbox" value="">
                                                                    <img src="./img/product08.png" class="img-sm">
                                                                </div>
                                                                <figcaption class="info">
                                                                    <a href="#" class="title text-dark">Gamepad Sony DualShock 4</a>
                                                                    <p class="small text-muted">Version: CUH-ZCT2E <br> Brand: Sony</p>
                                                                </figcaption>
                                                            </figure>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" value="1">
                                                        </td>
                                                        <td>
                                                            <div class="price-wrap">
                                                                <var class="price cart-price">98.0000</var>
                                                                <del class="text-muted"> 578.00</del>
                                                            </div> <!-- price-wrap .// -->
                                                        </td>
                                                        <td class="text-right d-none d-md-block">
                                                            <a href="" class="btn btn-light"><i class="fa fa-trash" style="margin-right: 5px;"></i>Xóa</a>
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div> <!-- table-responsive.// -->

                                            <div class="shop-cart">
                                                <a href="#" class="text-success"><i class="icon text-success fa fa-shopping-basket"></i> Tên Shop</a>
                                                <span class="mess-shop-cart"><i class="icon fa fa-commenting" style="margin-right: 3px"></i>Chat</span>
                                            </div> <!-- card-body.// -->
                                        </div> <!-- card.// -->
                                        <div class="card">
                                            <div class="table-responsive">
                                                <table class="table table-borderless">
                                                    <thead class="text-muted">
                                                    <tr class="small text-uppercase">
                                                        <th scope="col"></th>
                                                        <th scope="col" width="100"></th>
                                                        <th scope="col" width="120"></th>
                                                        <th scope="col" class="text-right d-none d-md-block" width="200"> </th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>
                                                            <figure class="itemside align-items-center">
                                                                <div class="aside">
                                                                    <input type="checkbox" value="">
                                                                    <img src="./img/product01.png" class="img-sm">
                                                                </div>
                                                                <figcaption class="info">
                                                                    <a href="#" class="title text-dark">Camera Canon EOS M50 Kit</a>
                                                                    <p class="text-muted small">Matrix: 25 Mpx <br> Brand: Canon</p>
                                                                </figcaption>
                                                            </figure>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" value="1">
                                                        </td>
                                                        <td>
                                                            <div class="price-wrap">
                                                                <var class="price cart-price">1156.00</var>
                                                                <del class="text-muted"> 315.20 each </del>
                                                            </div> <!-- price-wrap .// -->
                                                        </td>
                                                        <td class="text-right d-none d-md-block">
                                                            <a href="" class="btn btn-light"><i class="fa fa-trash" style="margin-right: 5px;"></i>Xóa</a>
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>
                                                            <figure class="itemside align-items-center">
                                                                <div class="aside">
                                                                    <input type="checkbox" value="">
                                                                    <img src="./img/product08.png" class="img-sm">
                                                                </div>
                                                                <figcaption class="info">
                                                                    <a href="#" class="title text-dark">Gamepad Sony DualShock 4</a>
                                                                    <p class="small text-muted">Version: CUH-ZCT2E <br> Brand: Sony</p>
                                                                </figcaption>
                                                            </figure>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" value="1">
                                                        </td>
                                                        <td>
                                                            <div class="price-wrap">
                                                                <var class="price cart-price">98.00</var>
                                                                <del class="text-muted"> 578.00 each</del>
                                                            </div> <!-- price-wrap .// -->
                                                        </td>
                                                        <td class="text-right d-none d-md-block">
                                                            <a href="" class="btn btn-light"><i class="fa fa-trash" style="margin-right: 5px;"></i>Xóa</a>
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div> <!-- table-responsive.// -->

                                            <div class="shop-cart">
                                                <a href="#" class="text-success"><i class="icon text-success fa fa-shopping-basket"></i> Tên Shop</a>
                                                <span class="mess-shop-cart"><i class="icon fa fa-commenting" style="margin-right: 3px"></i>Chat</span>
                                            </div> <!-- card-body.// -->
                                        </div> <!-- card.// -->



                                    </aside> <!-- col.// -->
                                    <aside class="col-lg-3 col-sm-4 bill-cart">
                                        <div class="card mb-3">
                                            <div class="card-body">
                                                <h3>Bill</h3>
                                            </div> <!-- card-body.// -->
                                        </div> <!-- card.// -->
                                        <div class="card">
                                            <div class="card-body">
                                                <dl class="dlist-align">
                                                    <dt>Tổng cộng:</dt>
                                                    <dd class="text-right">$69.97</dd>
                                                </dl>
                                                <dl class="dlist-align">
                                                    <dt>Giảm giá:</dt>
                                                    <dd class="text-right text-sale">- 10.00</dd>
                                                </dl>
                                                <hr style="background-color: rgb(196, 195, 195); height: 1px; border: none;">
                                                <dl class="dlist-align">
                                                    <dt>Tổng tiền:</dt>
                                                    <dd class="text-right text-dark b"><strong>$59.97</strong></dd>
                                                </dl>
                                                <p class="text-center mb-3">
                                                    <img src="./img/payments.png" height="26">
                                                </p>
                                                <a href="#" class="btn btn-success btn-block">Xác nhận</a>
                                            </div> <!-- card-body.// -->
                                        </div> <!-- card.// -->
                                    </aside> <!-- col.// -->
                                </div> <!-- row.// -->
                            </div>
                        </section>
                    </main>

                </div>

                <div id="pending" class="tab-pane fade">
                    <main class="main-content">
                        <section class="summary-cart">
                            <div class="container">
                                <div class="row">
                                    <aside class="col-lg-9 col-sm-12 no-padding">
                                        <div class="card">
                                            <div class="table-responsive">
                                                <table class="table table-borderless table-shopping-cart cart-title">
                                                    <thead class="text-muted">
                                                    <tr class="small text-uppercase">
                                                        <th scope="col">Product</th>
                                                        <th scope="col" width="100">Quantity</th>
                                                        <th scope="col" width="120" class="text-right d-none d-md-block">Price</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>
                                                            <figure class="itemside align-items-center">
                                                                <div class="aside">
                                                                    <img src="./img/product01.png" class="img-sm">
                                                                </div>
                                                                <figcaption class="info">
                                                                    <a href="#" class="title text-dark">Camera Canon EOS M50 Kit</a>
                                                                    <p class="text-muted small">Matrix: 25 Mpx <br> Brand: Canon</p>
                                                                </figcaption>
                                                            </figure>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" value="1" disabled>
                                                        </td>
                                                        <td>
                                                            <div class="price-wrap text-right">
                                                                <var class="price cart-price">$1156.00</var>
                                                                <small class="text-muted"> $315.20 each</small>
                                                            </div> <!-- price-wrap .// -->
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>
                                                            <figure class="itemside align-items-center">
                                                                <div class="aside">
                                                                    <img src="./img/product08.png" class="img-sm">
                                                                </div>
                                                                <figcaption class="info">
                                                                    <a href="#" class="title text-dark">Gamepad Sony DualShock 4</a>
                                                                    <p class="small text-muted">Version: CUH-ZCT2E <br> Brand: Sony</p>
                                                                </figcaption>
                                                            </figure>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" value="1" disabled>
                                                        </td>
                                                        <td>
                                                            <div class="price-wrap text-right">
                                                                <var class="price">$98.0000</var>
                                                                <small class="text-muted"> $578.00 each</small>
                                                            </div> <!-- price-wrap .// -->
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div> <!-- table-responsive.// -->
                                            <div class="shop-cart">
                                                <div class="row">
                                                    <div class="col-lg-6 col-xs-6" style="margin-top: 12px;">
                                                        <a href="#" class="text-success"><i class="icon text-success fa fa-shopping-basket"></i> Tên Shop</a>
                                                        <span class="mess-shop-cart"><i class="icon fa fa-commenting" style="margin-right: 3px"></i>Chat</span>
                                                        <span style="font-size: 12px;">Ngày đặt: 02/12/2022</span>
                                                    </div>
                                                    <div class="col-lg-6 col-xs-6 text-right">
                                                        <a href="" class="cancel-shop-cart">Hủy đơn hàng</a>
                                                        <span class="total-cart">Tổng tiền: 1950165</span>
                                                    </div>
                                                </div>
                                            </div> <!-- card-body.// -->
                                        </div> <!-- card.// -->

                                        <div class="card">
                                            <div class="table-responsive">
                                                <table class="table table-borderless">
                                                    <thead class="text-muted">
                                                    <tr class="small text-uppercase">
                                                        <th scope="col"></th>
                                                        <th scope="col" width="100"></th>
                                                        <th scope="col" width="120" class="text-right d-none d-md-block"></th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>
                                                            <figure class="itemside align-items-center">
                                                                <div class="aside">
                                                                    <img src="./img/product01.png" class="img-sm">
                                                                </div>
                                                                <figcaption class="info">
                                                                    <a href="#" class="title text-dark">Camera Canon EOS M50 Kit</a>
                                                                    <p class="text-muted small">Matrix: 25 Mpx <br> Brand: Canon</p>
                                                                </figcaption>
                                                            </figure>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" value="1" disabled>
                                                        </td>
                                                        <td>
                                                            <div class="price-wrap text-right">
                                                                <var class="price">$1156.00</var>
                                                                <small class="text-muted"> $315.20 each</small>
                                                            </div> <!-- price-wrap .// -->
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>
                                                            <figure class="itemside align-items-center">
                                                                <div class="aside">
                                                                    <img src="./img/product08.png" class="img-sm">
                                                                </div>
                                                                <figcaption class="info">
                                                                    <a href="#" class="title text-dark">Gamepad Sony DualShock 4</a>
                                                                    <p class="small text-muted">Version: CUH-ZCT2E <br> Brand: Sony</p>
                                                                </figcaption>
                                                            </figure>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" value="1" disabled>
                                                        </td>
                                                        <td>
                                                            <div class="price-wrap text-right">
                                                                <var class="price">$98.0000</var>
                                                                <small class="text-muted"> $578.00 each</small>
                                                            </div> <!-- price-wrap .// -->
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div> <!-- table-responsive.// -->
                                            <div class="shop-cart">
                                                <div class="row">
                                                    <div class="col-lg-6 col-xs-6" style="margin-top: 12px;">
                                                        <a href="#" class="text-success"><i class="icon text-success fa fa-shopping-basket"></i> Tên Shop</a>
                                                        <span class="mess-shop-cart"><i class="icon fa fa-commenting" style="margin-right: 3px"></i>Chat</span>
                                                        <span style="font-size: 12px;">Ngày đặt: 02/12/2022</span>
                                                    </div>
                                                    <div class="col-lg-6 col-xs-6 text-right">
                                                        <a href="" class="cancel-shop-cart">Hủy đơn hàng</a>
                                                        <span class="total-cart">Tổng tiền: 1950165</span>
                                                    </div>
                                                </div>
                                            </div> <!-- card-body.// -->
                                        </div> <!-- card.// -->
                                    </aside> <!-- col.// -->
                                </div> <!-- row.// -->
                            </div>
                        </section>
                    </main>
                </div>


                <div id="approved" class="tab-pane fade">
                    <main class="main-content">
                        <section class="summary-cart">
                            <div class="container">
                                <div class="row">
                                    <aside class="col-lg-9 col-sm-12 no-padding">
                                        <div class="card">
                                            <div class="table-responsive">
                                                <table class="table table-borderless table-shopping-cart cart-title">
                                                    <thead class="text-muted">
                                                    <tr class="small text-uppercase">
                                                        <th scope="col">Product</th>
                                                        <th scope="col" width="100">Quantity</th>
                                                        <th scope="col" width="120" class="text-right d-none d-md-block">Price</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>
                                                            <figure class="itemside align-items-center">
                                                                <div class="aside">
                                                                    <img src="./img/product01.png" class="img-sm">
                                                                </div>
                                                                <figcaption class="info">
                                                                    <a href="#" class="title text-dark">Camera Canon EOS M50 Kit</a>
                                                                    <p class="text-muted small">Matrix: 25 Mpx <br> Brand: Canon</p>
                                                                </figcaption>
                                                            </figure>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" value="1" disabled>
                                                        </td>
                                                        <td>
                                                            <div class="price-wrap text-right">
                                                                <var class="price">$1156.00</var>
                                                                <small class="text-muted"> $315.20 each</small>
                                                            </div> <!-- price-wrap .// -->
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>
                                                            <figure class="itemside align-items-center">
                                                                <div class="aside">
                                                                    <img src="./img/product08.png" class="img-sm">
                                                                </div>
                                                                <figcaption class="info">
                                                                    <a href="#" class="title text-dark">Gamepad Sony DualShock 4</a>
                                                                    <p class="small text-muted">Version: CUH-ZCT2E <br> Brand: Sony</p>
                                                                </figcaption>
                                                            </figure>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" value="1" disabled>
                                                        </td>
                                                        <td>
                                                            <div class="price-wrap text-right">
                                                                <var class="price">$98.0000</var>
                                                                <small class="text-muted"> $578.00 each</small>
                                                            </div> <!-- price-wrap .// -->
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div> <!-- table-responsive.// -->
                                            <div class="shop-cart">
                                                <div class="row">
                                                    <div class="col-lg-8 col-xs-8">
                                                        <a href="#" class="text-success"><i class="icon text-success fa fa-shopping-basket"></i> Tên Shop</a>
                                                        <span class="mess-shop-cart"><i class="icon fa fa-commenting" style="margin-right: 3px"></i>Chat</span>
                                                        <span style="font-size: 12px;">Ngày đặt: 02/12/2022</span>
                                                    </div>
                                                    <div class="col-lg-4 ol-xs-4 text-right">
                                                        <p class="total-cart">Tổng tiền: 1950165</p>
                                                    </div>
                                                </div>



                                            </div> <!-- card-body.// -->
                                        </div> <!-- card.// -->

                                        <div class="card">
                                            <div class="table-responsive">
                                                <table class="table table-borderless">
                                                    <thead class="text-muted">
                                                    <tr class="small text-uppercase">
                                                        <th scope="col"></th>
                                                        <th scope="col" width="100"></th>
                                                        <th scope="col" width="120" class="text-right d-none d-md-block"></th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>
                                                            <figure class="itemside align-items-center">
                                                                <div class="aside">
                                                                    <img src="./img/product01.png" class="img-sm">
                                                                </div>
                                                                <figcaption class="info">
                                                                    <a href="#" class="title text-dark">Camera Canon EOS M50 Kit</a>
                                                                    <p class="text-muted small">Matrix: 25 Mpx <br> Brand: Canon</p>
                                                                </figcaption>
                                                            </figure>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" value="1" disabled>
                                                        </td>
                                                        <td>
                                                            <div class="price-wrap text-right">
                                                                <var class="price">$1156.00</var>
                                                                <small class="text-muted"> $315.20 each</small>
                                                            </div> <!-- price-wrap .// -->
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>
                                                            <figure class="itemside align-items-center">
                                                                <div class="aside">
                                                                    <img src="./img/product08.png" class="img-sm">
                                                                </div>
                                                                <figcaption class="info">
                                                                    <a href="#" class="title text-dark">Gamepad Sony DualShock 4</a>
                                                                    <p class="small text-muted">Version: CUH-ZCT2E <br> Brand: Sony</p>
                                                                </figcaption>
                                                            </figure>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" value="1" disabled>
                                                        </td>
                                                        <td>
                                                            <div class="price-wrap text-right">
                                                                <var class="price">$98.0000</var>
                                                                <small class="text-muted"> $578.00 each</small>
                                                            </div> <!-- price-wrap .// -->
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div> <!-- table-responsive.// -->
                                            <div class="shop-cart">
                                                <div class="row">
                                                    <div class="col-lg-8 col-xs-8">
                                                        <a href="#" class="text-success"><i class="icon text-success fa fa-shopping-basket"></i> Tên Shop</a>
                                                        <span class="mess-shop-cart"><i class="icon fa fa-commenting" style="margin-right: 3px"></i>Chat</span>
                                                        <span style="font-size: 12px;">Ngày đặt: 02/12/2022</span>
                                                    </div>
                                                    <div class="col-lg-4 ol-xs-4 text-right">
                                                        <p class="total-cart">Tổng tiền: 1950165</p>
                                                    </div>
                                                </div>



                                            </div> <!-- card-body.// -->
                                        </div> <!-- card.// -->
                                    </aside> <!-- col.// -->
                                </div> <!-- row.// -->
                            </div>
                        </section>
                    </main>


                </div>
                <div id="history" class="tab-pane fade">
                    <main class="main-content">
                        <section class="summary-cart">
                            <div class="container">
                                <div class="row">
                                    <aside class="col-lg-9 col-sm-12 no-padding">
                                        <div class="card">
                                            <div class="table-responsive">
                                                <table class="table table-borderless table-shopping-cart cart-title">
                                                    <thead class="text-muted">
                                                    <tr class="small text-uppercase">
                                                        <th scope="col">Product</th>
                                                        <th scope="col" width="100">Quantity</th>
                                                        <th scope="col" width="120" class="text-right d-none d-md-block">Price</th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>
                                                            <figure class="itemside align-items-center">
                                                                <div class="aside">
                                                                    <img src="./img/product01.png" class="img-sm">
                                                                </div>
                                                                <figcaption class="info">
                                                                    <a href="#" class="title text-dark">Camera Canon EOS M50 Kit</a>
                                                                    <p class="text-muted small">Matrix: 25 Mpx <br> Brand: Canon</p>
                                                                </figcaption>
                                                            </figure>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" value="1" disabled>
                                                        </td>
                                                        <td>
                                                            <div class="price-wrap text-right">
                                                                <var class="price">$1156.00</var>
                                                                <small class="text-muted"> $315.20 each</small>
                                                            </div> <!-- price-wrap .// -->
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>
                                                            <figure class="itemside align-items-center">
                                                                <div class="aside">
                                                                    <img src="./img/product08.png" class="img-sm">
                                                                </div>
                                                                <figcaption class="info">
                                                                    <a href="#" class="title text-dark">Gamepad Sony DualShock 4</a>
                                                                    <p class="small text-muted">Version: CUH-ZCT2E <br> Brand: Sony</p>
                                                                </figcaption>
                                                            </figure>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" value="1" disabled>
                                                        </td>
                                                        <td>
                                                            <div class="price-wrap text-right">
                                                                <var class="price">$98.0000</var>
                                                                <small class="text-muted"> $578.00 each</small>
                                                            </div> <!-- price-wrap .// -->
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div> <!-- table-responsive.// -->
                                            <div class="shop-cart">
                                                <div class="row">
                                                    <div class="col-lg-8 col-xs-8">
                                                        <a href="#" class="text-success"><i class="icon text-success fa fa-shopping-basket"></i> Tên Shop</a>
                                                        <span class="mess-shop-cart"><i class="icon fa fa-commenting" style="margin-right: 3px"></i>Chat</span>
                                                        <span style="font-size: 12px;">Ngày đặt: 02/12/2022</span>
                                                    </div>
                                                    <div class="col-lg-4 ol-xs-4 text-right">
                                                        <p class="total-cart">Tổng tiền: 1950165</p>
                                                    </div>
                                                </div>



                                            </div> <!-- card-body.// -->
                                        </div> <!-- card.// -->

                                        <div class="card">
                                            <div class="table-responsive">
                                                <table class="table table-borderless">
                                                    <thead class="text-muted">
                                                    <tr class="small text-uppercase">
                                                        <th scope="col"></th>
                                                        <th scope="col" width="100"></th>
                                                        <th scope="col" width="120" class="text-right d-none d-md-block"></th>
                                                    </tr>
                                                    </thead>
                                                    <tbody>
                                                    <tr>
                                                        <td>
                                                            <figure class="itemside align-items-center">
                                                                <div class="aside">
                                                                    <img src="./img/product01.png" class="img-sm">
                                                                </div>
                                                                <figcaption class="info">
                                                                    <a href="#" class="title text-dark">Camera Canon EOS M50 Kit</a>
                                                                    <p class="text-muted small">Matrix: 25 Mpx <br> Brand: Canon</p>
                                                                </figcaption>
                                                            </figure>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" value="1" disabled>
                                                        </td>
                                                        <td>
                                                            <div class="price-wrap text-right">
                                                                <var class="price">$1156.00</var>
                                                                <small class="text-muted"> $315.20 each</small>
                                                            </div> <!-- price-wrap .// -->
                                                        </td>
                                                    </tr>

                                                    <tr>
                                                        <td>
                                                            <figure class="itemside align-items-center">
                                                                <div class="aside">
                                                                    <img src="./img/product08.png" class="img-sm">
                                                                </div>
                                                                <figcaption class="info">
                                                                    <a href="#" class="title text-dark">Gamepad Sony DualShock 4</a>
                                                                    <p class="small text-muted">Version: CUH-ZCT2E <br> Brand: Sony</p>
                                                                </figcaption>
                                                            </figure>
                                                        </td>
                                                        <td>
                                                            <input type="number" class="form-control" value="1" disabled>
                                                        </td>
                                                        <td>
                                                            <div class="price-wrap text-right">
                                                                <var class="price">$98.0000</var>
                                                                <small class="text-muted"> $578.00 each</small>
                                                            </div> <!-- price-wrap .// -->
                                                        </td>
                                                    </tr>
                                                    </tbody>
                                                </table>
                                            </div> <!-- table-responsive.// -->
                                            <div class="shop-cart">
                                                <div class="row">
                                                    <div class="col-lg-8 col-xs-8">
                                                        <a href="#" class="text-success"><i class="icon text-success fa fa-shopping-basket"></i> Tên Shop</a>
                                                        <span class="mess-shop-cart"><i class="icon fa fa-commenting" style="margin-right: 3px"></i>Chat</span>
                                                        <span style="font-size: 12px;">Ngày đặt: 02/12/2022</span>
                                                    </div>
                                                    <div class="col-lg-4 ol-xs-4 text-right">
                                                        <p class="total-cart">Tổng tiền: 1950165</p>
                                                    </div>
                                                </div>
                                            </div> <!-- card-body.// -->
                                        </div> <!-- card.// -->
                                    </aside> <!-- col.// -->
                                </div> <!-- row.// -->
                            </div>
                        </section>
                    </main>
                </div>
            </div>
        </div>
        <!-- /container -->
    </div>

@endsection
