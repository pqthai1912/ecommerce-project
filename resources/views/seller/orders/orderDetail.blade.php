@extends('seller.layouts.app')

@push('javascript')
    <script src='https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js'></script>
    <script src='https://cdn.jsdelivr.net/gh/vietblogdao/js/districts.min.js'></script>
@endpush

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
                    <a class="navbar-brand" href="#pablo">ĐƠN ĐẶT HÀNG</a>
                </div>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navigation"
                        aria-controls="navigation-index" aria-expanded="false" aria-label="Toggle navigation">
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
                            <a href="{{route('order.index')}}" class="text-primary"><i class="fa fa-solid fa-2x fa-angle-left"></i></a>
                            <h4 class="card-title text-primary text-uppercase"><b>Chi tiết ĐƠN ĐẶT HÀNG</b></h4>
                            @include('flash-message')
                            <div class="row">
                                <div class="col-md-4"></div>
                                <div class="col-md-4"></div>
                            </div>
                            <div class="table-responsive">
                                <div class="col-sm-6">
                                    <!-- Billing Details -->
                                    <div class="billing-details">
                                        <div class="section-title">
                                            <h3 class="title">Thông tin khách hàng</h3>
                                        </div>
                                        <div class="form-group">
                                            <label>Mã hóa đơn</label>
                                            <p>{{$order->bill_id}}</p>
                                        </div>
                                        <div class="form-group">
                                            <label>Ngày đặt</label>
                                            <p>{{ date('d-m-Y', strtotime($order->created_at))}}</p>
                                        </div>
                                        <div class="form-group">
                                            <label>Tên khách hàng</label>
                                            <p>{{$order->name}}</p>
                                        </div>
                                        <div class="form-group">
                                            <label>Địa chỉ email</label>
                                            <p>{{$order->email}}</p>
                                        </div>
                                        <div class="form-group">
                                            <label>Số điện thoại</label>
                                            <p>{{$order->phone}}</p>
                                        </div>
                                        <div class="form-group">
                                            <label>Địa chỉ giao hàng</label>
                                            <p>{{$order->address}}</p>
                                        </div>
                                        <div class="form-group">
                                            <label>Tỉnh / Thành phố</label>
                                            <p>{{$order->city}}</p>
                                        </div>
                                        <div class="form-group">
                                            <label>Quận / Huyện</label>
                                            <p>{{$order->ward}}</p>
                                        </div>
                                        <div class="form-group">
                                            <label>Ghi chú</label>
                                            <p>{{$order->message}}</p>
                                        </div>
                                    </div>
                                    <!-- /Billing Details -->
                                </div>

                                <!-- Order Details - xong -->

                                    <div class="col-sm-6 order-details">
                                        <div class="section-title text-center">
                                            <h3 class="title">Đơn hàng</h3>
                                        </div>
                                        <div class="order-summary">
                                            {{--                                        <div class="order-col">--}}
                                            {{--                                            <div><strong>Sản phẩm</strong></div>--}}
                                            {{--                                            <div><strong>Số lượng</strong></div>--}}
                                            {{--                                            <div><strong>Tổng</strong></div>--}}
                                            {{--                                        </div>--}}
                                            <div class="order-products">
                                                @php
                                                    $sum_price = 0;
                                                @endphp
                                                @foreach($order->order_items as $key => $item)
                                                    @if($item->products->seller_id == $seller_id)
                                                        @php
                                                            $price_product = $item->products->selling_price * $item->qty;
                                                            $sum_price += $price_product;
                                                        @endphp
                                                            <!-- Mỗi sản phẩm trong đơn đặt hàng -->
                                                        <div class="order-col" data-price="{{$price_product}}">
                                                            <div class="aside" style="width: 100px;height: 100px; ">
                                                                @if($item->products->productImages->count() > 0)
                                                                    <img src="{{url(($item->products->productImages[0]->image != null) ?
                                                                                            $item->products->productImages[0]->image : '/img/giftbox.png')}}"
                                                                         class="img-sm">
                                                                @else
                                                                    <img src="{{url('/img/giftbox.png')}}"
                                                                         class="img-sm">
                                                                @endif
                                                            </div>
                                                            <div>
                                                                {{$item->products->name}} <br>
                                                                <p class="text-muted small">
                                                                    @if($attributes_all and json_decode($item->chosen_attribute))
                                                                        @foreach($attributes_all as $attribute)
                                                                            @php
                                                                                $chosen_attr = json_decode($item->chosen_attribute);
                                                                            @endphp
                                                                            @if(in_array($attribute->id,$chosen_attr))
                                                                                {{ $loop->first ? '' : '/' }}
                                                                                @if($attribute->name === 'color')
                                                                                    <i class='fa fa-paint-brush'
                                                                                       style='font-size:12px;color:{{$attribute->value}};'
                                                                                       aria-hidden='true'></i>
                                                                                @else
                                                                                    <span>
                                                                                    {!! $attribute->value !!}
                                                                                </span>
                                                                                @endif
                                                                            @endif
                                                                        @endforeach
                                                                        <br>
                                                                    @endif
                                                                    Thương hiệu: {{$item->products->brand}}</p>
                                                            </div>

                                                            <div>{{number_format($item->products->selling_price, 0, '', '.')}}
                                                                đ x <span>{{$item->qty}}</span></div>
                                                        </div>
                                                        <div>Tổng tiền <b>{{number_format($price_product, 0, '', '.')}}
                                                                đ</b></div>
                                                        <div class="payment-method">
                                                            <label>Phương thức thanh toán:</label>
                                                            @if($order->payed  == 'Chưa thanh toán')
                                                                <p>Thanh toán khi nhận hàng (COD)</p>
                                                            @else
                                                                <p>Thanh toán online</p>
                                                            @endif
                                                        </div>
                                                        {{--nút button phải ở đây, không dc đem ra ngoài--}}
                                                        <form action="{{route('order.update',$item->id)}}" method="post">
                                                            @csrf
                                                            @method('put')
                                                            @if($item->process_status == '0')
                                                                <input type="hidden" name="status" value="1">
                                                                <button id="order-product" type="submit" class="btn btn-success"
                                                                        style="width: 50%;" name="redirect">Xác nhận sản phẩm này
                                                                </button>
                                                            @elseif($item->process_status == '1')
                                                                <input type="hidden" name="status" value="2">
                                                                <button id="order-product" type="submit" class="btn btn-primary"
                                                                        style="width: 50%;" name="redirect">Giao cho nhà vận chuyển
                                                                </button>
                                                            @endif
                                                        </form>
                                                    @endif
                                                @endforeach
                                                {{--                                        </div>--}}
                                                {{--                                        <input type="hidden" name="price" value="{{($sum_price < 100000) ? ($sum_price + 20000) :  $sum_price}}">--}}
                                                <br><div class="order-col">
                                                    <div><strong>TỔNG TIỀN NHÀ BÁN HÀNG NHẬN (HÓA ĐƠN NHÁNH)</strong>
                                                    </div>
                                                    <div><strong
                                                            class="order-total">{{number_format($sum_price, 0, '', '.')}}
                                                            đ</strong></div>
                                                </div>
                                                <div class="order-col">

                                                    <div><strong>TỔNG TIỀN KHÁCH TRẢ (HÓA ĐƠN CHÍNH)</strong></div>
                                                    <small>(Tổng tiền của hóa đơn bao gồm của nhiều sản phẩm ở nhiều của
                                                        hàng khác nhau)</small>
                                                    <div><strong
                                                            class="order-total">{{number_format($order->price, 0, '', '.')}}
                                                            đ</strong></div>
                                                </div>
                                            </div>

                            </div>
                            <!-- /Order Details -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $(".tab").removeClass("active");
            // $(".tab").addClass("active"); // instead of this do the below
            $("#tab-6").addClass("active");
        });
    </script>

@endsection
