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
                        <li><div id="slick-nav-1" class="products-slick-nav"></div></li>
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
                                @forelse($product_arrivals as $product)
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
                                            <h3 class="product-name"><a href="{{url('/category/'.$product->category->slug.'/'.$product->id)}}">{{$product->name}}</a></h3>

                                            <div class="product-rating">
                                                @for($i = 1; $i <= number_format($product->average_star); $i++)
                                                    <i class="fa fa-star"></i>
                                                @endfor
                                                @for($j = number_format($product->average_star) + 1; $j <= 5; $j++)
                                                    <i class="fa fa-star-o"></i>
                                                @endfor
                                            </div>
                                            <div class="product-btns">
                                                <h4 class="product-price">{{number_format($product->selling_price, 0, '', '.')}}đ <br>
                                                    <del class="product-old-price">{{number_format($product->original_price, 0, '', '.')}}đ</del>
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                     <!-- /product -->
                                @empty
                                    <p class="product text-center" style="padding: 10px; background-color:rgb(221, 3, 87); border-radius: 20px; color: white;"><b>Không có sản phẩm nào</b></div>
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
    </div>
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
                                            @if ($product->created_at >= date('Y-m-d', strtotime(config('app.new_arrival'))) )
                                                <div class="product-label">
                                                    <span class="new">NEW</span>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="product-body">
                                            <p class="product-category">{{$product->category->name}}</p>
                                            <h3 class="product-name"><a href="{{url('/category/'.$product->category->slug.'/'.$product->id)}}">{{$product->name}}</a></h3>

                                            <div class="product-rating">
                                                @for($i = 1; $i <= number_format($product->average_star); $i++)
                                                    <i class="fa fa-star"></i>
                                                @endfor
                                                @for($j = number_format($product->average_star) + 1; $j <= 5; $j++)
                                                    <i class="fa fa-star-o"></i>
                                                @endfor
                                            </div>
                                            <div class="product-btns">
                                                <h4 class="product-price">{{number_format($product->selling_price, 0, '', '.')}}đ <br>
                                                    <del class="product-old-price">{{number_format($product->original_price, 0, '', '.')}}đ</del>
                                                </h4>
                                            </div>
                                        </div>
{{--                                        <div class="add-to-cart">--}}
{{--                                            <button class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> Add to cart</button>--}}
{{--                                        </div>--}}
                                    </div>T
                                    <!-- /product -->
                                @empty
                                <p class="product text-center" style="padding: 10px; background-color:rgb(221, 94, 3); border-radius: 20px; color: white;"><b>Không có sản phẩm nào</b></div>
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
                        <a href="{{route('getByCategory',$category->id)}}" class="cta-btn">Shop now <i class="fa fa-arrow-circle-right"></i></a>
                    </div>
                </div>
            </div>
            <!-- /shop -->
        @empty
            <!-- shop -->
            <div class="col-md-4 col-xs-4">
            </div>
            <div class="col-md-4 col-xs-4">
                <div class="shop">
                    
                    <p class="product text-center" style="padding: 10px; background-color:rgb(121, 53, 142); border-radius: 20px; color: white;"><b>Không có loại sản phẩm nào cả.</b></div>
                </div>
            </div>
            <!-- /shop -->
            <div class="col-md-4 col-xs-4">
            </div>
        @endforelse

        </div>
        <!-- /row -->
    </div>
    <!-- /container -->
</div>
<!-- /SECTION -->
<div id="hot-deal1" class="section">
    <!-- container -->
    <div class="container" style="height: 17em;">
    </div>
    <!-- /container -->
</div>
<!-- SECTION Gợi ý hôm nay -->
<div class="section">
    <!-- container  -->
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
            <div id="product-more">
                <!-- Ajax here -->
            </div>
            <!-- /Products tab & slick -->
        </div>
        <!-- /row -->

        <div class="col-md-12">
            <div class="">
{{--                <a type="button" class="primary-btn cta-btn" href="#">Xem thêm</a>--}}
                <button class="primary-btn cta-btn" id="load-more" data-paginate="2">Xem thêm</button>
                <div class="col-md-5"></div>
                <div class="col-md-2"><p class="product text-center" style="padding: 7px; background-color:#ff6348; border-radius: 20px; color: white; font-size: 18px;"><b>Hết sản phẩm</b></div></div>
                <div class="col-md-5"></div>
                
            </div>
        </div>
    </div>
    <!-- /container -->
</div>

<div class="chat-screen">
    <div class="chat-header">
        <div class="chat-header-title">
            Bạn cần giúp đỡ gì?
        </div>
        <div class="chat-header-option">
            <span class="dropdown custom-dropdown">
                <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg>
                </a>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuLink1" style="will-change: transform;">
                    <a class="dropdown-item end-chat" href="javascript:void(0);">
                        <i class="fa fa-comments-o" aria-hidden="true"></i>
                        &nbsp;&nbsp;Đi đến tin nhắn
                    </a>
                </div>
            </span>
        </div>
    </div>
{{--    <div class="chat-body" style="overflow: scroll;">--}}
{{--        <div class="chat-start">27/12/2022, 8:27 PM</div>--}}
{{--        <div class="chat-bubble you">Welcome to our site, if you need help simply reply to this message</div>--}}
{{--        <a href="#" class="bot-button" style="text-decoration: none;">--}}
{{--            <p class="option-chatbox">option 1</p>--}}
{{--        </a>--}}
{{--        <a href="#" class="bot-button" style="text-decoration: none;">--}}
{{--            <p class="option-chatbox">option 2</p>--}}
{{--        </a>--}}
{{--        <div class="chat-bubble me">Hi, I am back. Welcome to our site, if you need help simply reply to this message</div>--}}

{{--        <div class="chat-bubble you">Welcome to our site, if you need help simply reply to this message</div>--}}
{{--        <a href="#" class="bot-button" style="text-decoration: none;">--}}
{{--            <p class="option-chatbox">option 1</p>--}}
{{--        </a>--}}
{{--        <a href="#" class="bot-button" style="text-decoration: none;">--}}
{{--            <p class="option-chatbox">option 2</p>--}}
{{--        </a>--}}
{{--        <div class="chat-bubble me">Hi, I am back. Welcome to our site, if you need help simply reply to this message</div>--}}
{{--        <div class="chat-bubble you">--}}
{{--            <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin: auto;display: block;shape-rendering: auto;width: 43px;height: 20px;" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid">--}}
{{--                <circle cx="0" cy="44.1678" r="15" fill="#ffffff">--}}
{{--                    <animate attributeName="cy" calcMode="spline" keySplines="0 0.5 0.5 1;0.5 0 1 0.5;0.5 0.5 0.5 0.5" repeatCount="indefinite" values="57.5;42.5;57.5;57.5" keyTimes="0;0.3;0.6;1" dur="1s" begin="-0.6s"></animate>--}}
{{--                </circle> <circle cx="45" cy="43.0965" r="15" fill="#ffffff">--}}
{{--                <animate attributeName="cy" calcMode="spline" keySplines="0 0.5 0.5 1;0.5 0 1 0.5;0.5 0.5 0.5 0.5" repeatCount="indefinite" values="57.5;42.5;57.5;57.5" keyTimes="0;0.3;0.6;1" dur="1s" begin="-0.39999999999999997s"></animate>--}}
{{--            </circle> <circle cx="90" cy="52.0442" r="15" fill="#ffffff">--}}
{{--                <animate attributeName="cy" calcMode="spline" keySplines="0 0.5 0.5 1;0.5 0 1 0.5;0.5 0.5 0.5 0.5" repeatCount="indefinite" values="57.5;42.5;57.5;57.5" keyTimes="0;0.3;0.6;1" dur="1s" begin="-0.19999999999999998s"></animate>--}}
{{--            </circle></svg>--}}
{{--        </div>--}}

{{--    </div>--}}
{{--    <div class="chat-input">--}}
{{--        <input class="chat-input-border" type="text" placeholder="Nhập tin nhắn...">--}}
{{--        <div class="input-action-icon">--}}
{{--            <!-- <a>--}}
{{--            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-paperclip"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"></path></svg></a> -->--}}
{{--            <a><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-send"><line x1="22" y1="2" x2="11" y2="13"></line><polygon points="22 2 15 22 11 13 2 9 22 2"></polygon></svg></a>--}}
{{--        </div>--}}
{{--    </div>--}}
{{--    <div class="chat-session-end hide">--}}
{{--        <h5>This chat session has ended</h5>--}}
{{--        <p>Thank you for chatting with us, If you can take a minute and rate this chat:</p>--}}
{{--        <!-- <div class="rate-me">--}}
{{--            <div class="rate-bubble great">--}}
{{--                <span><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-thumbs-up"><path d="M14 9V5a3 3 0 0 0-3-3l-4 9v11h11.28a2 2 0 0 0 2-1.7l1.38-9a2 2 0 0 0-2-2.3zM7 22H4a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h3"></path></svg></span>--}}
{{--                Great--}}
{{--            </div>--}}
{{--            <div class="rate-bubble bad">--}}
{{--                <span><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-thumbs-down"><path d="M10 15v4a3 3 0 0 0 3 3l4-9V2H5.72a2 2 0 0 0-2 1.7l-1.38 9a2 2 0 0 0 2 2.3zm7-13h2.67A2.31 2.31 0 0 1 22 4v7a2.31 2.31 0 0 1-2.33 2H17"></path></svg></span>--}}
{{--                Bad--}}
{{--            </div>--}}
{{--        </div>--}}
{{--        <a class="transcript-chat">Need a Transcript?</a>--}}
{{--        <div class="powered-by">Powered by css3transition</div> -->--}}
{{--    </div>--}}
</div>
{{--<div class="chat-bot-icon">--}}
{{--    <img src="img/we-are-here.svg"/>--}}
{{--    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-message-square animate"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>--}}
{{--    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x "><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>--}}
{{--</div>--}}

<script type="text/javascript">
    var paginate = 1;
    loadMoreData(paginate);

    // khi click load more
    $('#load-more').click(function() {
        var page = $(this).data('paginate');
        loadMoreData(page);
        $(this).data('paginate', page+1); // tăng thêm 1 vào data-paginate
    });
    // run function when user click load more button
    function loadMoreData(paginate) {
        $.ajax({
            url: '?page=' + paginate,
            type: 'get',
            datatype: 'html',
            beforeSend: function() {
                $('#load-more').text('Đang tải...');
            }
        })
            .done(function(response) {
                if(response.count_data === 0) {
                    $('.invisible').removeClass('invisible');
                    $('#load-more').hide();
                    return;
                } else {
                    $('#load-more').text('Xem thêm...');
                    $('#product-more').append(response.data);
                }
            })
            .fail(function(jqXHR, ajaxOptions, thrownError) {
                alert('Something went wrong.');
            });
    }
    // $(document).ready(function () {
	// 			//Toggle fullscreen
	// 			//Đóng mở chat
	// 			$(".chat-bot-icon").click(function (e) {
	// 				$(this).children('img').toggleClass('hide');
	// 				$(this).children('svg').toggleClass('animate');
	// 				$('.chat-screen').toggleClass('show-chat');
	// 			});
	// 			//
	// 			// $('.chat-mail button').click(function () {
	// 			//     $('.chat-mail').addClass('hide');
	// 			//     $('.chat-body').removeClass('hide');
	// 			//     $('.chat-input').removeClass('hide');
	// 			//     $('.chat-header-option').removeClass('hide');
	// 			// });
	// 			$('.end-chat').click(function () {
	// 				$('.chat-body').addClass('hide');
	// 				$('.chat-input').addClass('hide');
	// 				$('.chat-session-end').removeClass('hide');
	// 				$('.chat-header-option').addClass('hide');
	// 			});
	// });
</script>

@endsection
