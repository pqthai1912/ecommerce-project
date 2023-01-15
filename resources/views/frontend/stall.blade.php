@extends('layouts.app')

@section('content')

<div class="">
    <div class="container">
        <div class="row" style="background-image: url({{asset('img/background-stall.png')}}); height: 182px;">
            <div class="col-xs-6 col-md-5" style="padding: 1.5vw 0 0 5vw;">
                <div class="col-xs-6 col-md-4">
                    <a href="#"><img src="{{asset('img/AvataDuy.jpg')}}" class="stall-avatar"></a>
                </div>
                <div class="col-xs-6 col-md-8" style="margin: 0px; padding: 0px;">
                    <div class="row">
                        <div class="col-xs-12" style="margin: 5px 0 2px 0;">
                            <a class="stall-name" href="#">Shop Tiểu Côn Bằng</a>
                        </div>
                        <div class="col-xs-12">
                            <img src="{{asset('img/logo-stall.png')}}" style="width: 100px; height: 20px; margin: 0 0 10px 5px;"/>
                        </div>
                        <div class="col-xs-12">
                            <a class="mess-shop-cart" href="#"><i class="icon fa fa-commenting" style="margin-right: 3px"></i>Nhắn tin</a>
                        </div>
                    </div>
                    
                    
                </div>
            </div>
            <div class="col-xs-6 col-md-7 stall-info" style="padding: 1.5vw 0 0 5vw; margin: 20px 0 10px 0;">
                <div style="border-left: 3px solid rgb(255, 255, 255); height: 50px; padding-left: 15px;">
                    <p> Tham gia vào: <b>29/12/2022</b></p>
                    <p> Tổng số sản phẩm: <b>29</b></p>
                </div>
                
            </div>
            <div class="col-xs-12 col-md-12" style="padding: 0 0 0 5vw;">
                <ul class="nav nav-tabs" style="margin-top: 20px;">
                    <li class="active"><a class="cart-menu" data-toggle="tab" href="#allProduct" style="color: rgb(0, 183, 255);">Tất cả sản phẩm</a></li>
                    <li class=""><a data-toggle="tab" href="#type1" style="color: rgb(0, 183, 255);">Thể loại 1</a></li>
                    <li ><a data-toggle="tab" href="#type2" style="color: rgb(0, 183, 255);">Thể loại 2</a></li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="tab-content">
    <div id="allProduct" class="tab-pane fade in active">
      <main class="main-content">
        <!-- SECTION -->
        <div class="section">
            <!-- container -->
            <div class="container">
                <!-- row -->
                <div class="row">
                    <!-- section title -->
                    <div class="col-md-12">
                        <div class="section-title">
                            <h4 class="title">TẤT CẢ SẢN PHẨM</h4>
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
                                        <!-- product -->
                                        <div class="product">
                                            <div class="product-img">
                                                <img src="{{asset('img/product06.png')}}" alt="">
                                                <div class="product-label">
                                                    <span class="sale">-30%</span>
                                                    <span class="new">NEW</span>
                                                </div>
                                            </div>
                                            <div class="product-body">
                                                <p class="product-category">Category</p>
                                                <h3 class="product-name"><a href="#">product name goes here</a></h3>
                                                
                                                <div class="product-rating">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                </div>
                                                <div class="product-btns">
                                                    <h4 class="product-price">$980.00 <del class="product-old-price">$990.00</del></h4>
                                                </div>
                                            </div>
                                            <div class="add-to-cart">
                                                <button class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> add to cart</button>
                                            </div>
                                        </div>
                                        <!-- /product -->

                                        <!-- product -->
                                        <div class="product">
                                            <div class="product-img">
                                                <img src="{{asset('img/product06.png')}}" alt="">
                                                <div class="product-label">
                                                    <span class="new">NEW</span>
                                                </div>
                                            </div>
                                            <div class="product-body">
                                                <p class="product-category">Category</p>
                                                <h3 class="product-name"><a href="#">product name goes here</a></h3>
                                                
                                                <div class="product-rating">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star-o"></i>
                                                </div>
                                                <div class="product-btns">
                                                    <h4 class="product-price">$980.00 <del class="product-old-price">$990.00</del></h4>
                                                </div>
                                            </div>
                                            <div class="add-to-cart">
                                                <button class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> add to cart</button>
                                            </div>
                                        </div>
                                        <!-- /product -->

                                        <!-- product -->
                                        <div class="product">
                                            <div class="product-img">
                                                <img src="{{asset('img/product06.png')}}" alt="">
                                                <div class="product-label">
                                                    <span class="new">NEW</span>
                                                </div>
                                            </div>
                                            <div class="product-body">
                                                <p class="product-category">Category</p>
                                                <h3 class="product-name"><a href="#">product name goes here</a></h3>
                                                
                                                <div class="product-rating">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star-o"></i>
                                                </div>
                                                <div class="product-btns">
                                                    <h4 class="product-price">$980.00 <del class="product-old-price">$990.00</del></h4>
                                                </div>
                                            </div>
                                            <div class="add-to-cart">
                                                <button class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> add to cart</button>
                                            </div>
                                        </div>
                                        <!-- /product -->

                                        <!-- product -->
                                        <div class="product">
                                            <div class="product-img">
                                                <img src="{{asset('img/product06.png')}}" alt="">
                                                <div class="product-label">
                                                    <span class="new">NEW</span>
                                                </div>
                                            </div>
                                            <div class="product-body">
                                                <p class="product-category">Category</p>
                                                <h3 class="product-name"><a href="#">product name goes here</a></h3>
                                                
                                                <div class="product-rating">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star-o"></i>
                                                </div>
                                                <div class="product-btns">
                                                    <h4 class="product-price">$980.00 <del class="product-old-price">$990.00</del></h4>
                                                </div>
                                            </div>
                                            <div class="add-to-cart">
                                                <button class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> add to cart</button>
                                            </div>
                                        </div>
                                        <!-- /product -->
                                        <div class="product">
                                            <div class="product-img">
                                                <img src="{{asset('img/product06.png')}}" alt="">
                                                <div class="product-label">
                                                    <span class="new">NEW</span>
                                                </div>
                                            </div>
                                            <div class="product-body">
                                                <p class="product-category">Category</p>
                                                <h3 class="product-name"><a href="#">product name goes here</a></h3>
                                                
                                                <div class="product-rating">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star-o"></i>
                                                </div>
                                                <div class="product-btns">
                                                    <h4 class="product-price">$980.00 <del class="product-old-price">$990.00</del></h4>
                                                </div>
                                            </div>
                                            <div class="add-to-cart">
                                                <button class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> add to cart</button>
                                            </div>
                                        </div>
                                        <!-- /product -->
                                        <div class="product">
                                            <div class="product-img">
                                                <img src="{{asset('img/product06.png')}}" alt="">
                                                <div class="product-label">
                                                    <span class="new">NEW</span>
                                                </div>
                                            </div>
                                            <div class="product-body">
                                                <p class="product-category">Category</p>
                                                <h3 class="product-name"><a href="#">product name goes here</a></h3>
                                                
                                                <div class="product-rating">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star-o"></i>
                                                </div>
                                                <div class="product-btns">
                                                    <h4 class="product-price">$980.00 <del class="product-old-price">$990.00</del></h4>
                                                </div>
                                            </div>
                                            <div class="add-to-cart">
                                                <button class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> add to cart</button>
                                            </div>
                                        </div>
                                        <!-- /product -->
                    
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
      </main>
      
    </div>

    <div id="type1" class="tab-pane fade">
        <main class="main-content">
            <p>1aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa</p>
        </main>
        
    </div>

    <div id="type2" class="tab-pane fade">
        <main class="main-content">
            <p>2bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb</p>
        </main>
        
    </div>
  </div>


@endsection
