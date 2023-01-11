@extends('layouts.app')

@push('styles')
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" />
@endpush
@push('javascript')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
@endpush

@section('content')
<!-- BREADCRUMB -->
<div id="breadcrumb" class="section">
    <!-- container -->
    <div class="container">
        <!-- row -->
        <div class="row">
            <div class="col-md-12">
                <ul class="breadcrumb-tree">
                    <li><a href="{{route('home')}}">Trang chủ</a></li>
                    <li><a href="#">Tất cả danh mục</a></li>
                    <li><a href="#">{{$product->category->name}}</a></li>
                    <li class="active">{{$product->name}}</li>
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
        <!-- row -->
        <div class="row">
            <!-- Product main img -->
            @include('flash-message')
            <div class="col-md-5 col-md-push-2">
                <div id="product-main-img">
                    @if($product->productImages)
                        @forelse($product->productImages as $image)
                            <div class="product-preview">
                                <img src="{{url($image->image)}}" alt="Img"/>
                            </div>
                        @empty
                            <div class="product-preview">
                                <img src="{{url('img/giftbox.png')}}" alt=""/>
                            </div>
                        @endforelse
                    @else
                        <div class="product-preview">
                            <img src="{{url('img/giftbox.png')}}" alt=""/>
                        </div>
                    @endif
                </div>
            </div>
            <!-- /Product main img -->

            <!-- Product thumb imgs -->
            <div class="col-md-2  col-md-pull-5">
                <div id="product-imgs">
{{--                    <div class="product-preview">--}}
{{--                        <img src="{{url('img/img.png')}}" alt="">--}}
{{--                    </div>--}}
                    @if($product->productImages)
                        @forelse($product->productImages as $image)
                            <div class="product-preview">
                                <img src="{{url($image->image)}}" alt="Img"/>
                            </div>
                        @empty
                            <div class="product-preview">
                                <img src="{{url('img/giftbox.png')}}" alt=""/>
                            </div>
                        @endforelse
                    @else
                        <div class="product-preview">
                            <img src="{{url('img/giftbox.png')}}" alt=""/>
                        </div>
                    @endif
                </div>
            </div>
            <!-- /Product thumb imgs -->

            <!-- Product details -->
            <div class="col-md-5">
                <div class="product-details">
                    <h2 class="product-name">{!! $product->tittle !!}</h2>
                    <div>

                        <div class="product-rating">

                            @for($i = 1; $i <= number_format($rating_value); $i++)
                                <i class="fa fa-star"></i>
                            @endfor
                            @for($j = number_format($rating_value) + 1; $j <= 5; $j++)
                                <i class="fa fa-star-o"></i>
                            @endfor

{{--                                <i class="fa fa-star"></i>--}}
{{--                                <i class="fa fa-star"></i>--}}
{{--                                <i class="fa fa-star"></i>--}}
{{--                                <i class="fa fa-star-o"></i>--}}
                        </div>
                        @if($rating_value == 0)
                            <a class="review-link" href="#">Không có Đánh giá</a>
                        @else
                            <a class="review-link" href="#">{{$ratings->count()}} Đánh giá</a>
                        @endif
                    </div>
                    <div>
                        <h3 class="product-price">{{number_format($product->selling_price, 0, '', '.')}}đ <del class="product-old-price">{{number_format($product->original_price, 0, '', '.')}}đ</del></h3>
                    </div>
                    <div>
                        <p>
                            (Còn <strong>{{$product->qty}}</strong> sản phẩm)
                        </p>
                    </div>
                    <div class="product-options">
                    {{--Mốt check lại cái name xem có nhận được giá trị hay k @@--}}
                        @if(in_array('color',$attributes_name))
                            <label >Màu sắc &nbsp;&nbsp;&nbsp;
{{--                                <select name="id_attribute[]" class="input-select">--}}
{{--                                    @forelse($colors as $colorItem)--}}
{{--                                        @if($attributes and in_array($colorItem->id,$attributes))--}}
{{--                                            <option value="{{$colorItem->id}}" style="color: {{$colorItem->id}};">▭--}}
{{--                                                {{$colorItem->value}}--}}
{{--                                            </option>--}}
{{--                                        @endif--}}
{{--                                    @empty--}}
{{--                                    @endforelse--}}
{{--                                </select>--}}
                                @forelse($colors as $colorItem)
                                    @if($attributes and in_array($colorItem->id,$attributes))
                                        &nbsp;&nbsp;&nbsp;<input class="color-radio" type="radio" name="id_attribute[]" value="{{$colorItem->id}}">
                                        <label for="{{$colorItem->id}}" style="background-color:{{$colorItem->value}}; color: {{$colorItem->value}}; padding: 8px 0px 0px 0px; font-size: 9px;">{{$colorItem->value}}</label>
                                        {{-- <input type="radio" name="id_attribute[]" value="{{$colorItem->id}}">
                                        <label for="{{$colorItem->id}}" style="background-color:{{$colorItem->value}}; color: {{$colorItem->value}}; padding: 8px 0px 0px 0px; font-size: 9px;">{{$colorItem->value}}</label> --}}
                                    @endif
                                @empty
                                @endforelse
                            </label>
                            <br>
                        @endif

                        @if(in_array('size',$attributes_name))
                            <label>Kích cỡ
                                <select name="id_attribute[]" class="input-select">
                                    @forelse($sizes as $sizeItem)
                                        @if($attributes and in_array($sizeItem->id,$attributes))
                                            <option value="{{$sizeItem->id}}">
                                                    {{$sizeItem->value}}
                                            </option>
                                        @endif
                                    @empty
                                    @endforelse
                                </select>
                            </label>
                        @endif

                        @if(in_array('dimension',$attributes_name))
                            <label>Kích thước
                                <select name="id_attribute[]" class="input-select">
                                    @forelse($dimensions as $dimensionItem)
                                        @if($attributes and in_array($dimensionItem->id,$attributes))
                                            <option value="{{$dimensionItem->id}}">
                                                {{$dimensionItem->value}}
                                            </option>
                                        @endif
                                    @empty
                                    @endforelse
                                </select>
                            </label>
                        @endif

                        @if(in_array('memory',$attributes_name))
                            <label>Bộ nhớ
                                <select name="id_attribute[]" class="input-select">
                                    @forelse($memories as $memoryItem)
                                        @if($attributes and in_array($memoryItem->id,$attributes))
                                            <option value="{{$memoryItem->id}}">
                                                {{$memoryItem->value}}
                                            </option>
                                        @endif
                                    @empty
                                    @endforelse
                                </select>
                            </label>
                        @endif

                        @if(in_array('volume',$attributes_name))
                            <label>Thể tích/trọng lượng/diện tích
                                <select name="id_attribute[]" class="input-select">
                                    @forelse($volumes as $volumeItem)
                                        @if($attributes and in_array($volumeItem->id,$attributes))
                                            <option value="{{$volumeItem->id}}">
                                                {!! $volumeItem->value!!}
                                            </option>
                                        @endif
                                    @empty
                                    @endforelse
                                </select>
                            </label>
                        @endif
                    </div>

                    <div class="add-to-cart product_data">
                        <input type="hidden" value="{{$product->id}}" class="prod_id">
                        <div class="qty-label">
                            Số lượng
{{--                            <div class="input-group text-cent mb-3" style="width:130px;">--}}
{{--                                <span class="input-group-text decrement-btn">-</span>--}}
{{--                                <input name="qty" type="text" class="form-control qty-input text-center" value="1"/>--}}
{{--                                <span class="input-group-text increment-btn">+</span>--}}
{{--                            </div>--}}
                            <div class="input-number">
                                <input class="qty-input" name="qty" type="number" value="1"/>
                                <span class="qty-up">+</span>
                                <span class="qty-down">-</span>
                            </div>
                        </div>
                    </div>
                    @if(Auth::user())
                        @if(Auth::user()->role == 'user')
                            {{--Ngan admin vs seller mua hang--}}
                            <div class="add-to-cart">
                                <button name="addCart" class="add-to-cart-btn" {{$product->qty > 0 ? '' : 'disabled'}}><i class="fa fa-shopping-cart"></i> Thêm vào giỏ</button>
                            </div>
                        @endif
                    @else
                        <div class="add-to-cart">
                            <button name="addCart" class="add-to-cart-btn" {{$product->qty > 0 ? '' : 'disabled'}}><i class="fa fa-shopping-cart" ></i> Thêm vào giỏ</button>
                        </div>
                    @endif

                    <ul class="product-links add-to-cart">
                        <li>Thể loại:</li>
                        <li><a href="#">{{$product->category->name}}</a></li>
                    </ul>

                    {{--Cua hang--}}
                    <div class="row">
                        <div class="d-flex col-md-2-handmade col-xs-1">
                            <a href="#"><img src="{{url($product->seller->logo ?? 'img/giftbox.png')}}" alt="" style="height:50px; width:50px; border-radius: 50%;"></a>
                        </div>
                        <div class="d-flex col-md-10 col-xs-11">
                            <a href="#"><p style="margin-bottom: 5px;">{{$product->seller->store_name}}</p></a>
                            <button style="height:30px; width:100px; background-color: aquamarine; position: relative; border-radius:20px; transition: 0.2s all; border: 2px solid transparent"><i class="fa fa-shopping-cart" style="margin-right:5px;"></i>Nhắn tin</button>
                        </div>

                    </div>

                </div>
            </div>
            <!-- /Product details -->

            <!-- Product tab -->
            <div class="col-md-12">
                <div id="product-tab">
                    <!-- product tab nav -->
                    <ul class="tab-nav">
                        <li class="active"><a data-toggle="tab" href="#tab1">Thông tin chi tiết</a></li>
                        <!-- <li><a data-toggle="tab" href="#tab2">Details</a></li> -->
                        <li><a data-toggle="tab" href="#tab3">Reviews (3)</a></li>
                    </ul>
                    <!-- /product tab nav -->

                    <!-- product tab content -->
                    <div class="tab-content">
                        <!-- tab1  -->
                        <div id="tab1" class="tab-pane fade in active">
                            <div class="row">
                                <div class="col-md-12">
                                    {!! $product->description !!}
                                </div>
                            </div>
                        </div>
                        <!-- /tab1  -->

{{--                        <!-- tab2  -->--}}
{{--                        <div id="tab2" class="tab-pane fade in">--}}
{{--                            <div class="row">--}}
{{--                                <div class="col-md-12">--}}
{{--                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>--}}
{{--                                </div>--}}
{{--                            </div>--}}
{{--                        </div>--}}
{{--                        <!-- /tab2  -->--}}

                        <!-- tab3  -->
                        <div id="tab3" class="tab-pane fade in">
                            <div class="row">
                                <!-- Rating -->
                                <div class="col-md-3">
                                    <div id="rating">
                                        <div class="rating-avg">
                                            @if(($user_rating->stars_rated) === 5)
                                                <span>1</span>
                                            @elseif(($user_rating->stars_rated) === 4)
                                                <span>2</span>
                                            @elseif(($user_rating->stars_rated) === 3)
                                                <span>3</span>
                                            @elseif(($user_rating->stars_rated) === 2)
                                                <span>4</span>
                                            @else
                                                <span>5</span>
                                            @endif
                                            <div class="rating-stars">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star-o"></i>
                                            </div>
                                        </div>
                                        <ul class="rating">
                                            <li>
                                                <div class="rating-stars">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                </div>
                                                <div class="rating-progress">
                                                    <div style="width: 80%;"></div>
                                                </div>
                                                <span class="sum">3</span>
                                            </li>
                                            <li>
                                                <div class="rating-stars">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star-o"></i>
                                                </div>
                                                <div class="rating-progress">
                                                    <div style="width: 60%;"></div>
                                                </div>
                                                <span class="sum">2</span>
                                            </li>
                                            <li>
                                                <div class="rating-stars">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star-o"></i>
                                                    <i class="fa fa-star-o"></i>
                                                </div>
                                                <div class="rating-progress">
                                                    <div></div>
                                                </div>
                                                <span class="sum">0</span>
                                            </li>
                                            <li>
                                                <div class="rating-stars">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star-o"></i>
                                                    <i class="fa fa-star-o"></i>
                                                    <i class="fa fa-star-o"></i>
                                                </div>
                                                <div class="rating-progress">
                                                    <div></div>
                                                </div>
                                                <span class="sum">0</span>
                                            </li>
                                            <li>
                                                <div class="rating-stars">
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star-o"></i>
                                                    <i class="fa fa-star-o"></i>
                                                    <i class="fa fa-star-o"></i>
                                                    <i class="fa fa-star-o"></i>
                                                </div>
                                                <div class="rating-progress">
                                                    <div></div>
                                                </div>
                                                <span class="sum">0</span>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- /Rating -->

                                <!-- Reviews -->
                                <div class="col-md-6">
                                    <div id="reviews">
                                        <ul class="reviews">
                                            <li>
                                                <div class="review-heading">
                                                    <h5 class="name">John</h5>
                                                    <p class="date">27 DEC 2018, 8:0 PM</p>
                                                    <div class="review-rating">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star-o empty"></i>
                                                    </div>
                                                </div>
                                                <div class="review-body">
                                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua</p>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="review-heading">
                                                    <h5 class="name">John</h5>
                                                    <p class="date">27 DEC 2018, 8:0 PM</p>
                                                    <div class="review-rating">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star-o empty"></i>
                                                    </div>
                                                </div>
                                                <div class="review-body">
                                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua</p>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="review-heading">
                                                    <h5 class="name">John</h5>
                                                    <p class="date">27 DEC 2018, 8:0 PM</p>
                                                    <div class="review-rating">
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star"></i>
                                                        <i class="fa fa-star-o empty"></i>
                                                    </div>
                                                </div>
                                                <div class="review-body">
                                                    <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua</p>
                                                </div>
                                            </li>
                                        </ul>
                                        <ul class="reviews-pagination">
                                            <li class="active">1</li>
                                            <li><a href="#">2</a></li>
                                            <li><a href="#">3</a></li>
                                            <li><a href="#">4</a></li>
                                            <li><a href="#"><i class="fa fa-angle-right"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                                <!-- /Reviews -->

                                <!-- Review Form -->
                                <div class="col-md-3">
                                    <div id="review-form">
                                        <form action="{{route('rating.store')}}" method="POST" class="review-form">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{$product->id}}">
                                            <input class="input" type="text" placeholder="Your Name">
                                            <input class="input" type="email" placeholder="Your Email">
                                            <textarea class="input" placeholder="Your Review"></textarea>
                                            <div class="input-rating">
                                                <span>Your Rating: </span>
                                                <div class="stars">

                                                    @if($user_rating)
                                                       @for($i = 1; $i <= $user_rating->stars_rated; $i++)
                                                           <input id="star{{$i}}" name="rating" value="{{$i}}" checked type="radio">
                                                           <label for="star{{$i}}"></label>
                                                       @endfor
                                                       @for($j = $user_rating->stars_rated + 1; $j <= 5; $j++)
                                                            <input id="star{{$j}}" name="rating" value="{{$j}}" type="radio">
                                                            <label for="star{{$j}}"></label>
                                                        @endfor
                                                    @else
                                                    <input id="star1" name="rating" value="" type="radio"><label for="star1"></label>
                                                    <input id="star2" name="rating" value="" type="radio"><label for="star2"></label>
                                                    <input id="star3" name="rating" value="" type="radio"><label for="star3"></label>
                                                    <input id="star4" name="rating" value="" type="radio"><label for="star4"></label>
                                                    <input id="star5" name="rating" value="" type="radio"><label for="star5"></label>

{{--                                                        <input id="star1" name="rating" value="5" type="radio"><label for="star1"></label>--}}
{{--                                                        <input id="star2" name="rating" value="4" type="radio"><label for="star2"></label>--}}
{{--                                                        <input id="star3" name="rating" value="3" type="radio"><label for="star3"></label>--}}
{{--                                                        <input id="star4" name="rating" value="2" type="radio"><label for="star4"></label>--}}
{{--                                                        <input id="star5" name="rating" value="1" type="radio"><label for="star5"></label>--}}
                                                    @endif
                                                    </div>
                                            </div>
                                            <button class="primary-btn" type="submit">Submit</button>
                                        </form>
                                    </div>
                                </div>
                                <!-- /Review Form -->
                            </div>
                        </div>
                        <!-- /tab3  -->
                    </div>
                    <!-- /product tab content  -->
                </div>
            </div>
            <!-- /product tab -->
        </div>
        <!-- /row -->
    </div>
    <!-- /container -->
</div>
<!-- /SECTION -->

<!-- Section san pham lien quan -->
<div class="section">
    <!-- container -->
    <div class="container">
        <!-- row -->
        <div class="row">

            <div class="col-md-12">
                <div class="section-title text-center">
                    <h3 class="title">Sản phẩm liên quan</h3>
                </div>
            </div>

            <!-- product -->
            <div class="col-md-2 col-xs-4">
                <div class="product">
                    <div class="product-img">
                        <img src="./img/product02.png" alt="">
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
            </div>
            <!-- /product -->

        </div>
        <!-- /row -->
    </div>

    <!-- /container -->
</div>
<!-- /Section san pham khac -->
<div class="section">
    <!-- container -->
    <div class="container">
        <!-- row -->
        <div class="row">

            <div class="col-md-12">
                <div class="section-title text-center">
                    <h3 class="title">Sản phẩm khác</h3>
                </div>
            </div>

            <!-- product -->
            <div class="col-md-2 col-xs-4">
                <div class="product">
                    <div class="product-img">
                        <img src="./img/product02.png" alt="">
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
            </div>
            <!-- /product -->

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
<script>
    $(function () {
        // Input number
        $('.input-number').each(function() {
            var $this = $(this),
                $input = $this.find('input[type="number"]'),
                up = $this.find('.qty-up'),
                down = $this.find('.qty-down');

            down.on('click', function () {
                var value = parseInt($input.val()) - 1;
                value = value < 1 ? 1 : value;
                $input.val(value);
                $input.change();
                updatePriceSlider($this , value)
            })

            up.on('click', function () {
                var value = parseInt($input.val()) + 1;
                value = value > {{$product->qty}} ? {{$product->qty}} : value;
                $input.val(value);
                $input.change();
                updatePriceSlider($this , value)
            })
        });

        function updatePriceSlider(elem , value) {
            if ( elem.hasClass('price-min') ) {
                console.log('min')
                priceSlider.noUiSlider.set([value, null]);
            } else if ( elem.hasClass('price-max')) {
                console.log('max')
                priceSlider.noUiSlider.set([null, value]);
            }
        }

        // Price Slider
        var priceSlider = document.getElementById('price-slider');
        if (priceSlider) {
            noUiSlider.create(priceSlider, {
                start: [1, 999],
                connect: true,
                step: 1,
                range: {
                    'min': 1,
                    'max': 999
                }
            });

            priceSlider.noUiSlider.on('update', function( values, handle ) {
                var value = values[handle];
                handle ? priceInputMax.value = value : priceInputMin.value = value
            });
        }
    })
</script>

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
        $('.add-to-cart-btn').click((e)=>{
            e.preventDefault();
            let product_id = $('.prod_id').val();
            let product_qty = $('.qty-input').val();
            let selected_value = [];
            if($( "input" ).hasClass( "color-radio" )){
                if(!$('.color-radio').is(':checked')){
                    alert('Vui lòng chọn màu sắc!');
                    return;
                }
                let color_radio = $('input[class=color-radio]:checked').val();
                selected_value.push(color_radio);
            }
            $("label .input-select option:selected").each(function()
            {
                // Add $(this).val() to your list
                selected_value.push($(this).val());

            });
            // console.log(selected_value);
            // alert(product_id);
            // alert(product_qty);
            let data = {
                'product_id': product_id,
                'product_qty': product_qty,
                'chosen_attribute': selected_value,
            }// chua phai json format

            $.ajax({
                method: "POST",
                url: '{{route('cart.store')}}',
                contentType: 'application/json; charset=utf-8',
                data: JSON.stringify(data), // đưa về đúng format
                success: (response)=>{
                    if(response.code === 3){
                        // $('#qty-cart').html(response.count);
                        window.location.reload();
                    }

                    alert(response.status);
                },
                error: (jqXHR, textStatus)=> {
                    alert( "Request failed: " + textStatus );
                    // dùng cái dưới nếu xảy ra lỗi
                    // alert( "Request failed: " + jqXHR.responseText );
                }
            })
        });
        // $('.qty-up').click((e)=>{
        //     e.preventDefault();
        //
        //     var inc_val = $('.qty-input').val();
        //     var value = parseInt(inc_val, 10);
        //     value = isNaN(value) ? 0 : value;
        //     if(value < 10)
        //     {
        //         value++;
        //         $('.qty-input').val(value);
        //     }
        // });
        // $('.qty-down').click((e)=>{
        //     e.preventDefault();
        //
        //     var inc_val = $('.qty-input').val();
        //     var value = parseInt(inc_val, 10);
        //     value = isNaN(value) ? 0 : value;
        //     if(value > 1)
        //     {
        //         value--;
        //         $('.qty-input').val(value);
        //     }
        // });
    });
</script>
<!-- /Section -->
@endsection
