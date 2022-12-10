@extends('seller.layouts.app')

@push('javascript')
    <script src="https://cdn.tiny.cloud/1/my8zhyguk47rqiux3lrs487f3mjf3rcp3met27x2qaw266b9/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
{{--    <script src="https://cdn.tiny.cloud/1/4r7wne3vt2vooka291s9beziyj4dij9bxso4ftvmg81k1t6t/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>    --}}
    <script>
        tinymce.init({
            selector: 'textarea',
            plugins: 'anchor autolink charmap codesample emoticons image link lists media searchreplace table visualblocks wordcount checklist mediaembed casechange export formatpainter pageembed linkchecker a11ychecker tinymcespellchecker permanentpen powerpaste advtable advcode editimage tinycomments tableofcontents footnotes mergetags autocorrect',
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
            tinycomments_mode: 'embedded',
            tinycomments_author: 'Author name',
            mergetags_list: [
                { value: 'First.Name', title: 'First Name' },
                { value: 'Email', title: 'Email' },
            ]
        });
    </script>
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
                    <a class="navbar-brand" href="#pablo">Chỉnh sửa sản phẩm</a>

                    <ul class="nav navbar-nav" id="notify-menu">
                        <!-- Messages: style can be found in dropdown.less-->
                        <li class="dropdown messages-menu">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-envelope-o fa-lg"></i>
                                <span class="label label-success label-float">4</span>
                            </a>
                            <ul class="dropdown-menu">
                                <li class="header">You have 4 messages</li>
                                <li>
                                    <!-- inner menu: contains the actual data -->
                                    <ul class="menu">
                                        <li><!-- start message -->
                                            <a href="#" class="lineMessage">
                                                <div class="pull-left">
                                                    <img src="./img/user2-160x160.jpg" class="img-circle"
                                                         alt="User Image">
                                                </div>
                                                <h4>
                                                    Support Team
                                                    <small><i class="fa fa-clock-o"></i> 5 mins</small>
                                                </h4>
                                                <p>Why not buy a new awesome theme?</p>
                                            </a>
                                        </li>
                                        <!-- end message -->
                                        <li>
                                            <a href="#" class="lineMessage">
                                                <div class="pull-left">
                                                    <img src="./img/user3-128x128.jpg" class="img-circle"
                                                         alt="User Image">
                                                </div>
                                                <h4>
                                                    AdminLTE Team
                                                    <small><i class="fa fa-clock-o"></i> 2 hours</small>
                                                </h4>
                                                <p>Why not buy a new awesome theme?</p>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="lineMessage">
                                                <div class="pull-left">
                                                    <img src="./img/user4-128x128.jpg" class="img-circle"
                                                         alt="User Image">
                                                </div>
                                                <h4>
                                                    Developers
                                                    <small><i class="fa fa-clock-o"></i> Today</small>
                                                </h4>
                                                <p>Why not buy a new awesome theme?</p>
                                            </a>
                                        </li>
                                        <li>
                                            <a href="#" class="lineMessage">
                                                <div class="pull-left">
                                                    <img src="./img/user4-128x128.jpg" class="img-circle"
                                                         alt="User Image">
                                                </div>
                                                <h4>
                                                    Developers
                                                    <small><i class="fa fa-clock-o"></i> Today</small>
                                                </h4>
                                                <p>Why not buy a new awesome theme?</p>
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="SeeAll footer"><a href="#">See All Messages</a></li>
                            </ul>
                        </li>
                        <!-- Notifications: style can be found in dropdown.less -->
                        <li class="dropdown notifications-menu">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <i class="fa fa-bell-o fa-lg"></i>
                                <span class="label label-warning">9</span>
                            </a>
                            <ul class="dropdown-menu">
                                <li class="header">You have 10 notifications</li>
                                <li>
                                    <!-- inner menu: contains the actual data -->
                                    <ul class="menu">
                                        <li>
                                            <a href="#" class="lineMessage">
                                                <i class="fa fa-users text-aqua"></i> 5 new members joined today
                                            </a>
                                        </li>
                                    </ul>
                                </li>
                                <li class="SeeAll footer"><a href="#">View all</a></li>
                            </ul>
                        </li>
                        <!-- Tasks: style can be found in dropdown.less -->

                        <!-- User Account: style can be found in dropdown.less -->
                        <!-- Control Sidebar Toggle Button -->
                    </ul>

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
            <div class="card">
                <div class="card-body">
                    <a href="{{route('productSeller.index')}}" class="text-success"><i class="fa fa-solid fa-2x fa-angle-left"></i></a>
                    <h4 class="card-title text-success text-uppercase modal-header" style="padding: 0px"><b>Chỉnh sửa
                            sản phẩm</b></h4>
                    <form novalidate action="{{route('productSeller.update',$product->id)}}" enctype="multipart/form-data"  method="POST">
                        @csrf
                        @method('PUT')
                        {{--Chia ra làm 3 part--}}
                        {{--1. Thông tin chung--}}
                        @include('flash-message')
                        <div class="row justify-content-md-center">
                            <div class="col-md col-sm col-xs">
{{--                                <div class="form-group">--}}
{{--                                    <label><b>Mã sản phẩm</b></label>--}}
{{--                                    <input type="text" class="form-control" required>--}}
{{--                                </div>--}}
                                <div class="form-group">
                                    <label><b>Tên sản phẩm</b></label>
                                    <input name="name" type="text" class="form-control" value="{{$product->name}}" required>
                                </div>
                                <div class="form-group">
                                    <label><b>Loại sản phẩm</b></label>
                                    <select name="category_id" class="form-control">
                                        @foreach($categories as $category)
                                            <option value="{{$category->id}}" {{$category->id == $product->category_id ? 'selected':''}}>
                                                {{$category->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="meta_title">Tiêu đề hiển thị</label>
                                    <input type="text" class="form-control" id="meta_title" name="meta_title" placeholder="Enter Meta Title" value="{{$product->meta_title}}" maxlength="50" >
                                </div>
                                <div class="form-group">
                                    <label for="meta_title">Số lượng</label>
                                    <input type="text" class="form-control" id="meta_title" name="qty" placeholder="Enter Meta Title" value="{{$product->qty}}" maxlength="9" >
                                </div>
                                <div class="form-group">
                                    <label for="status">Trạng thái</label>
                                    <input type="checkbox" name="status" {{$product->status === 1 ? 'checked':''}}>

                                    <label for="trending">Xu hướng</label>
                                    <input type="checkbox" name="trending" {{$product->trending === 1 ? 'checked':''}}>
                                </div>
                            </div>
                            <div style="border-left: 1px solid rgb(114, 114, 114); height: 310px;">
                            </div>
                            <div class="col-md col-sm col-xs">

                                <div class="form-group">
                                    <label class="form-label"><b>Giá bán ban đầu</b></label>
                                    <input name="original_price" type="number" class="form-control" value="{{$product->original_price}}" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label"><b>Giá bán khi giảm</b></label>
                                    <input name="selling_price" type="number" class="form-control" value="{{$product->selling_price}}" required>
                                </div>
                                <div class="form-group">
                                    <label><b>Thương hiệu</b></label>
                                    <select name="brand" class="form-control">
                                        @foreach($brands as $brand)
                                            <option value="{{$brand->name}}" {{$brand->name == $product->brand ? 'selected':''}}>
                                                {{$brand->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="meta_keywords">Từ khóa tìm kiếm (vd: áo đẹp, giày xanh,...)</label>
                                    <input type="text" class="form-control" id="meta_keywords" name="meta_keywords" placeholder="Enter Meta Keywords" value="{{$product->meta_keywords}}" />
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            {{--Thêm cái button show hide here--}}
                            <label><b>Màu sắc (Nếu bạn không chọn, mặc định sẽ là màu đen)</b></label>
                            <div class="row">
                                @forelse($colors as $colorItem)
                                    <div class="col-md-3">
                                        <div class="p-2 border mb-3">
                                            Màu: <input type="checkbox" name="colors[{{ $colorItem->id }}]" value="{{ $colorItem->id }}"/>
                                            {{ $colorItem->name }}<br>
                                            SL: <input type="number" name="colorquantity[{{ $colorItem->id }}]" style="border: 1px solid; width: 70px;"/>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-md-12">
                                        <p>Không có màu nào.</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                        {{--Bảng CRUD product_color--}}
                        @if(count($product->productColors) > 0)
                        <div class="table-responsive">
                            <div id="check-error"></div>
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                        <th>Tên mã màu</th>
                                        <th>Số lượng</th>
                                        <th>Hành động</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($product->productColors as $productColor)
                                    <tr class="prod-color-tr">
                                        <td>
                                            @if($productColor->color)
                                                {{$productColor->color->name}}
                                            @else
                                                Không tìm thấy màu nào.
                                            @endif

                                        </td>
                                        <td>{{ $productColor->color->name }}</td>
                                        <td>
                                            <div class="input-group mb-3" style="width: 150px;">
                                                <input  type="text" value="{{ $productColor->qty }}" class="productColorQuantity form-control form-control=sm"/>
                                                <button type="button" value="{{ $productColor->id }}" class="updateProductColorBtn btn btn-primary btn-sm text-white">Sửa</button>
                                            </div>
                                        </td>
                                        <td>
                                            <button type="button" value="{{ $productColor->id }}" class="deleteProductColorBtn btn btn-danger btn-sm text-white">Xóa</button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endif
                        {{--Fix chỗ này dùm cho giao diện đẹp--}}
                        {{--2. Mô tả chi tiết--}}
                        <div class="mb-3">
                            <label class="form-label"><b>Hình ảnh</b></label>
                            <input name="image[]" id="file-upload-button" type="file" accept="image/*" class="form-control"
                                   required multiple>
                        </div>
                        <div>
                            @if($product->productImages)
                                <div class="row">
                                    @foreach($product->productImages as $image)
                                        <div class="col-md-2">
                                            <img src="{{url($image->image)}}" alt='Img'
                                                 width="80px" height="80px" class="me-4"/>
                                            <a href="{{route('productSellerImageDel',$image->id)}}" class="d-block text-danger">Xóa</a>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <h5>Không có ảnh</h5>
                            @endif
                        </div>

                        <div class="form-group">
                            <label><b>Mô tả chi tiết sản phẩm</b></label>
                            <textarea class="form-control" name="description">{{$product->description}}</textarea>
                        </div>

                        <div class="modal-footer justify-content-md-start">
                            <input type="submit" class="btn btn-success" value="Lưu lại">
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <script type="text/javascript">
        $(document).ready(function () {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $(document).on('click', '.updateProductColorBtn', function () {
                var product_id = {{$product->id}};
                var prod_color_id = $(this).val();
                var qty_color = $(this).closest('.prod-color-tr').find('.productColorQuantity').val();
                // alert(prod_color_id);

                if(qty_color <= 0){
                    alert("Số lượng không được để trống");
                    return false;
                }else if(!$.isNumeric(qty_color)){
                    alert("Số lượng không đúng định dạng");
                    return false;
                }

                var data = {
                    'product_id': product_id,
                    'prod_color_id': prod_color_id,
                    'qty': qty_color
                }// chua phai json format

                var url = "{{route('productSellerColorEdit', ':prod_color_id')}}";
                url = url.replace(':prod_color_id', prod_color_id);
                {{--    "{{ route('product.index') }}"+"/product-color/"+prod_color_id--}}
                $.ajax({
                    type: "POST",
                    url: url,
                    contentType: 'application/json; charset=utf-8',
                    data: JSON.stringify(data), // đưa về đúng format
                    processData: false,
                    success: function (response) {
                        // alert("Số lượng màu này của sản phẩm đã đươc cập nhật!");
                        // console.log('Đã xóa');
                        if(response.status === 200){
                            html = `<div class="alert alert-success alert-block">`;
                            html +=  `<span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>`;
                            html += `<strong>`+response.message+`</strong></div>`;
                            $('#check-error').html(html);
                        }else{
                            html = `<div class="alert alert-danger alert-block">`;
                            html +=  `<span class="closebtn" onclick="this.parentElement.style.display='none';">&times;</span>`;
                            html += `<strong>`+'Đã có lỗi xảy ra. Vui lòng thử lại.'+`</strong></div>`;
                            $('#check-error').html(html);
                        }
                        var fade_out = function() {
                            $("#check-error").html('');

                        };
                        setTimeout(fade_out, 10000);

                    },
                    error: function (response) {
                        console.log('Error:', response);
                    }
                })
            });

            $(document).on('click', '.deleteProductColorBtn', function () {
                var prod_color_id = $(this).val();
                var thisClick = $(this);
                var result = confirm("Bạn thật sự muốn xóa?");
                if (!result) {
                    return false;
                }
                var url = "{{route('productSellerColorDel', ':prod_color_id')}} ";
                url = url.replace(':prod_color_id', prod_color_id);
                {{--"{{ route('product.index') }}"+"/product-color/"+prod_color_id+"/delete"--}}

                $.ajax({
                    type: "GET",
                    url: url,
                    success: function (response) {
                        // alert(response.message);
                        thisClick.closest('.prod-color-tr').remove();
                    },error: function (response) {
                        console.log('Error:', response);
                    }
                })
            });
        })
    </script>
@endsection
