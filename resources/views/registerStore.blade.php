<html lang="en">
<head>
    <title>Simple Form with image upload preview using PHP and Mysql</title>
    <script src="http://ajax.googleapis.com/ajax/libs/jquery/1.9.1/jquery.js"></script>
</head>
<body>
{{--Them bootstrap de chay cai nay--}}
@include('flash-message')
{{--ĐỪNG DÙNG CHUNG HEADER CÁI KIA, Xau lam NHA!!!!--}}

<form action="{{route('sellerFormAdd')}}" method="post" enctype="multipart/form-data">

    @csrf

    <lable align="right">Họ tên đầy đủ:</lable>
    <input type="text" name="name" value="{{ old('name') }}" /><br>
    <lable align="right">Email:</lable>
    <input type="text" name="email" value="{{$user->email}}" readonly/><br>
    <lable align="right">CMND/CCCD:</lable>
    <input inputmode="numeric" oninput="this.value = this.value.replace(/\D+/g, '')" name="identity_card"  maxlength="12" value="{{ old('identity_card') }}"/><br>
    <lable align="right">Số điện thoại:</lable>
    <input inputmode="numeric" oninput="this.value = this.value.replace(/\D+/g, '')"  name="phone" maxlength="10" value="{{ old('identity_card') }}"/><br>
    <lable align="right">Tên cửa hàng</lable>
    <input type="text" name="store_name"  value="{{ old('identity_card') }}"/><br>
    <lable align="right">Địa chỉ cửa hàng</lable>
    <input type="text" name="address"  value="{{ old('identity_card') }}"/><br>
    <lable align="right">Logo cửa hàng:</lable> <br>
    <input type="file" name="logo" id="profile-img"  accept="image/*"/><br>
    {{--    Show ảnh--}}
    <img src="" id="profile-img-tag" width="100px" />
    <br>
    <input type="submit" name="register" value="submit" />

</form>
<script type="text/javascript">
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function (e) {
                $('#profile-img-tag').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    $("#profile-img").change(function(){
        readURL(this);
    });
</script>
</body>
</html>
