@extends('layouts.app')

@section('content')
<!-- BREADCRUMB -->
<div id="breadcrumb" class="section">
    <!-- container -->
    <div class="container">
        <!-- row -->
        <div class="row">
            <div class="col-md-12">
                <h3 class="breadcrumb-header">Thanh toán đơn hàng</h3>
                <ul class="breadcrumb-tree">
                    <li><a href="{{route('home')}}">Trang chủ</a></li>
                    <li class="active">Thanh toán</li>
                </ul>
            </div>
        </div>
        <!-- /row -->
    </div>
    <!-- /container -->
</div>
<!-- /BREADCRUMB -->

<!-- SECTION -->
<div class="section">
    <!-- container -->
    <div class="container">
        <a href="{{route('cart.index')}}"><i class="fa fa-arrow-left" aria-hidden="true"></i> Quay lại giỏ hàng</a>

        <!-- row -->
        <div class="row">
            <div class="col-sm-6">
                <!-- Billing Details -->
                <div class="billing-details">
                    <div class="section-title">
                        <h3 class="title">Địa chỉ giao hàng</h3>
                    </div>
                    <div class="form-group">
                        <input class="input" type="text" name="full-name" placeholder="Họ Tên">
                    </div>
                    <div class="form-group">
                        <input class="input" type="email" name="email" placeholder="Email">
                    </div>
                    <div class="form-group">
                        <input class="input" type="tel" name="tel" placeholder="Số điện thoại">
                    </div>
                    <div class="form-group">
                        <input class="input" type="text" name="address" placeholder="Số nhà/ Tên đường">
                    </div>
{{--                    <div class="form-group">--}}
{{--                        <input class="input" type="text" name="commune" placeholder="Xã">--}}
{{--                    </div>--}}
                    <div class="form-group">
                        <input class="input" type="text" name="district" placeholder="Huyện/ Quận">
                    </div>
                    <div class="form-group">
                        <input class="input" type="text" name="province" placeholder="Tỉnh/ Thành Phố">
                    </div>
                </div>
                <!-- /Billing Details -->

                <!-- Order notes -->
                <div class="order-notes">
                    <textarea class="input" placeholder="Ghi chú (Nếu có)"></textarea>
                </div>
                <!-- /Order notes -->
            </div>

            <!-- Order Details -->
            <div class="col-sm-6 order-details">
                <div class="section-title text-center">
                    <h3 class="title">Đơn hàng của bạn</h3>
                </div>
                <div class="order-summary">
                    <div class="order-col">
                        <div><strong>Sản phẩm</strong></div>
                        <div><strong>Số lượng</strong></div>
                        <div><strong>Tổng</strong></div>
                    </div>
                    <div class="order-products">
                        @php
                            $sum_price = 0;
                        @endphp
                    @foreach($chosen_carts as $cart)
                        @php
                            $price_product = $cart->products->selling_price * $cart->qty;
                            $sum_price += $price_product;
                        @endphp
                        <div class="order-col" data-price="{{$price_product}}">
                            <div>
                                {{$cart->products->name}} <br>
                            </div>
                            <div>x <span>{{$cart->qty}}</span></div>
                            <div>{{number_format($price_product, 0, '', '.')}}đ</div>
                        </div>
                    @endforeach
                    </div>
                    <div class="order-col">
                        <div>Phí vận chuyển</div>
                        <div></div>
                        <div><strong>20.000đ</strong></div>
                    </div>
                    @if($sum_price > 100000)
                        <div class="order-col">
                            <div>Miễn phí giao hàng với đơn trên 100.000đ</div>
                            <div></div>
                            <div><del>20.000đ</del></div>
                        </div>
                    @endif
                    <div class="order-col">
                        <div><strong>TỔNG ĐƠN HÀNG</strong></div>
                        <div></div>
                        <div><strong class="order-total">{{number_format(($sum_price < 100000) ? ($sum_price + 20000) :  $sum_price, 0, '', '.')}}đ</strong></div>
                    </div>
                </div>
                <div class="payment-method">
                    <div class="input-radio">
                        <input type="radio" name="payment" id="payment-1">
                        <label for="payment-1">
                            <span></span>
                            Thanh toán khi nhận hàng
                        </label>
                        <div class="caption">
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                        </div>
                    </div>
                    <div class="input-radio">
                        <input type="radio" name="payment" id="payment-2">
                        <label for="payment-2">
                            <span></span>
                            Chuyển khoản
                        </label>
                        <div class="caption">
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                        </div>
                    </div>
                    <div class="input-radio">
                        <input type="radio" name="payment" id="payment-3">
                        <label for="payment-3">
                            <span></span>
                            Ví Paypal
                        </label>
                        <div class="caption">
                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                        </div>
                    </div>
                </div>
                <div class="input-checkbox">
                    <input type="checkbox" id="terms">
                    <label for="terms">
                        <span></span>
                        Tôi đã đọc và chấp nhận <a href="#">các điều khoản</a>
                    </label>
                </div>
                <a href="#" class="primary-btn order-submit">Đặt hàng</a>
            </div>
            <!-- /Order Details -->
        </div>
        <!-- /row -->
    </div>
    <!-- /container -->
</div>
<!-- /SECTION -->

@endsection
