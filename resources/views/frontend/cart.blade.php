@extends('layouts.app')

@section('content')

    <div id="breadcrumb" class="section">
        <!-- container -->
        <div class="container">
            <ul class="nav nav-tabs">
                <li class="active"><a class="cart-menu" data-toggle="tab" href="#cart">Giỏ hàng <span>
                            ({{App\Models\Cart::where('user_id', Auth::user()->id)->count()}})
                        </span></a></li>
                <li class="pending"><a data-toggle="tab" href="#pending">Chờ xác nhận <span>(1)</span></a></li>
                <li><a data-toggle="tab" href="#approved">Đã xác nhận <span>(9)</span></a></li>
                <li><a data-toggle="tab" href="#history">Lịch sử mua hàng <span>(99)</span></a></li>
            </ul>

            <div class="tab-content">
                {{--  Giỏ hàng --}}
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
                                                    @foreach($carts as $cart)
                                                        <tbody>
                                                        <tr data-id="{{$cart->id}}">
                                                            <td>
                                                                <figure class="itemside align-items-center">
                                                                    <div class="aside">
                                                                        <input name="is_checked[]" type="checkbox" value="">
                                                                        <input  type="hidden" name="id_cart" value="{{$cart->id}}">
                                                                        @if($cart->products->productImages->count() > 0)
                                                                            <img src="{{url(($cart->products->productImages[0]->image != null) ?
                                                                                    $cart->products->productImages[0]->image : '/img/giftbox.png')}}" class="img-sm">
                                                                        @else
                                                                            <img src="{{url('/img/giftbox.png')}}" class="img-sm">
                                                                        @endif
                                                                    </div>
                                                                    <figcaption class="info">
                                                                        <a href="#" class="title text-dark">
                                                                            @php
                                                                                $hidden_str = strlen(strip_tags($cart->products->name)) > 30 ? '...' : '';
                                                                                print_r(substr(strip_tags($cart->products->name),0, 30) . $hidden_str);
                                                                            @endphp
                                                                        </a>
                                                                        <p class="text-muted small">
                                                                            @if($attributes_all and json_decode($cart->chosen_attribute))
                                                                                @foreach($attributes_all as $attribute)
                                                                                    @php
                                                                                        $chosen_attr = json_decode($cart->chosen_attribute);
                                                                                    @endphp
                                                                                    @if(in_array($attribute->id,$chosen_attr))
                                                                                        @if($attribute->name === 'color')
                                                                                            <i class='fa fa-paint-brush' style='font-size:12px;color:{{$attribute->value}};' aria-hidden='true'></i> /
                                                                                        @else
                                                                                            <span>
                                                                                                {!! $attribute->value !!} /
                                                                                            </span>
                                                                                        @endif
                                                                                    @endif
                                                                                @endforeach
                                                                                <br>
                                                                            @endif
                                                                            Thương hiệu: {{$cart->products->brand}}</p> <br>
                                                                        <a href="#" class="text-success"><i class="icon text-success fa fa-shopping-basket"></i> {{$cart->products->seller->store_name}}</a> <br> <br>
                                                                        <span class="mess-shop-cart"><i class="icon fa fa-commenting" style="margin-right: 3px"></i>Trò chuyện</span>
                                                                    </figcaption>
                                                                </figure>
                                                            </td>
                                                            <td>
                                                                {{--Nho check neu san pham trong kho da het hang--}}
                                                                <input name="qty[]" type="number" class="form-control text-center product_qty" value="{{$cart->qty}}">
                                                            </td>
                                                            <td>
                                                                <div class="price-wrap">
                                                                    <var class="price cart-price">{{number_format($cart->products->selling_price, 0, '', '.')}}VNĐ</var>
                                                                    <del class="text-muted">{{number_format($cart->products->original_price, 0, '', '.')}} VNĐ</del>
                                                                </div> <!-- price-wrap .// -->
                                                            </td>
                                                            <td class="text-right d-none d-md-block">
                                                                <a type="button" href="" class="btn btn-light btn-delete"><i class="fa fa-trash" style="margin-right: 5px;"></i>Xóa</a>
                                                            </td>
                                                        </tr>
                                                        </tbody>
                                                    @endforeach
                                                </table>
                                            </div> <!-- table-responsive.// -->

{{--                                            <div class="shop-cart text-right">--}}
{{--                                                <a href="#" class="text-success"><i class="icon text-success fa fa-shopping-basket"></i> Tên Shop</a>--}}
{{--                                                <span class="mess-shop-cart"><i class="icon fa fa-commenting" style="margin-right: 3px"></i>Chat</span>--}}
{{--                                            </div> <!-- card-body.// -->--}}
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
                                                    <img src="{{url('/img/payments.png')}}" height="26">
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

                {{--  Chờ xác nhận --}}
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

                {{--  Đã xác nhận --}}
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

                {{--  Lịch sử mua hàng --}}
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

    <script>
        // Insert and Update Record with Dependent Dropdown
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
            $('.btn-delete').click((e)=>{
                e.preventDefault();
                let cart_id = $(e.target).closest('tr').attr('data-id'); // phair dung e.target
                // let product_qty = $('.qty-input').val();
                // console.log(cart_id);

                // let data = {
                //     'cart_id': cart_id,
                //     'product_qty': product_qty,
                // }// chua phai json format
                let url = '{{route('cart.destroy', ':id')}}';
                url = url.replace(':id', cart_id);
                console.log(url);
                $.ajax({
                    method: "DELETE",
                    url: url,
                    success: (response)=>{
                        if(response.code === 3){
                            window.location.reload();
                            // Swal.fire(
                            //     '',
                            //     response.status,
                            //     'success'
                            // );

                            // $('#qty-cart').html(response.count);
                            // $(e.target).closest('tr').attr('data-id').remove();
                        }
                        alert(response.status);
                    },
                    error: (jqXHR, textStatus)=> {
                        // alert( "Request failed: " + textStatus );
                        // dùng cái dưới nếu xảy ra lỗi
                        alert( "Request failed: " + jqXHR.responseText );
                    }
                })
            });
        });
    </script>

@endsection
