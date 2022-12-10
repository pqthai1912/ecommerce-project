@extends('admin.layouts.app')

@push('styles')
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,700" rel="stylesheet">
    <link href="{{ asset('css/showProduct.css') }}" rel="stylesheet" />
@endpush

@push('javascript')
        <script src="//code.jquery.com/jquery-1.11.1.min.js"></script>
@endpush

@section('content')
<div class="main-panel" id="main-panel">
  <div class="panel-header panel-header-sm">
  </div>

    <div class="content">
        <div class="card">
        <a href="{{route('product.index')}}" class="text-success "><i class="fa fa-solid fa-2x fa-angle-left mb-3"></i></a>

        <div class="container-fluid ">
            <div class="wrapper row">
                <div class="preview col-md-6">

                        <div class="preview-pic tab-content" >
                            @if($product->productImages)
                                @forelse($product->productImages as $image)
                                    @if(($loop->index) == 0)
                                        <div class="tab-pane active" id="pic-1"><img src="{{url($image->image)}}" alt="Img" height="100%"/></div>
                                    @else
                                        <div class="tab-pane" id="pic-{{ ($loop->index)+1 }}"><img src="{{url($image->image)}}" alt="Img" height="100%"/></div>
                                    @endif
                                @empty
                                    <div class="tab-pane active" id="pic-1"><img src="{{ url('/img/giftbox.png') }}" alt="Img" height="100%"/></div>
                                @endforelse
                            @else
                                <div class="tab-pane active" id="pic-1"><img src="{{ url('/img/giftbox.png') }}" alt="Img" height="100%"/></div>
                            @endif
                        </div>
                        <ul class="preview-thumbnail nav nav-tabs">
                            @if($product->productImages)
                                @forelse($product->productImages as $image)
                                    @if(($loop->index) == 0)
                                        <li class="active"><a data-target="#pic-1" data-toggle="tab"><img src="{{url($image->image)}}" alt="Img" /></a></li>
                                    @else
                                        <li><a data-target="#pic-{{ ($loop->index)+1 }}" data-toggle="tab"><img src="{{url($image->image)}}" alt="Img"/></a></li>
                                    @endif
                                @empty
                                    <li class="active"><a data-target="#pic-1" data-toggle="tab"><img src="{{ url('/img/giftbox.png') }}" alt="Img" /></a></li>
                                @endforelse
                            @else
                                <li class="active"><a data-target="#pic-1" data-toggle="tab"><img src="{{ url('/img/giftbox.png') }}" alt="Img" /></a></li>
                            @endif
                        </ul>

                </div>
                <div class="details col-md-6">
                    <h3 class="product-title">{{$product->name}}</h3>
{{--                    <div class="rating">--}}
{{--                        <div class="stars">--}}
{{--                            <span class="fa fa-star checked"></span>--}}
{{--                            <span class="fa fa-star checked"></span>--}}
{{--                            <span class="fa fa-star checked"></span>--}}
{{--                            <span class="fa fa-star"></span>--}}
{{--                            <span class="fa fa-star"></span>--}}
{{--                        </div>--}}
{{--                        <span class="review-no">41 reviews</span>--}}
{{--                    </div>--}}
{{--                    <p class="product-description">Suspendisse quos? Tempus cras iure temporibus? Eu laudantium cubilia sem sem! Repudiandae et! Massa senectus enim minim sociosqu delectus posuere.</p>--}}
                    <a href="#" class="text-danger">{{$product->category->name}} </a>
                    <h4 class="price">Giá bán: <span>{{$product->selling_price}} VNĐ</span></h4>
                    <h5 class="price">Giá gốc: {{$product->original_price}} VNĐ</h5>
{{--                    <p class="vote"><strong>91%</strong> of buyers enjoyed this product! <strong>(87 votes)</strong></p>--}}
{{--                    <h5 class="sizes">sizes:--}}
{{--                        <span class="size" data-toggle="tooltip" title="small">s</span>--}}
{{--                        <span class="size" data-toggle="tooltip" title="medium">m</span>--}}
{{--                        <span class="size" data-toggle="tooltip" title="large">l</span>--}}
{{--                        <span class="size" data-toggle="tooltip" title="xtra large">xl</span>--}}
{{--                    </h5>--}}
                    <p>Số lượng sản phẩm: {{$product->qty}}</p>
                    <h5 class="colors">Màu sắc:
{{--                        <span class="color orange not-available" data-toggle="tooltip" title="Not In store"></span>--}}
                        @forelse($product->productColors as $productColor)
                            <span class="color" style="background: {{$productColor->color->code}};"></span>
                        @empty
                            <span class="color" style="background: #111;"></span>

                        @endforelse
                    </h5>
                    <div>
                        <a href="{{route('product.index')}}/{{$product->id}}/edit" class="add-to-cart btn btn-primary" type="button">Edit</a>
{{--                        <a class="like btn btn-danger" type="button"><span class="fa fa-trash"></span></a>--}}
                    </div>
                </div>
                <div class="d-block">
                    <h2>Thông tin chi tiết sản phẩm</h2>
                    <p>Thương hiệu: {{$product->brand}}</p>
                    {!! $product->description !!}

                    {{--Từ khóa tìm kiếm--}}
                    <a class="text-primary" href="#">#{{$product->meta_keywords}}</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
