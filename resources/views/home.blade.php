@extends('layouts.app')

@section('content')

<!-- SECTION SẢN PHẨM MỚI - Xong -->
<div class="section">

    <!-- container -->
    <div class="container">
        @include('flash-message')
        <!-- row -->
        <div class="row">
            <!-- section title -->
            <div class="col-md-12">
                <div class="section-title">
                    <h3 class="title">SẢN PHẨM MỚI</h3>
                    <ul class="section-tab-nav tab-nav">
                        <div id="slick-nav-1" class="products-slick-nav"></div>
                    </ul>
                </div>
            </div>
            <!-- /section title -->

            <!-- Products tab & slick -->
            <div class="col-md-12">
                <div class="row">
                    <div class="products-tabs">
                        <!-- tab -->
                        <div id="tab2" class="tab-pane fade in active">
                            <div class="products-slick" data-nav="#slick-nav-1">
                                @forelse($products->take(10)->sortByDesc('created_at') as $product)
                                    <!-- product -->
                                    <div class="product">
                                        <div class="product-img">
                                            @if($product->productImages->count() > 0)
                                                <img src="{{url(($product->productImages[0]->image != null) ? $product->productImages[0]->image : '/img/giftbox.png')}}" alt="">
                                            @else
                                                <img src="{{url('/img/giftbox.png')}}" alt="">
                                            @endif
                                            <div class="product-label">
{{--                                                <span class="sale">-30%</span>--}}
                                                <span class="new">NEW</span>
                                            </div>
                                        </div>
                                        <div class="product-body">
                                            <p class="product-category">{{$product->category->name}}</p>
                                            <h3 class="product-name"><a href="#">{{$product->name}}</a></h3>

                                            <div class="product-rating">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                            </div>
                                            <div class="product-btns">
                                                <h4 class="product-price">{{number_format($product->selling_price, 0, '', '.')}}VNĐ <br>
                                                    <del class="product-old-price">{{number_format($product->original_price, 0, '', '.')}}VNĐ</del>
                                                </h4>
                                            </div>
                                        </div>
                                        <div class="add-to-cart">
                                            <button class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> Add to cart</button>
                                        </div>
                                    </div>
                                     <!-- /product -->
                                @empty
                                    <div class="product">Không có sản phẩm nào</div>
                                @endforelse
{{--                                <!-- product -->--}}
{{--                                <div class="product">--}}
{{--                                    <div class="product-img">--}}
{{--                                        <img src="./img/product07.png" alt="">--}}
{{--                                        <div class="product-label">--}}
{{--                                            <span class="new">NEW</span>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <div class="product-body">--}}
{{--                                        <p class="product-category">Category</p>--}}
{{--                                        <h3 class="product-name"><a href="#">product name goes here</a></h3>--}}

{{--                                        <div class="product-rating">--}}
{{--                                            <i class="fa fa-star"></i>--}}
{{--                                            <i class="fa fa-star"></i>--}}
{{--                                            <i class="fa fa-star"></i>--}}
{{--                                            <i class="fa fa-star"></i>--}}
{{--                                            <i class="fa fa-star-o"></i>--}}
{{--                                        </div>--}}
{{--                                        <div class="product-btns">--}}
{{--                                            <h4 class="product-price">$980.00 <del class="product-old-price">$990.00</del></h4>--}}
{{--                                        </div>--}}
{{--                                    </div>--}}
{{--                                    <div class="add-to-cart">--}}
{{--                                        <button class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> add to cart</button>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <!-- /product -->--}}
{{--                                --}}

                            </div>

                        </div>
                        <!-- /tab -->
                    </div>
                </div>
            </div>
            <!-- /Products tab & slick -->
        </div>
        <!-- /row -->
    </div>
    <!-- /container -->
</div>
<!-- /SECTION -->

<!-- HOT DEAL SECTION -->
<div id="hot-deal" class="section">
    <!-- container -->
    <div class="container" style="height: 17em;">
    </div> -->
    <!-- /container -->
</div>
<!-- /HOT DEAL SECTION -->

<!-- SECTION TÌM KIẾM HÀNG ĐẦU -- Xong -->
<div class="section">
    <!-- container -->
    <div class="container">
        <!-- row -->
        <div class="row">
            <!-- section title -->
            <div class="col-md-12">
                <div class="section-title">
                    <h3 class="title">TÌM KIẾM HÀNG ĐẦU</h3>
                    <ul class="section-tab-nav tab-nav">
                        <div id="slick-nav-2" class="products-slick-nav"></div>
                    </ul>
                </div>
            </div>
            <!-- /section title -->

            <!-- Products tab & slick -->
            <div class="col-md-12">
                <div class="row">
                    <div class="products-tabs">
                        <!-- tab -->
                        <div id="tab2" class="tab-pane fade in active">
                            <div class="products-slick" data-nav="#slick-nav-2">
                                @forelse($product_limit as $product)
                                    <!-- product -->
                                    <div class="product">
                                        <div class="product-img">
                                            @if($product->productImages->count() > 0)
                                                <img src="{{url(($product->productImages[0]->image != null) ? $product->productImages[0]->image : '/img/giftbox.png')}}" alt="">
                                            @else
                                                <img src="{{url('/img/giftbox.png')}}" alt="">
                                            @endif
                                            <div class="product-label">
                                                {{--                                                <span class="sale">-30%</span>--}}
                                                <span class="new">NEW</span>
                                            </div>
                                        </div>
                                        <div class="product-body">
                                            <p class="product-category">{{$product->category->name}}</p>
                                            <h3 class="product-name"><a href="#">{{$product->name}}</a></h3>

                                            <div class="product-rating">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                            </div>
                                            <div class="product-btns">
                                                <h4 class="product-price">{{number_format($product->selling_price, 0, '', '.')}}VNĐ <br>
                                                    <del class="product-old-price">{{number_format($product->original_price, 0, '', '.')}}VNĐ</del>
                                                </h4>
                                            </div>
                                        </div>
                                        <div class="add-to-cart">
                                            <button class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> Add to cart</button>
                                        </div>
                                    </div>
                                    <!-- /product -->
                                @empty
                                    <div class="product">Không có sản phẩm nào</div>
                                @endforelse


                            </div>

                        </div>
                        <!-- /tab -->
                    </div>
                </div>
            </div>
            <!-- /Products tab & slick -->
        </div>
        <!-- /row -->
    </div>
    <!-- /container -->
</div>
<!-- /SECTION -->

<!-- SECTION DANH MỤC-->
<div class="section">
    <!-- container -->
    <div class="container">
        <!-- row -->
        <div class="row">
            <div class="col-md-12">
                <div class="section-title">
                    <h3 class="title">DANH MỤC</h3>
                </div>
            </div>
        @forelse($categories as $category)
            <!-- shop -->
            <div class="col-md-3 col-xs-4">
                <div class="shop">
                    <div class="shop-img">
                        <img src="{{url(($category->image != null) ?  $category->image : '/img/default_category.jpg' )}}" alt="">
                    </div>
                    <div class="shop-body">
                        <h4>{{$category->name}}<br>Collection</h4>
                        <a href="#" class="cta-btn">Shop now <i class="fa fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>
            <!-- /shop -->
        @empty
            <!-- shop -->
            <div class="col-md-3 col-xs-4">
                <div class="shop">
                    Không có loại sản phẩm nào cả.
                </div>
            </div>
            <!-- /shop -->
        @endforelse

{{--            <!-- shop -->--}}
{{--            <div class="col-md-3 col-xs-4">--}}
{{--                <div class="shop">--}}
{{--                    <div class="shop-img">--}}
{{--                        <img src="./img/shop03.png" alt="">--}}
{{--                    </div>--}}
{{--                    <div class="shop-body">--}}
{{--                        <h4>Cameras<br>Collection</h4>--}}
{{--                        <a href="#" class="cta-btn">Shop now <i class="fa fa-arrow-circle-right"></i></a>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--            <!-- /shop -->--}}

        </div>
        <!-- /row -->
    </div>
    <!-- /container -->
</div>
<!-- /SECTION -->

<!-- SECTION Gợi ý hôm nay - hiển thị random -Còn load more để bữa khác làm-->
<div class="section">

    <!-- container -->
    <div class="container">
        <!-- row -->
        <div class="row">
            <!-- section title -->
            <div class="col-md-12">
                <div class="section-title">
                    <h3 class="title">Gợi ý hôm nay</h3>
                    <ul class="section-tab-nav tab-nav">
                        <div id="slick-nav-1" class="products-slick-nav"></div>
                    </ul>
                </div>
            </div>
            <!-- /section title -->

            <!-- Products tab & slick -->
            <div class="col-md-12">
                <div class="row">
                    @forelse($products->random()->get() as $product)
                        <!-- product -->
                        <div class="col-md-2">
                            <div class="product">
                                <div class="product-img">
                                    @if($product->productImages->count() > 0)
                                        <img src="{{url(($product->productImages[0]->image != null) ? $product->productImages[0]->image : '/img/giftbox.png')}}" alt="">
                                    @else
                                        <img src="{{url('/img/giftbox.png')}}" alt="">
                                    @endif
                                    <div class="product-label">
                                        {{--<span class="sale">-30%</span>--}}
                                        <span class="new">NEW</span>
                                    </div>
                                </div>
                                <div class="product-body">
                                    <p class="product-category">{{$product->category->name}}</p>
                                    <h3 class="product-name"><a href="#">{{$product->name}}</a></h3>

                                    <div class="product-rating">
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                        <i class="fa fa-star"></i>
                                    </div>
                                    <div class="product-btns">
                                        <h4 class="product-price">{{number_format($product->selling_price, 0, '', '.')}}VNĐ <br>
                                            <del class="product-old-price">{{number_format($product->original_price, 0, '', '.')}}VNĐ</del>
                                        </h4>
                                    </div>
                                </div>
                                <div class="add-to-cart">
                                    <button class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> Add to cart</button>
                                </div>
                            </div>
                        </div>

                        <!-- /product -->
                    @empty
                        <div class="product">Không có sản phẩm nào</div>
                    @endforelse
                </div>
            </div>
            <!-- /Products tab & slick -->
        </div>
        <!-- /row -->
        <div class="col-md-12">
            <div class="hot-deal">
                <a class="primary-btn cta-btn" href="#">Xem thêm</a>
            </div>
        </div>
    </div>
    <!-- /container -->
</div>
{{--<div class="section">--}}
{{--    <!-- container -->--}}
{{--    <div class="container">--}}
{{--        <div class="section-title">--}}
{{--            <h4 class="title">Gợi ý hôm nay</h4>--}}
{{--            <div class="section-nav">--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <!-- row -->--}}
{{--        <div class="row">--}}

{{--                @forelse($products->random()->get() as $product)--}}
{{--                    @if($loop->index === 0 )--}}
{{--                    <div class="col-sm-4 col-md-3 col-xs-4">--}}
{{--                        <div class="products-widget-slick" data-nav="#slick-nav-3">--}}
{{--                            <div>--}}
{{--                    @endif--}}
{{--                    @if ($loop->index !== 0 and (($loop->index) % 4 ) === 0)--}}
{{--                        --}}{{--Đóng 1 hàng lại--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                    --}}{{--Thêm 1 hàng mới--}}
{{--                    <div class="col-sm-4 col-md-3 col-xs-4">--}}
{{--                        <div class="products-widget-slick" data-nav="#slick-nav-3">--}}
{{--                            <div>--}}

{{--                                <!-- product widget -->--}}
{{--                                <div class="product-widget">--}}
{{--                                    <div class="product-img">--}}
{{--                                        <img src="./img/product08.png" alt="">--}}
{{--                                    </div>--}}
{{--                                    <div class="product-body">--}}
{{--                                        <p class="product-category">Category</p>--}}
{{--                                        <h3 class="product-name"><a href="#">product name goes here</a></h3>--}}
{{--                                        <h4 class="product-price">$980.00 <del class="product-old-price">$990.00</del></h4>--}}
{{--                                    </div>--}}
{{--                                </div>--}}
{{--                                <!-- /product widget -->--}}

{{--                    @else--}}
{{--                    <!-- product widget -->--}}
{{--                        <div class="product-widget">--}}
{{--                            <div class="product-img">--}}
{{--                                @if($product->productImages->count() > 0)--}}
{{--                                    <img src="{{url(($product->productImages[0]->image != null) ? $product->productImages[0]->image : '/img/giftbox.png')}}" alt="">--}}
{{--                                @else--}}
{{--                                    <img src="{{url('/img/giftbox.png')}}" alt="">--}}
{{--                                @endif--}}
{{--                            </div>--}}
{{--                            <div class="product-body">--}}
{{--                                <p class="product-category">{{$product->category->name}}</p>--}}
{{--                                <h3 class="product-name"><a href="#">{{$product->name}}</a></h3>--}}
{{--                                <h4 class="product-price">{{number_format($product->selling_price, 0, '', '.')}}VNĐ--}}
{{--                                    <del class="product-old-price">{{number_format($product->original_price, 0, '', '.')}}VNĐ</del></h4>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <!-- /product widget -->--}}
{{--                    @endif--}}
{{--                @empty--}}
{{--                <div class="col-sm-4 col-md-3 col-xs-4">--}}
{{--                    <div class="products-widget-slick" data-nav="#slick-nav-3">Không có sản phẩm</div>--}}
{{--                </div>--}}
{{--                @endforelse--}}
{{--        --}}{{--Van phai dong lai du mo ra khi khong co j--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--                <!-- /row -->--}}

{{--        <div class="col-md-12">--}}
{{--            <div class="hot-deal">--}}
{{--                <a class="primary-btn cta-btn" href="#">Xem thêm</a>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--    <!-- /container -->--}}

{{--</div>--}}
{{--<!-- /SECTION -->--}}

@endsection
