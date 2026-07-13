@extends('layouts.admin')
@section('content')
<style>
    .container {
        max-width: 700px;
        margin: 0 auto;
        padding: 20px;
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    h2 {
        text-align: center;
        color: #4c68d7;
        font-weight: bold;
        margin-bottom: 30px;
    }

    .form-group label {
        color: #4c68d7;
        font-weight: bold;
    }

    .profile-image {
        text-align: center;
        margin-bottom: 20px;
    }

    .profile-image img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #4c68d7;
    }

    .profile-image input[type="file"] {
        display: none;
    }

    .profile-image label {
        color: #4c68d7;
        font-weight: bold;
        cursor: pointer;
    }

    .btn-primary {
        background-color: #4c68d7;
        border-color: #4c68d7;
        transition: background-color 0.3s;
    }

    .btn-primary:hover {
        background-color: #325ac8;
        border-color: #325ac8;
    }

    .avatar-upload {
        position: relative;
        max-width: 205px;
        margin: 0px auto 50px;
    }

    .avatar-upload .avatar-edit {
        position: absolute;
        right: 12px;
        z-index: 1;
        top: 10px;
    }

    .avatar-upload .avatar-edit input {
        display: none;
    }

    .avatar-upload .avatar-edit input+label {
        display: inline-block;
        width: 34px;
        height: 34px;
        margin-bottom: 0;
        border-radius: 100%;
        background: #FFFFFF;
        border: 1px solid transparent;
        box-shadow: 0px 2px 4px 0px rgba(0, 0, 0, 0.12);
        cursor: pointer;
        font-weight: normal;
        transition: all 0.2s ease-in-out;
    }

    .avatar-upload .avatar-edit input+label:hover {
        background: #f1f1f1;
        border-color: #d6d6d6;
    }

    .avatar-upload .avatar-edit input+label:after {
        content: "\f044" !important;
        font-family: "Font Awesome 5 Free";
        color: #757575;
        position: absolute;
        top: 10px;
        left: 0;
        right: 0;
        text-align: center;
        margin: auto;
    }

    .avatar-upload .avatar-preview {
        width: 192px;
        height: 192px;
        position: relative;
        border-radius: 100%;
        border: 6px solid #F8F8F8;
        box-shadow: 0px 2px 4px 0px rgba(0, 0, 0, 0.1);
    }

    .avatar-upload .avatar-preview>div {
        width: 100%;
        height: 100%;
        border-radius: 100%;
        background-size: cover;
        background-repeat: no-repeat;
        background-position: center;
    }

    .image-container {
        height: 200px;
        /* Set the height */
        width: 400px;
        /* Set the width */
        overflow: hidden;
        /* Hide any content that overflows the container */
        border: 1px solid #ccc;
        margin-top: 30px;
        /* Optional: Add a border */
    }

    .image-container img {
        width: 100%;
        /* Make the image fill the container width */
        height: 100%;
        /* Maintain aspect ratio */
        display: block;
        /* Ensure the image behaves as a block element */
    }
</style>
<!-- Main Content -->
@if ($errors->any())
<ul class="error-list">
    @foreach ($errors->all() as $error)
    <li>{{ $error }}</li>
    @endforeach
</ul>
@endif
<div class="container">
    <h2>{{ $profile->name }}</h2>
    <form action="{{ route('profileSave') }}" onsubmit="return validateInput()" method="post" enctype="multipart/form-data">
        @csrf
        @if (isset($profile))
        <input type="hidden" name="id" value="{{ $profile->id }}" />
        @endif
        <div class="form-row">
            <div class="form-group avatar-upload">
                <div class="avatar-edit">
                    <input type="file" id="imageUpload" accept=".png, .jpg, .jpeg" name="profileImage">
                    <label for="imageUpload"></label>
                </div>
                <div class="avatar-preview">
                    <div id="imagePreview" style="background-image: url({{ asset('Profile/'.$profile->avatar)}});">
                    </div>
                </div>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-8">
                <label for="profile_heading">Home Page Image</label> <br>
                <input type="file" id="homepage_image" accept=".png, .jpg, .jpeg" name="homepage">
                <br>
                @if (isset($profile->homepage_image))
                <div class="image-container">
                    <img src="{{asset('HomePage/'.$profile->homepage_image)}}" alt="">
                </div>
                @endif
            </div>
        </div>
        @if (Auth::user()->type == 'seller')
        <div class="form-row">
            <div class="form-group col-md-8">
                <label for="profile_heading">Profile Heading</label>
                <input type="text" class="form-control" id="profile_heading" name="profile_heading" required @if (isset($profile->profile_heading)) value="{{ $profile->profile_heading }}" @else value="{{ old('profile_heading') }}" @endif>
                @if ($errors->has('profile_heading'))
                <div class="error text-danger">{{ $errors->first('profile_heading') }}</div>
                @endif
            </div>
        </div>
        <div class="form-row">
            <div class="form-group col-md-12">
                <label for="profile_text">Profile Text</label>
                <textarea name="profile_text" id="profile_text" class="form-control" rows="3" cols="5">@if(isset($profile->profile_text)){{ $profile->profile_text }} @endif</textarea>
                @if ($errors->has('profile_text'))
                <div class="error text-danger">{{ $errors->first('profile_text') }}</div>
                @endif
            </div>
        </div>
        @endif

        <button type="submit" class="btn btn-primary btn-block">Save</button>
    </form>
</div>
</div>



<script src="{{ asset('assets/js/app.min.js') }}"></script>
<script>
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#imagePreview').css('background-image', 'url(' + e.target.result + ')');
                $('#imagePreview').hide();
                $('#imagePreview').fadeIn(650);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
    $("#imageUpload").change(function() {
        readURL(this);
    });
</script>
@endsection