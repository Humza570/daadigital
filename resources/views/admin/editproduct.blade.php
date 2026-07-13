@extends('layouts.admin')
@section('content')
<style>
    .modal-backdrop {
        display: none;
    }

    .box {
        padding: 15px;
        background-color: #fafafa;
        color: #666666;
        margin-bottom: 20px;
        border-radius: 4px;
        border: 1px solid #e1e8ed;
    }

    .form-row {
        margin-bottom: 10px;
    }

    .error {
        color: red;
    }

    .preview-image {
        max-width: 200px;
        max-height: 200px;
        margin-right: 10px;
        margin-bottom: 10px;
    }

    p {
        margin-bottom: 0 !important;
    }

    .upload__inputfile {
        width: 0.1px;
        height: 0.1px;
        opacity: 0;
        overflow: hidden;
        position: absolute;
        z-index: -1;
    }

    .upload__btn {
        display: inline-block;
        font-weight: 600;
        color: #fff;
        text-align: center;
        min-width: 116px;
        padding: 5px;
        transition: all 0.3s ease;
        cursor: pointer;
        border: 2px solid;
        background-color: #4045ba;
        border-color: #4045ba;
        border-radius: 10px;
        line-height: 26px;
        font-size: 14px;
    }

    .upload__btn:hover {
        background-color: unset;
        color: #4045ba;
        transition: all 0.3s ease;
    }

    .upload__img-wrap {
        display: flex;
        flex-wrap: wrap;
        margin: 20px auto;
    }

    .upload__img-box {
        width: 200px;
        padding: 0 10px;
        margin-bottom: 12px;
    }

    .upload__img-close {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background-color: rgba(0, 0, 0, 0.5);
        position: absolute;
        top: 10px;
        right: 10px;
        text-align: center;
        line-height: 24px;
        z-index: 1;
        cursor: pointer;
    }

    .upload__btn-box label {
        margin-bottom: 0 !important;
    }

    .upload__img-close:after {
        content: "✖";
        font-size: 14px;
        color: white;
    }

    .img-bg {
        background-repeat: no-repeat;
        background-position: center;
        background-size: cover;
        position: relative;
        padding-bottom: 100%;
    }

    .license-pricing {
        display: -webkit-flex;
        display: -ms-flexbox;
        display: flex;
        font-size: 13px;
    }

    .license-pricing>label {
        margin-top: 45px;
        padding-left: 12px;
        width: 20%;
    }

    .license-pricing__calculator {
        -webkit-flex: 3;
        -ms-flex: 3;
        flex: 3;
        padding: 20px 0;
        overflow: auto;
    }

    .license-pricing__formula {
        padding-top: 2px;
        overflow: hidden;
    }

    .license-pricing__formula-block {
        float: left;
        width: auto;
        line-height: 32px;
        text-align: center;
        margin: 0 4px;
        color: #999999;
    }

    .license-pricing__formula-block {
        float: left;
        width: auto;
        line-height: 32px;
        text-align: center;
        margin: 0 4px;
        color: #999999;
    }

    .h-m0 {
        margin: 0px !important;
    }

    .license-pricing__price-field {
        width: 65px;
        margin-left: 4px;
    }

    .f-input {
        font-size: 13px;
        font-weight: normal;
        outline: 0;
        height: 30px;
        line-height: 1;
        border-radius: 4px;
        color: gray;
        background: white;
        border: 1px solid #bababa;
        padding: 5px 8px;
    }

    .final-price {
        font-size: 1.25em;
    }

    .flex-container {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        /* Adjust gap as needed for margin */
    }

    .flex-item {
        display: flex;
        align-items: center;
        flex-basis: calc(33.333% - 10px);
        /* 3 items per row */
    }

    .flex-item input[type="checkbox"] {
        margin-right: 5px;
    }

    #overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 9999;
        display: flex;
        justify-content: center;
        align-items: center;
        color: white;
    }

    .progress {
        width: 300px;
        background-color: #ccc;
        border-radius: 5px;
        margin-top: 10px;
    }

    .progress-bar {
        width: 0%;
        height: 20px;
        background-color: #4caf50;
        text-align: center;
        color: white;
        border-radius: 5px;
    }
</style>
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/css/select2.min.css" rel="stylesheet" />
<div class="container-fluid">

    <div class="row">
        <form class="horizontal-form upload-form item-form disable-on-submit" action="{{route('saveProduct')}}" method="post" enctype="multipart/form-data" id="upload-form">
            @csrf
            <input type="hidden" id="productid" name="product_id" value="{{$product->id}}">
            <div class="card">
                <div class="card-header">
                    <h4>Edit Product</h4>
                </div>
                <div class="card-body">
                    <div class="box">
                        <div class="row">
                            <h4 class="w-100 px-3">Category &amp; Attributes</h4>
                            <div class="form-group col-md-4">
                                <label for="category_id" class="text-right control-label col-form-label">Category</label>
                                <select name="category_id" id="category_id" class="form-control">
                                    <option value="">Select Category</option>
                                    @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @if($product->category_id ==$category->id ) selected @endif>{{ $category->category_name }}</option>
                                    @endforeach
                                </select>
                                <span class="error text-danger error-category"></span>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="sub_category_id" class="text-right control-label col-form-label">Sub
                                    Category</label>
                                <select name="sub_category_id" id="sub_category_id" class="form-control">
                                    @foreach ($subcategories as $subcategory)
                                    <option value="{{ $subcategory->id }}" @if($product->sub_category_id ==$subcategory->id ) selected @endif>{{ $subcategory->subcategory_name }}</option>
                                    @endforeach
                                </select>
                                <span class="error text-danger error-sub-category"></span>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="child_sub_category_id" class="text-right control-label col-form-label">Child Sub
                                    Category</label>
                                <select name="child_sub_category_id" id="child_sub_category_id" class="form-control">
                                    @foreach ($childsubcategories as $childsubcategory)
                                    <option value="{{ $childsubcategory->id }}" @if($product->child_sub_category_id ==$childsubcategory->id ) selected @endif>{{ $childsubcategory->child_subcategory_name }}</option>
                                    @endforeach
                                </select>
                                <span class="error text-danger error-child-sub-category"></span>
                            </div>
                        </div>
                        @php
                        $selected_subcategories = unserialize($product->download_subcategories);
                        $attributes=unserialize($product->download_subcategories);
                        if (!is_array($selected_subcategories)) {
                        $selected_subcategories = [];
                        $attributes=[];
                        }

                        @endphp

                        <div class="row" id="game_cat" style="display:none; margin-left: 40px; margin-bottom: 30px;">
                            <h4>Product Sub Category:</h4>
                            <div class="flex-container">
                                <div class="flex-item">
                                    <input type="checkbox" id="arcades" name="download_subcategories[]" value="Arcades" {{ in_array('Arcades', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="arcades">Arcades</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="card" name="download_subcategories[]" value="Card" {{ in_array('Card', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="card">Card</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="puzzle" name="download_subcategories[]" value="Puzzle" {{ in_array('Puzzle', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="puzzle">Puzzle</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="casual" name="download_subcategories[]" value="Casual" {{ in_array('Casual', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="casual">Casual</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="action" name="download_subcategories[]" value="Action" {{ in_array('Action', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="action">Action</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="trivia" name="download_subcategories[]" value="Trivia & Quiz" {{ in_array('Trivia & Quiz', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="trivia">Trivia & Quiz</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="family" name="download_subcategories[]" value="Family" {{ in_array('Family', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="family">Family</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="adventure" name="download_subcategories[]" value="Adventure" {{ in_array('Adventure', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="adventure">Adventure</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="racing" name="download_subcategories[]" value="Racing" {{ in_array('Racing', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="racing">Racing</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="sports" name="download_subcategories[]" value="Sports" {{ in_array('Sports', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="sports">Sports</label>
                                </div>
                            </div>
                        </div>

                        <div class="row" id="app_cat" style="display:none; margin-left: 40px; margin-bottom: 30px;">
                            <h4>Product Sub Category:</h4>
                            <div class="flex-container">
                                <div class="flex-item">
                                    <input type="checkbox" id="utilities" name="download_subcategories[]" value="Utilities" {{ in_array('Utilities', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="utilities">Utilities</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="business" name="download_subcategories[]" value="Business" {{ in_array('Business', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="business">Business</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="video" name="download_subcategories[]" value="Video" {{ in_array('Video', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="video">Video</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="sports" name="download_subcategories[]" value="Sports" {{ in_array('Sports', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="sports">Sports</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="shopping" name="download_subcategories[]" value="Shopping" {{ in_array('Shopping', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="shopping">Shopping</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="pos" name="download_subcategories[]" value="Point of Sale" {{ in_array('Point of Sale', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="pos">Point of Sale</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="news" name="download_subcategories[]" value="News & Magazine" {{ in_array('News & Magazine', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="news">News & Magazine</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="location" name="download_subcategories[]" value="Location Based" {{ in_array('Location Based', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="location">Location Based</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="wallpaper" name="download_subcategories[]" value="Wallpaper" {{ in_array('Wallpaper', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="wallpaper">Wallpaper</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="music" name="download_subcategories[]" value="Music" {{ in_array('Music', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="music">Music</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="photography" name="download_subcategories[]" value="Photography" {{ in_array('Photography', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="photography">Photography</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="chat" name="download_subcategories[]" value="Chat" {{ in_array('Chat', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="chat">Chat</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="social" name="download_subcategories[]" value="Social Networking" {{ in_array('Social Networking', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="social">Social Networking</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="books" name="download_subcategories[]" value="Books" {{ in_array('Books', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="books">Books</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="dating" name="download_subcategories[]" value="Dating" {{ in_array('Dating', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="dating">Dating</label>
                                </div>
                                <div class="flex-item">
                                    <input type="checkbox" id="health" name="download_subcategories[]" value="Health & Fitness" {{ in_array('Health & Fitness', $selected_subcategories) ? 'checked' : '' }}>
                                    <label for="health">Health & Fitness</label>
                                </div>
                            </div>
                        </div>
                        <div class="row" id="course_cat" style="display: none; margin-left: 40px; margin-bottom: 30px;">
                            <div id="attribute_fields" data-view="itemAttributeFields" data-category="courses/code">

                                <!-- Closed Captions -->
                                <input autocomplete="off" type="hidden" value="closed-captions" name="item[item_attributes_attributes][0][key]" id="item_item_attributes_attributes_0_key">
                                <div class="input-group item_attribute__closed-captions">
                                    <label for="item_item_attributes_attributes_0_boolean_value">Closed Captions</label>
                                    <div class="inputs">
                                        <label>
                                            <input type="radio" value="Yes" name="item[item_attributes_attributes][0][boolean_value]" id="item_item_attributes_attributes_0_boolean_value_yes" data-gtm-form-interact-field-id="1"
                                                {{ isset($attributes['Closed Captions']) && $attributes['Closed Captions'] == 'Yes' ? 'checked' : '' }}> Yes
                                        </label>
                                        <label>
                                            <input type="radio" value="No" name="item[item_attributes_attributes][0][boolean_value]" id="item_item_attributes_attributes_0_boolean_value_no" data-gtm-form-interact-field-id="2"
                                                {{ isset($attributes['Closed Captions']) && $attributes['Closed Captions'] == 'No' ? 'checked' : '' }}> No
                                        </label>
                                    </div>
                                </div>

                                <!-- Resolution -->
                                <input autocomplete="off" type="hidden" value="resolution" name="item[item_attributes_attributes][1][key]" id="item_item_attributes_attributes_1_key">
                                <div class="input-group item_attribute__resolution" data-view="radioCombo">
                                    <label>Resolution</label>
                                    <div class="inputs">
                                        <input class="regex-validate js-text-with-radio inline regex-validate-resolution"
                                            autocomplete="off"
                                            data-regex="/^(\d+)x(\d+)$/"
                                            data-message="Resolution must be formatted like 1920x1080"
                                            type="text"
                                            name="item[item_attributes_attributes][1][radio_and_text_value_for_text]"
                                            id="item_item_attributes_attributes_1_radio_and_text_value_for_text"
                                            value="{{ isset($attributes['Resolution']) ? $attributes['Resolution'] : '' }}">
                                        <small>Screen resolution in pixels, width by height (WxH). E.g. 1920x1080, 1280x720</small>
                                    </div>

                                </div>

                                <!-- Difficulty -->
                                <input autocomplete="off" type="hidden" value="course-difficulty" name="item[item_attributes_attributes][2][key]" id="item_item_attributes_attributes_2_key">
                                <div class="input-group">
                                    <label for="item_item_attributes_attributes_2_select_value">Difficulty</label>
                                    <div class="inputs">
                                        <select name="item[item_attributes_attributes][2][select_value]" id="item_item_attributes_attributes_2_select_value" aria-invalid="false" class="valid">
                                            <option value="Beginner" {{ isset($attributes['Difficulty']) && $attributes['Difficulty'] == 'Beginner' ? 'selected' : '' }}>Beginner</option>
                                            <option value="Intermediate" {{ isset($attributes['Difficulty']) && $attributes['Difficulty'] == 'Intermediate' ? 'selected' : '' }}>Intermediate</option>
                                            <option value="Advanced" {{ isset($attributes['Difficulty']) && $attributes['Difficulty'] == 'Advanced' ? 'selected' : '' }}>Advanced</option>
                                        </select>
                                    </div>

                                </div>

                                <!-- Video Encoding -->
                                <input autocomplete="off" type="hidden" value="video-encoding" name="item[item_attributes_attributes][4][key]" id="item_item_attributes_attributes_4_key">
                                <div class="inputs">
                                    <select name="item[item_attributes_attributes][4][select_value]" id="item_item_attributes_attributes_4_select_value" aria-invalid="false" class="valid">
                                        <option value="Photo JPEG" {{ isset($attributes['Video Encoding']) && $attributes['Video Encoding'] == 'Photo JPEG' ? 'selected' : '' }}>Photo JPEG</option>
                                        <option value="Photo PNG + Alpha" {{ isset($attributes['Video Encoding']) && $attributes['Video Encoding'] == 'Photo PNG + Alpha' ? 'selected' : '' }}>Photo PNG + Alpha</option>
                                        <option value="ProRes" {{ isset($attributes['Video Encoding']) && $attributes['Video Encoding'] == 'ProRes' ? 'selected' : '' }}>ProRes</option>
                                        <option value="Apple ProRes 422" {{ isset($attributes['Video Encoding']) && $attributes['Video Encoding'] == 'Apple ProRes 422' ? 'selected' : '' }}>Apple ProRes 422</option>
                                        <option value="Apple ProRes 422 HQ" {{ isset($attributes['Video Encoding']) && $attributes['Video Encoding'] == 'Apple ProRes 422 HQ' ? 'selected' : '' }}>Apple ProRes 422 HQ</option>
                                        <option value="Apple ProRes 4444" {{ isset($attributes['Video Encoding']) && $attributes['Video Encoding'] == 'Apple ProRes 4444' ? 'selected' : '' }}>Apple ProRes 4444</option>
                                        <option value="H.264" {{ isset($attributes['Video Encoding']) && $attributes['Video Encoding'] == 'H.264' ? 'selected' : '' }}>H.264</option>
                                    </select>
                                    <small>Submissions must be encoded with one of the formats listed here, within a Quicktime MOV container.</small>
                                </div>


                                <!-- File Size -->
                                <input autocomplete="off" type="hidden" value="file-size" name="item[item_attributes_attributes][5][key]" id="item_item_attributes_attributes_5_key">
                                <div class="input-group">
                                    <label for="item_item_attributes_attributes_5_text_value">File Size</label>
                                    <div class="inputs">
                                        <input class="regex-validate regex-validate-file-size"
                                            autocomplete="off"
                                            data-regex="/^\d+(\.\d+)?(m|k|g|)b$/i"
                                            data-message="File Size must be formatted like 150KB or 50.5KB or 12.5MB or 5MB or 1GB or 2.1GB"
                                            type="text"
                                            name="item[item_attributes_attributes][5][text_value]"
                                            id="item_item_attributes_attributes_5_text_value"
                                            value="{{ isset($attributes['File Size']) ? $attributes['File Size'] : '' }}">
                                        <small>Size of source. E.g. 150KB, 50.5KB, 12.5MB, 5MB, 1GB, 2.1GB</small>
                                    </div>

                                </div>

                                <!-- Number of Lessons -->
                                <input autocomplete="off" type="hidden" value="number-of-lessons" name="item[item_attributes_attributes][6][key]" id="item_item_attributes_attributes_6_key">
                                <div class="input-group">
                                    <label for="item_item_attributes_attributes_6_text_value">Number of Lessons</label>
                                    <div class="inputs">
                                        <input class="regex-validate regex-validate-number-of-lessons"
                                            autocomplete="off"
                                            data-regex="/^\d+$/"
                                            data-message="Number of Lessons must be a number"
                                            type="text"
                                            value="{{ isset($attributes['Number of Lessons']) ? $attributes['Number of Lessons'] : '' }}"
                                            name="item[item_attributes_attributes][6][text_value]"
                                            id="item_item_attributes_attributes_6_text_value">
                                    </div>

                                </div>

                                <!-- Total Course Video Length -->
                                <input autocomplete="off" type="hidden" value="total-course-video-length" name="item[item_attributes_attributes][7][key]" id="item_item_attributes_attributes_7_key">
                                <div class="input-group">
                                    <label for="item_item_attributes_attributes_7_text_value">Total Course Video Length</label>
                                    <div class="inputs">
                                        <input class="regex-validate regex-validate-total-course-video-length"
                                            autocomplete="off"
                                            data-regex="/^([1-9]+\d*:)?[0-5]\d:[0-5]\d$/"
                                            data-message="Total Course Video Length must be formatted correctly"
                                            type="text"
                                            name="item[item_attributes_attributes][7][text_value]"
                                            id="item_item_attributes_attributes_7_text_value"
                                            value="{{ isset($attributes['Total Course Video Length']) ? $attributes['Total Course Video Length'] : '' }}">

                                        <small>Length of your clip, or of all your clips combined if you're uploading more than one, in hours (optional), minutes and seconds: 1:02:15 for 1 hour 2 minutes 15 seconds, 0:10 for 10 seconds.</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="target-container" style="margin-bottom:30px">
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label class="d-block">High Resolution</label>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="highresyes" value="Yes" name="highresval" @if($product->highresval=='Yes') checked @endif>
                                    <label class="form-check-label" for="highresyes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="highresno" value="No" name="highresval" @if($product->highresval=='No') checked @endif>
                                    <label class="form-check-label" for="highresno">No</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" id="highresna" value="N/A" name="highresval" @if($product->highresval=='N/A') checked @endif>
                                    <label class="form-check-label" for="highresna">N/A</label>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="is_featured">Is Featured</label><br>
                            <input type="checkbox" id="featured" {{ $product->featured ? 'checked' : '' }}> Yes
                            <input type="hidden" name="featured" id="featured_hidden" value="{{ $product->featured ? '1' : '0' }}">
                        </div>
                        <div class="row mt-2">
                            <div class="form-group col-md-8">
                                <label for="url">Demo URL</label>
                                <input type="url" name="url" class="form-control" id="url" value="{{$product->url}}" placeholder="URL">
                            </div>
                        </div>
                        @php
                        $tagsArray = unserialize($product->inputtags);
                        @endphp
                        <div class="row mt-2">
                            <div class="form-group col-md-6">
                                <label>Tags</label>
                                <input type="text" class="form-control inputtags" value="{{ implode(',', $tagsArray) }}" name="inputtags[]">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Add Product</h4>
                </div>
                <div class="card-body">
                    <div class="box">
                        <div class="row">
                            <h4 class="w-100 px-3">Name &amp; Description</h4>
                            <div class="form-group col-6">
                                <label for="name">Name</label>
                                <input type="text" id="name" class="form-control" aria-describedby="nameHelpBlock" maxlength="100" name="productname" value="{{$product->productname}}">
                                <small id="nameHelpBlock" class="form-text text-muted">
                                    Maximum 100 characters. No HTML or emoji allowed. Follow our <a href="#">Item
                                        Title
                                        Naming
                                        Conventions</a>.
                                </small>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-12">
                                <label for="description">Key Features</label>
                                <textarea name="description" id="description" class="form-control" rows="10" cols="12" aria-describedby="descriptionHelpBlock">{{$product->description}}</textarea>
                                <small id="descriptionHelpBlock" class="form-text text-muted">
                                    Highlight what makes your item unique or a key selling point. They appear on search
                                    result
                                    pages next to an image of your item. Max 45 characters per line. No HTML or emoji
                                    allowed.
                                    Do not repeat features or keyword spam.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Files</h4>
                </div>
                <div class="card-body">
                    <div class="box">
                        <h4 class="card-title">Upload Product Images</h4>
                        <div class="form-row">
                            <div class="upload__box">
                                <div class="upload__btn-box">
                                    <label class="upload__btn">
                                        <p>Upload images</p>
                                        <input type="file" multiple="" data-max_length="6" class="upload__inputfile">
                                    </label>
                                    <span class="text-white mt-2 float-left w-100 ">
                                        <p> Image file size should be less than 5MB. Supported formats: .jpeg .jpg .png
                                            <br> Recommended image size is more than 640px * 640px. Images should be clear
                                            and easy for buyers to view at a glance.
                                        </p>
                                    </span>
                                </div>
                                <div class="upload__img-wrap float-left">
                                    @php
                                    $images =unserialize($product->images);
                                    @endphp
                                    @foreach ($images as $key=> $image)
                                    <div class='upload__img-box'>
                                        <div style='background-image: url({{ asset("storage/product_images/$image") }})' data-number='{{ $key }}' data-file='{{ $image }}' class='img-bg'>
                                            <div class='upload__img-close'></div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <input type="hidden" id="imageList" name="imageList" value="{{ old('imageList') ? old('imageList') : serialize($images) }}">
                                <div class="error text-danger error-imageList w-100 float-left" id="attributes-error"></div>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col-md-12">
                                <label for="mainfile" class="text-right control-label col-form-label">Main File</label>
                                <span class="text-white mt-2 float-left w-100 ">
                                    <p> File Must be Zip compressed File.
                                    </p>
                                </span>
                                <span>
                                    <p>Link: <a href="{{ Str::startsWith($product->mainfile, 'http') ? $product->mainfile : asset($product->mainfile) }}" target="_blank" rel="noopener noreferrer">Main File</a></p>
                                    <input type="file" name="mainfile" id="mainfile" class="form-control" accept=".zip">
                                    <span id="file-error" class="text-danger"></span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <div class="card">
                <div class="card-header">
                    <h4>Set Your Price (US$)</h4>
                </div>
                <div class="card-body">
                    <div class="box">
                        <div class="row">
                            <p class="p-3">It's important that you set the price for your items independently and
                                not discuss your pricing decisions with other authors. The item price will include your
                                author fee and your initial term of item support (if you offer it). See our Author Terms
                                and Item Support breakdown if you want to know more.</p>
                            <div class="license-pricing w-100">
                                <label for="regular-price">Regular License</label>
                                <div class="js-license-pricing__calculator license-pricing__calculator">
                                    <div class="license-pricing__formula">
                                        <div class="license-pricing__formula-block h-m0"><br>$</div>
                                        <div class="license-pricing__formula-block -weight-bold h-m0">
                                            Item price
                                            <br>
                                            <input class="f-input license-pricing__price-field" type="number" autocomplete="off" min="1" step="1" maxlength="7" id="regular-price" name="regular-price" value="{{$product->regular_price}}" @if(Auth::user()->type=='seller') readonly @endif>
                                        </div>
                                        <div class="license-pricing__formula-block"><br>+</div>
                                        <div class="license-pricing__formula-block">
                                            <strong>Buyer fee</strong><br>
                                            $2
                                        </div>
                                        <div class="license-pricing__formula-block"><br>=</div>
                                        <div class="license-pricing__formula-block text-success final-price">
                                            <strong>Purchase Price<br></strong>

                                            <span class="">
                                                <span class="js-license-pricing__purchase-price text-success"> ${{$product->regular_price+2}}</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                            </div>
                            <div class="license-pricing w-100">
                                <label for="extended-price">Extended License</label> </label>
                                <div class="js-license-pricing__calculator license-pricing__calculator">
                                    <div class="license-pricing__formula">
                                        <div class="license-pricing__formula-block h-m0"><br>$</div>
                                        <div class="license-pricing__formula-block -weight-bold h-m0">
                                            Item price
                                            <br>
                                            <input class="f-input license-pricing__price-field" type="number" autocomplete="off" min="1" step="1" maxlength="7" id="extended-price" name="extended-price" value="{{$product->extended_price}}" @if(Auth::user()->type=='seller') readonly @endif>
                                        </div>
                                        <div class="license-pricing__formula-block"><br>+</div>
                                        <div class="license-pricing__formula-block">
                                            <strong>Buyer fee</strong><br>
                                            $100
                                        </div>
                                        <div class="license-pricing__formula-block"><br>=</div>
                                        <div class="license-pricing__formula-block text-success final-price">
                                            <strong>Purchase Price<br></strong>
                                            <span class="">
                                                <span class="extended-purchase-price text-success"> ${{$product->extended_price+100}}</span>
                                            </span>
                                        </div>

                                    </div>
                                </div>
                                <hr>
                            </div>
                            @if(Auth::user()->type=='admin')
                            <div class="license-pricing w-100">
                                <label for="extended-price">Reskin & Launch Service</label> </label>
                                <div class="js-license-pricing__calculator license-pricing__calculator">
                                    <br>
                                    <div class="license-pricing__formula">
                                        <div class="license-pricing__formula-block h-m0">$</div>
                                        <div class="license-pricing__formula-block -weight-bold h-m0">

                                            <input class="f-input license-pricing__price-field" type="number" autocomplete="off" min="0" step="1" maxlength="7" id="reskin_price" name="reskin_price" value="{{$product->reskin_price}}">
                                        </div>
                                    </div>
                                </div>
                                <hr>
                            </div>
                            @endif
                        </div>
                        <div class="row">
                            <div class="form-group">
                                <button type="submit" class="btn btn-success">Update</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{asset('assets/ckeditor/ckeditor.js')}}"></script>
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        CKEDITOR.replace('description', {
            filebrowserUploadUrl: "{{route('ckeditor.upload', ['_token' => csrf_token() ])}}",
            filebrowserUploadMethod: 'form',
            height: 700
        });
    });
</script>
<script>
    $('#upload-orm').submit(function(e) {
        e.preventDefault(); // Prevent default form submission

        var formData = new FormData(this);

        // Show overlay with progress bar and message
        $('#overlay').show();

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false, // Prevent jQuery from processing the data
            contentType: false, // Prevent jQuery from setting content type
            xhr: function() {
                var xhr = new window.XMLHttpRequest();
                // Upload progress
                xhr.upload.addEventListener("progress", function(e) {
                    if (e.lengthComputable) {
                        var percentComplete = Math.round((e.loaded / e.total) * 100);
                        $('#progress-bar').css('width', percentComplete + '%');
                        $('#progress-bar').text(percentComplete + '%');
                    }
                }, false);
                return xhr;
            },
            success: function(response) {
                // Handle success response
                toastr.success('Product uploaded successfully!');
                $('#overlay').hide();
                $.ajax({
        url: '/run-queue', // Create a route to trigger the queue:work command
        type: 'POST',
        data: {_token: '{{ csrf_token() }}'}, // Pass CSRF token if necessary
        success: function() {
            console.log('Queue work started successfully');
        },
        error: function() {
            console.log('Error starting queue work');
        }
    });
                setTimeout(function() {
                    location.reload();
                }, 5000);
            },
            error: function(xhr, status, error) {
                // Handle error response
                toastr.error('Product upload failed!');
                $('#overlay').hide();
                setTimeout(function() {
                    location.reload();
                }, 5000);
            }
        });
    });
</script>
<script>
    var regularPriceInput = $('#regular-price');

    // Attach an event listener to the input field
    regularPriceInput.on('input', function() {
        // Get the current value of the input field
        var itemPrice = parseFloat(regularPriceInput.val()) || 0;

        // Buyer fee
        var buyerFee = 2;

        // Calculate the total purchase price
        var totalPurchasePrice = itemPrice + buyerFee;

        // Update the 'js-license-pricing__purchase-price' element
        $('.js-license-pricing__purchase-price').text('');
        $('.js-license-pricing__purchase-price').text(totalPurchasePrice.toFixed(2));
    });
    var extendedPriceInput = $('#extended-price');

    // Attach an event listener to the input field
    extendedPriceInput.on('input', function() {
        // Get the current value of the input field
        var itemPrice = parseFloat(extendedPriceInput.val()) || 0;

        // Buyer fee
        var buyerFee = 100;

        // Calculate the total purchase price
        var totalextendendPurchasePrice = itemPrice + buyerFee;

        // Update the 'js-license-pricing__purchase-price' element
        $('.extended-purchase-price').text('');
        $('.extended-purchase-price').text(totalextendendPurchasePrice.toFixed(2));
    });
</script>
<script>
    var productData = {
        category_id: "{{ $product->category_id }}",
        sub_category_id: "{{ $product->sub_category_id }}",
        child_sub_category_id: "{{ $product->child_sub_category_id }}",
        compatiblebrowsers: @json($product->compatiblebrowsers),
        compatiblewith: @json($product->compatiblewith),
        framework: @json($product->framework),
        extensions: @json($product->extensions),
        software: @json($product->software)
    };
    $(document).ready(function() {
        // Function to populate form fields with productData
        if (productData.category_id == 3) {
            $('#game_cat').show();
        }
        if (productData.category_id == 4) {
            $('#app_cat').show();
        }
        if (productData.sub_category_id == 15) {
            $('#course_cat').show();
        }

        function populateFields() {
            $('select[name="compatiblebrowsers[]"]').val(productData.compatiblebrowsers);
            $('select[name="compatiblewith[]"]').val(productData.compatiblewith);
            $('select[name="framework[]"]').val(productData.framework);
            $('select[name="extensions[]"]').val(productData.extensions);
            if (productData.category_id == 3 || productData.category_id == 4) {
                productData.software.forEach(function(option) {
                    $('input[name="software[]"][value="' + option + '"]').prop('checked', true);
                });
            } else {
                $('select[name="software[]"]').val(productData.software);
            }

        }
        $('#sub_category_id').val(productData.sub_category_id).trigger('change');
        if (productData.sub_category_id == '15') {
            $('#course_cat').show();
        } else {
            $('#course_cat').hide();
        }
        if (productData.sub_category_id != '') {
            $.ajax({
                type: "GET",
                url: "{{ route('getsubcategorydata') }}",
                data: {
                    subcategory_id: productData.sub_category_id,
                },
                success: function(response) {
                    if (response && response.subcategorydata && response.subcategorydata.length > 0) {
                        $('#target-container').html('');
                        var data = response.subcategorydata[0];
                        var html = '<div class="row">';

                        // Check if 'compatiblebrowser' is not null or empty
                        if (data.compatiblebrowser) {
                            html += '<div class="form-group col-md-3">' +
                                '<label>Compatible Browsers</label>' +
                                '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="compatiblebrowsers[]">';
                            data.compatiblebrowser.split(',').forEach(function(option) {
                                html += '<option>' + option + '</option>';
                            });
                            html += '</select></div>';
                        }
                        // Check if 'compatiblewith' is not null or empty
                        if (data.compatiblewith) {
                            html += '<div class="form-group col-md-3">' +
                                '<label>Compatible With</label>' +
                                '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="compatiblewith[]">';
                            data.compatiblewith.split(',').forEach(function(option) {
                                html += '<option>' + option + '</option>';
                            });
                            html += '</select></div>';
                        }
                        if (data.parent_sub_category == 29 || data.parent_sub_category == 30 || data.parent_sub_category == 31 || data.parent_sub_category == 32 || data.parent_sub_category == 33 || data.parent_sub_category == 34) {
                            if (data.framework) {
                                html += '<div class="form-group col-md-3">' +
                                    '<label>Framework</label>' +
                                    '<select class="form-control" data-height="100%" style="height: 30%;" name="framework[]">';
                                data.framework.split(',').forEach(function(option) {
                                    html += '<option>' + option + '</option>';
                                });
                                html += '</select></div>';
                            }
                            // Check if 'extensions' is not null or empty
                            if (data.extensions) {
                                html += '<div class="form-group col-md-3">' +
                                    '<label>Files Included</label>' +
                                    '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="extensions[]">';
                                data.extensions.split(',').forEach(function(option) {
                                    html += '<option>' + option + '</option>';
                                });
                                html += '</select></div>';
                            }
                            if (data.software) {
                                html += '<div class="form-group col-md-6">' +
                                    '<label class="d-block">Operating Systems</label>';
                                data.software.split(',').forEach(function(option, index) {
                                    html += '<div class="form-check form-check-inline">' +
                                        '<input class="form-check-input" name="software[]" type="checkbox" id="inlineCheckbox' +
                                        (index + 1) +
                                        '" value="' + option + '">' +
                                        '<label class="form-check-label" for="inlineCheckbox' + (index + 1) + '">' + option + '</label>' +
                                        '</div>';
                                });
                                html += '</div>';
                            }
                        } else {
                            // Check if 'extensions' is not null or empty
                            if (data.extensions) {
                                html += '<div class="form-group col-md-3">' +
                                    '<label>Files Included</label>' +
                                    '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="extensions[]">';
                                data.extensions.split(',').forEach(function(option) {
                                    html += '<option>' + option + '</option>';
                                });
                                html += '</select></div>';
                            }
                            if (data.framework) {
                                html += '<div class="form-group col-md-3">' +
                                    '<label>Framework</label>' +
                                    '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="framework[]">';
                                data.framework.split(',').forEach(function(option) {
                                    html += '<option>' + option + '</option>';
                                });
                                html += '</select></div>';
                            }
                            if (data.software) {
                                html += '<div class="form-group col-md-3">' +
                                    '<label>Software Version</label>' +
                                    '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="software[]">';
                                data.software.split(',').forEach(function(option) {
                                    html += '<option>' + option + '</option>';
                                });
                                html += '</select></div>';
                            }
                        }

                        html += '</div>';
                        $('#target-container').html(html);
                        populateFields();
                    } else {
                        // If 'select sub category' is chosen, clear the HTML content of the target container
                        $('#target-container').html('');
                    }
                }
            });
        }
        $('#child_sub_category_id').val(productData.child_sub_category_id).trigger('change');
        if (productData.child_sub_category_id != '') {
            $.ajax({
                type: "GET",
                url: "{{ route('getsubcategorydata') }}",
                data: {
                    subcategory_id: productData.child_sub_category_id,
                    type: 'child',
                },
                success: function(response) {
                    if (response && response.subcategorydata && response.subcategorydata.length > 0) {
                        $('#target-container').html('');
                        var data = response.subcategorydata[0];
                        var html = '<div class="row">';

                        // Check if 'compatiblebrowser' is not null or empty
                        if (data.compatiblebrowser) {
                            html += '<div class="form-group col-md-3">' +
                                '<label>Compatible Browsers</label>' +
                                '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="compatiblebrowsers[]">';
                            data.compatiblebrowser.split(',').forEach(function(option) {
                                html += '<option>' + option + '</option>';
                            });
                            html += '</select></div>';
                        }
                        // Check if 'compatiblewith' is not null or empty
                        if (data.compatiblewith) {
                            html += '<div class="form-group col-md-3">' +
                                '<label>Compatible With</label>' +
                                '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="compatiblewith[]">';
                            data.compatiblewith.split(',').forEach(function(option) {
                                html += '<option>' + option + '</option>';
                            });
                            html += '</select></div>';
                        }
                        if (data.parent_sub_category == 29 || data.parent_sub_category == 30 || data.parent_sub_category == 31 || data.parent_sub_category == 32 || data.parent_sub_category == 33 || data.parent_sub_category == 34) {
                            if (data.framework) {
                                html += '<div class="form-group col-md-3">' +
                                    '<label>Framework</label>' +
                                    '<select class="form-control" data-height="100%" style="height: 30%;" name="framework[]">';
                                data.framework.split(',').forEach(function(option) {
                                    html += '<option>' + option + '</option>';
                                });
                                html += '</select></div>';
                            }
                            // Check if 'extensions' is not null or empty
                            if (data.extensions) {
                                html += '<div class="form-group col-md-3">' +
                                    '<label>Files Included</label>' +
                                    '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="extensions[]">';
                                data.extensions.split(',').forEach(function(option) {
                                    html += '<option>' + option + '</option>';
                                });
                                html += '</select></div>';
                            }
                            if (data.software) {
                                html += '<div class="form-group col-md-6">' +
                                    '<label class="d-block">Operating Systems</label>';
                                data.software.split(',').forEach(function(option, index) {
                                    html += '<div class="form-check form-check-inline">' +
                                        '<input class="form-check-input" name="software[]" type="checkbox" id="inlineCheckbox' +
                                        (index + 1) +
                                        '" value="' + option + '">' +
                                        '<label class="form-check-label" for="inlineCheckbox' + (index + 1) + '">' + option + '</label>' +
                                        '</div>';
                                });
                                html += '</div>';
                            }
                        } else {
                            // Check if 'extensions' is not null or empty
                            if (data.extensions) {
                                html += '<div class="form-group col-md-3">' +
                                    '<label>Files Included</label>' +
                                    '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="extensions[]">';
                                data.extensions.split(',').forEach(function(option) {
                                    html += '<option>' + option + '</option>';
                                });
                                html += '</select></div>';
                            }
                            if (data.framework) {
                                html += '<div class="form-group col-md-3">' +
                                    '<label>Framework</label>' +
                                    '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="framework[]">';
                                data.framework.split(',').forEach(function(option) {
                                    html += '<option>' + option + '</option>';
                                });
                                html += '</select></div>';
                            }
                            if (data.software) {
                                html += '<div class="form-group col-md-3">' +
                                    '<label>Software Version</label>' +
                                    '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="software[]">';
                                data.software.split(',').forEach(function(option) {
                                    html += '<option>' + option + '</option>';
                                });
                                html += '</select></div>';
                            }
                        }

                        html += '</div>';
                        $('#target-container').html(html);
                        populateFields();
                    } else {
                        // If 'select sub category' is chosen, clear the HTML content of the target container
                        $('#target-container').html('');
                    }
                }
            });
        }
    });
    $('#category_id').change(function() {
        if ($(this).val() != '') {
            if ($(this).val() == '3') {
                $('#game_cat').show();
            } else {
                $('#game_cat').hide();
                $('#course_cat').hide();
            }
            if ($(this).val() == '4') {
                $('#app_cat').show();
            } else {
                $('#app_cat').hide();
            }

            $.ajax({
                type: "GET",
                url: "{{ route('getsubcategories') }}",
                data: {
                    category_id: $(this).val(),
                },
                success: function(res, code) {
                    var resultSet = res.subcategories;
                    $('#sub_category_id').html('');
                    $('#target-container').html('');
                    $('#child_sub_category_id').html('');
                    $('#sub_category_id').append('<option value="">Select Sub Category</option>');
                    for (var i = 0; i < resultSet.length; i++) {
                        var subcategoryid = resultSet[i].id;
                        var subcategory = resultSet[i].subcategory_name;
                        $('#sub_category_id').append('<option value="' + subcategoryid + '">' +
                            subcategory + '</option>');
                    };
                }
            })
        } else {
            $('#game_cat').hide();
            $('#app_cat').hide();
        }
    })
    $('#sub_category_id').change(function() {
        if ($(this).val() == '15') {
            $('#course_cat').show();
        } else {
            $('#course_cat').hide();
        }
        if ($(this).val() != '') {
            $.ajax({
                type: "GET",
                url: "{{ route('getsubcategorydata') }}",
                data: {
                    subcategory_id: $(this).val(),
                },
                success: function(response) {
                    if (response && response.subcategorydata && response.subcategorydata.length > 0) {
                        $('#target-container').html('');
                        var data = response.subcategorydata[0];
                        var html = '<div class="row">';

                        // Check if 'compatiblebrowser' is not null or empty
                        if (data.compatiblebrowser) {
                            html += '<div class="form-group col-md-3">' +
                                '<label>Compatible Browsers</label>' +
                                '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="compatiblebrowsers[]">';
                            data.compatiblebrowser.split(',').forEach(function(option) {
                                html += '<option>' + option + '</option>';
                            });
                            html += '</select></div>';
                        }
                        // Check if 'compatiblewith' is not null or empty
                        if (data.compatiblewith) {
                            html += '<div class="form-group col-md-3">' +
                                '<label>Compatible With</label>' +
                                '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="compatiblewith[]">';
                            data.compatiblewith.split(',').forEach(function(option) {
                                html += '<option>' + option + '</option>';
                            });
                            html += '</select></div>';
                        }
                        if (data.parent_sub_category == 29 || data.parent_sub_category == 30 || data.parent_sub_category == 31 || data.parent_sub_category == 32 || data.parent_sub_category == 33 || data.parent_sub_category == 34) {
                            if (data.framework) {
                                html += '<div class="form-group col-md-3">' +
                                    '<label>Framework</label>' +
                                    '<select class="form-control" data-height="100%" style="height: 30%;" name="framework[]">';
                                data.framework.split(',').forEach(function(option) {
                                    html += '<option>' + option + '</option>';
                                });
                                html += '</select></div>';
                            }
                            // Check if 'extensions' is not null or empty
                            if (data.extensions) {
                                html += '<div class="form-group col-md-3">' +
                                    '<label>Files Included</label>' +
                                    '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="extensions[]">';
                                data.extensions.split(',').forEach(function(option) {
                                    html += '<option>' + option + '</option>';
                                });
                                html += '</select></div>';
                            }
                            if (data.software) {
                                html += '<div class="form-group col-md-6">' +
                                    '<label class="d-block">Operating Systems</label>';
                                data.software.split(',').forEach(function(option, index) {
                                    html += '<div class="form-check form-check-inline">' +
                                        '<input class="form-check-input" name="software[]" type="checkbox" id="inlineCheckbox' +
                                        (index + 1) +
                                        '" value="' + option + '">' +
                                        '<label class="form-check-label" for="inlineCheckbox' + (index + 1) + '">' + option + '</label>' +
                                        '</div>';
                                });
                                html += '</div>';
                            }
                        } else {
                            // Check if 'extensions' is not null or empty
                            if (data.extensions) {
                                html += '<div class="form-group col-md-3">' +
                                    '<label>Files Included</label>' +
                                    '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="extensions[]">';
                                data.extensions.split(',').forEach(function(option) {
                                    html += '<option>' + option + '</option>';
                                });
                                html += '</select></div>';
                            }
                            if (data.framework) {
                                html += '<div class="form-group col-md-3">' +
                                    '<label>Framework</label>' +
                                    '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="framework[]">';
                                data.framework.split(',').forEach(function(option) {
                                    html += '<option>' + option + '</option>';
                                });
                                html += '</select></div>';
                            }
                            if (data.software) {
                                html += '<div class="form-group col-md-3">' +
                                    '<label>Software Version</label>' +
                                    '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="software[]">';
                                data.software.split(',').forEach(function(option) {
                                    html += '<option>' + option + '</option>';
                                });
                                html += '</select></div>';
                            }
                        }

                        html += '</div>';
                        $('#target-container').html(html);
                    } else {
                        // If 'select sub category' is chosen, clear the HTML content of the target container
                        $('#target-container').html('');
                    }
                }
            });
        }
    });
    $('#child_sub_category_id').change(function() {
        if ($(this).val() != '') {
            $.ajax({
                type: "GET",
                url: "{{ route('getsubcategorydata') }}",
                data: {
                    subcategory_id: $(this).val(),
                    type: 'child',
                },
                success: function(response) {
                    if (response && response.subcategorydata && response.subcategorydata.length > 0) {
                        $('#target-container').html('');
                        var data = response.subcategorydata[0];
                        var html = '<div class="row">';

                        // Check if 'compatiblebrowser' is not null or empty
                        if (data.compatiblebrowser) {
                            html += '<div class="form-group col-md-3">' +
                                '<label>Compatible Browsers</label>' +
                                '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="compatiblebrowsers[]">';
                            data.compatiblebrowser.split(',').forEach(function(option) {
                                html += '<option>' + option + '</option>';
                            });
                            html += '</select></div>';
                        }
                        // Check if 'compatiblewith' is not null or empty
                        if (data.compatiblewith) {
                            html += '<div class="form-group col-md-3">' +
                                '<label>Compatible With</label>' +
                                '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="compatiblewith[]">';
                            data.compatiblewith.split(',').forEach(function(option) {
                                html += '<option>' + option + '</option>';
                            });
                            html += '</select></div>';
                        }
                        if (data.parent_sub_category == 29 || data.parent_sub_category == 30 || data.parent_sub_category == 31 || data.parent_sub_category == 32 || data.parent_sub_category == 33 || data.parent_sub_category == 34) {
                            if (data.framework) {
                                html += '<div class="form-group col-md-3">' +
                                    '<label>Framework</label>' +
                                    '<select class="form-control" data-height="100%" style="height: 30%;" name="framework[]">';
                                data.framework.split(',').forEach(function(option) {
                                    html += '<option>' + option + '</option>';
                                });
                                html += '</select></div>';
                            }
                            // Check if 'extensions' is not null or empty
                            if (data.extensions) {
                                html += '<div class="form-group col-md-3">' +
                                    '<label>Files Included</label>' +
                                    '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="extensions[]">';
                                data.extensions.split(',').forEach(function(option) {
                                    html += '<option>' + option + '</option>';
                                });
                                html += '</select></div>';
                            }
                            if (data.software) {
                                html += '<div class="form-group col-md-6">' +
                                    '<label class="d-block">Operating Systems</label>';
                                data.software.split(',').forEach(function(option, index) {
                                    html += '<div class="form-check form-check-inline">' +
                                        '<input class="form-check-input" name="software[]" type="checkbox" id="inlineCheckbox' +
                                        (index + 1) +
                                        '" value="' + option + '">' +
                                        '<label class="form-check-label" for="inlineCheckbox' + (index + 1) + '">' + option + '</label>' +
                                        '</div>';
                                });
                                html += '</div>';
                            }
                        } else {
                            // Check if 'extensions' is not null or empty
                            if (data.extensions) {
                                html += '<div class="form-group col-md-3">' +
                                    '<label>Files Included</label>' +
                                    '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="extensions[]">';
                                data.extensions.split(',').forEach(function(option) {
                                    html += '<option>' + option + '</option>';
                                });
                                html += '</select></div>';
                            }
                            if (data.framework) {
                                html += '<div class="form-group col-md-3">' +
                                    '<label>Framework</label>' +
                                    '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="framework[]">';
                                data.framework.split(',').forEach(function(option) {
                                    html += '<option>' + option + '</option>';
                                });
                                html += '</select></div>';
                            }
                            if (data.software) {
                                html += '<div class="form-group col-md-3">' +
                                    '<label>Software Version</label>' +
                                    '<select class="form-control" multiple="" data-height="100%" style="height: 100%;" name="software[]">';
                                data.software.split(',').forEach(function(option) {
                                    html += '<option>' + option + '</option>';
                                });
                                html += '</select></div>';
                            }
                        }

                        html += '</div>';
                        $('#target-container').html(html);
                    } else {
                        // If 'select sub category' is chosen, clear the HTML content of the target container
                        $('#target-container').html('');
                    }
                }
            });
        }
    });

    $('#sub_category_id').change(function() {
        if ($(this).val() != '') {
            $.ajax({
                type: "GET",
                url: "{{ route('getsubcategories') }}",
                data: {
                    sub_category_id: $(this).val(),
                },
                success: function(res, code) {
                    var resultSet = res.subcategories;
                    $('#child_sub_category_id').html('');
                    $('#child_sub_category_id').append('<option value="">Select Child Sub Category</option>');
                    for (var i = 0; i < resultSet.length; i++) {
                        var subcategoryid = resultSet[i].id;
                        var subcategory = resultSet[i].child_subcategory_name;
                        $('#child_sub_category_id').append('<option value="' + subcategoryid + '">' +
                            subcategory + '</option>');
                    };
                }
            })
        }
    });
</script>
<script>
    // $(document).ready(function() {
    // Track the total number of uploaded images
    var totalUploadedImages = 6;
    // Attach change event handler to file input
    $('.upload__inputfile').change(function() {
        $('.upload__inputfile').each(function() {
            totalUploadedImages += this.files.length;
        });
        validateFileUpload($('.error-imageList'));
    });
    // Function to validate file uploads
    function validateFileUpload($errorDiv) {
        if (totalUploadedImages < 6) {
            $errorDiv.html('Please upload at least 6 images');
        } else {
            $errorDiv.html(''); // Clear the error message
        }
    }
    // Add a submit event handler to the form
    $('form').submit(function(event) {
        var isValid = true;
        // Product Name validation (you can add your own validation logic)
        var productName = $('#productname').val();
        if (productName.trim() === '') {
            $('#productname-error').text('Product Name is required');
            isValid = false;
        } else {
            $('#productname-error').text('');
        }



        // Product Keywords validation (you can add your own validation logic)
        var tagsInput = $('#tags-input').val();
        if (tagsInput.trim() === '') {
            $('#tags-input-error').text('Product Keywords are required');
            isValid = false;
        } else {
            $('#tags-input-error').text('');
        }

        // Attributes validation - Ensure at least 4 sets of attributes
        var attributeCount = $('[name="attribute[]"]').length;
        var detailsCount = $('[name="details[]"]').length;
        if (attributeCount < 4) {
            $('#attributes-error').text('Please add at least 4 sets of attributes');
            isValid = false;
        } else {
            var allInputs = document.querySelectorAll('input[name="details[]"], input[name="attribute[]"]');
            var isEmpty = false;

            allInputs.forEach(function(input) {
                if (input.value === '') {
                    isEmpty = true;
                    return;
                }
            });
            if (isEmpty) {
                return false
            }
            $('#attributes-error').text('');
        }
        if (detailsCount < 4) {
            $('#details-error').text('Please add at least 4 sets of Details');
            isValid = false;
        } else {
            $('#details-error').text('');
        }

        if (totalUploadedImages < 6) {
            $('.error-imageList').text('Please upload at least 6 images');
            isValid = false;
        } else {
            $('.error-imageList').text('');
        }

        if (selectionType == 'variable') {
            var unit = $('#unit').val();
            if (unit === '') {
                $('#unit_error').text('MOQ is required');
                isValid = false;
            } else {
                $('#unit_error').text('');
            }
            var getVariablePriceFields = document.querySelectorAll(
                'input[name="variablemoq[]"], input[name="variableprice[]"]');
            var isEmpty = false;

            getVariablePriceFields.forEach(function(input) {
                if (input.value === '') {
                    isEmpty = true;
                    return;
                }
            });
            if (isEmpty) {
                $('#variablemoq-error').text('Please fill all required MOQ fields');
                return false
            } else {
                $('#variablemoq-error').text('');
            }
        } else {
            var unit = $('#unit').val();
            if (unit === '') {
                $('#unit_error').text('MOQ is required');
                isValid = false;
            } else {
                $('#unit_error').text('');
            }
            var uniform_moq = $('#uniform_moq').val();
            var FOBprice = $('#FOBprice').val();
            var uniform_moq_min_price = $('#uniform_moq_min_price').val();
            var uniform_moq_max_price = $('#uniform_moq_max_price').val();
            if (uniform_moq === '') {
                $('#uniform_moq_error').text('MOQ is required');
                isValid = false;
            } else {
                $('#uniform_moq_error').text('');
            }
            if (FOBprice === '') {
                $('#FOBprice_error').text('Currency is required');
                isValid = false;
            } else {
                $('#FOBprice_error').text('');
            }
            if (uniform_moq_min_price === '') {
                $('#uniform_moq_min_price_error').text('Minimum Order Price is required');
                isValid = false;
            } else {
                $('#uniform_moq_min_price_error').text('');
            }
            if (uniform_moq_max_price === '') {
                $('#uniform_moq_max_price_error').text('Maximum Order Price is required');
                isValid = false;
            } else {
                $('#uniform_moq_max_price_error').text('');
            }
        }
        if (!isValid) {

            event.preventDefault(); // Prevent form submission if validation fails
        }
        // Disable the submit button
        // $('#submit-button').prop('disabled', true);
        var $submitButton = $('#submit-button');
        $submitButton.prop('disabled', true);
        $submitButton.text('Please wait...');
    });
    // });
</script>
<script>
    var selectionType = 'variable';

    function toggleFields(selection) {
        selectionType = selection
        $('#uniform_moq').val('');
        $('#FOBprice').val('');
        $('#uniform_moq_min_price').val('');
        $('#uniform_moq_max_price').val('');
        const variablemoq = document.querySelectorAll('input[name="variablemoq[]"]');
        const variableprice = document.querySelectorAll('input[name="variableprice[]"]');
        variablemoq.forEach(inputField => {
            inputField.value = '';
        });
        variableprice.forEach(inputField => {
            inputField.value = '';
        });
        // Remove the dynamically generated rows when switching to 'uniform'
        const unitFields = document.getElementById('unit_fields');
        unit_count = 1;
        while (unitFields.firstChild) {
            unitFields.removeChild(unitFields.firstChild);
        }

        $('#unit_error-error').text('');
        $('#variablemoq-error').text('');
        if (selection === 'variable') {
            document.getElementById('variable').style.display = 'block';
            document.getElementById('uniform').style.display = 'none';
            // Clear any error messages related to the 'uniform' section
            document.getElementById('uniform_moq_error').innerHTML = '';
            document.getElementById('FOBprice_error').innerHTML = '';
            document.getElementById('uniform_moq_min_price_error').innerHTML = '';
            document.getElementById('uniform_moq_max_price_error').innerHTML = '';
        } else if (selection === 'uniform') {
            document.getElementById('variable').style.display = 'none';
            document.getElementById('uniform').style.display = 'block';
            // Clear any error messages related to the 'variable' section
            document.getElementById('variablemoq_error').innerHTML = '';
            document.getElementById('variableprice_error').innerHTML = '';

        }
    }
</script>

<script>
    var room = 1;

    function attribute_fields() {
        room++;
        var objTo = document.getElementById('attribute_fields');
        if (objTo) {
            var divtest = document.createElement("div");
            divtest.setAttribute("class", "form-row removeclass" + room);
            var rdiv = 'removeclass' + room;
            divtest.innerHTML =
                '<div class="form-group col-md-4"><label for="attribute">Attribute<span class="text-danger">*</span></label><input type="text" placeholder="Attribute" id="attribute" class="form-control" name="attribute[]" value=""></div><div class="form-group col-md-4"><label for="details">details<span class="text-danger">*</span></label><input type="text" class="form-control" id="details" placeholder="Details" name="details[]" value=""></div><div class="form-group col-md-1 pt-1"><div class="input-group-btn mt-4"><button class="btn btn-danger" type="button" onclick="remove_attribute_fields(this)"><span class="fa fa-times" aria-hidden="true"></span></button></div></div><div class="clear"></div>';
            objTo.appendChild(divtest);
        }
    }

    function remove_attribute_fields(element) {
        $(element).closest('.form-row').remove();
    }
</script>
<script>
    // Add an event listener for the "Max MOQ Price" input field losing focus
    $('#uniform_moq_max_price').on('blur', function() {
        var minPrice = parseFloat($('#uniform_moq_min_price').val());
        var maxPrice = parseFloat($(this).val());

        if (isNaN(minPrice) || isNaN(maxPrice) || minPrice <= maxPrice) {
            // Hide the error message if minPrice is not NaN, maxPrice is not NaN, and minPrice is less than or equal to maxPrice
            $('#price_error').text('');
        } else {
            // Show the error message if minPrice is NaN, maxPrice is NaN, or minPrice is greater than maxPrice
            $('#price_error').text('Cutoff value must be greater than the initial value');
            // Reset only the "Max MOQ Price" input field
            $(this).val('');
        }
    });

    // Allow only numeric input
    $('#uniform_moq_min_price, #uniform_moq_max_price').on('input', function() {
        this.value = this.value.replace(/[^0-9.]/g, ''); // Allow only digits and a decimal point
    });
</script>

<script>
    jQuery(document).ready(function() {
        ImgUpload();
    });

    function ImgUpload() {
        var imgWrap = "";
        var imgArray = [];

        $('.upload__inputfile').on('change', function(e) {
            imgWrap = $(this).closest('.upload__box').find('.upload__img-wrap');
            var maxLength = $(this).data('max_length');

            var files = e.target.files;
            var filesArr = Array.from(files);

            filesArr.forEach(function(file) {
                if (!file.type.match('image.*')) {
                    return;
                }

                if (imgArray.length >= maxLength) {
                    return false;
                }

                var reader = new FileReader();
                reader.onload = function(e) {
                    var img = new Image();
                    img.src = e.target.result;

                    img.onload = function() {
                        // if (img.width < 640 || img.height < 640 || img.width !== img.height) {
                        //     // Display an error message for image dimensions
                        //     alert(
                        //         'Image dimensions must be at least 640x640 pixels and square.'
                        //     );
                        //     return;
                        // }

                        var imgData = {
                            name: file.name,
                            base64: e.target.result
                        };

                        imgArray.push(imgData);
                        var html = `
                                    <div class='upload__img-box'>
                                        <div style='background-image: url(${e.target.result})' data-number='${$(".upload__img-close").length}' data-file='${file.name}' class='img-bg'>
                                            <div class='upload__img-close'></div>
                                        </div>
                                    </div>`;
                        imgWrap.append(html);

                        // Update the hidden input with the image list
                        getIdsOfImages();
                    }
                }
                reader.readAsDataURL(file);
            });
        });

        // Function to convert image to base64 when clicked or swiped
        $('body').on('click swipe', ".img-bg", function(e) {
            var imgElement = $(this);
            var imgFile = imgArray.find(img => img.name === imgElement.data('file'));

            if (imgFile) {
                var base64Data = imgFile.base64 || imgFile.base64Data; // Use the existing base64 if available
                if (!base64Data) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        base64Data = e.target.result;
                        imgFile.base64 = base64Data; // Store base64 data for future use
                        console.log('Base64 Image Data:', base64Data);
                    }
                    reader.readAsDataURL(getImageBlob(imgFile));
                } else {
                    console.log('Base64 Image Data:', base64Data);
                }
            }
        });

        $('body').on('click', ".upload__img-close", function(e) {
            var file = $(this).parent().data("file");
            for (var i = 0; i < imgArray.length; i++) {
                if (imgArray[i].name === file) {
                    imgArray.splice(i, 1);
                    break;
                }
            }
            $(this).parent().parent().remove();

            // Update the hidden input with the image list after removing an image
            getIdsOfImages();
        });

        function getImageBlob(imgFile) {
            return dataURItoBlob(imgFile.base64Data);
        }

        function dataURItoBlob(dataURI) {
            var byteString = atob(dataURI.split(',')[1]);
            var mimeString = dataURI.split(',')[0].split(':')[1].split(';')[0];
            var ab = new ArrayBuffer(byteString.length);
            var ia = new Uint8Array(ab);

            for (var i = 0; i < byteString.length; i++) {
                ia[i] = byteString.charCodeAt(i);
            }

            return new Blob([ab], {
                type: mimeString
            });
        }
    }
</script>
<script>
    document.getElementById('featured').addEventListener('change', function() {
        var hiddenInput = document.getElementById('featured_hidden');
        if (this.checked) {
            hiddenInput.value = '1';
        } else {
            hiddenInput.value = '0';
        }
    });
</script>
<script src="{{asset('assets/ckeditor/ckeditor.js')}}"></script>
<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        CKEDITOR.replace('descrition');
    });
</script>
<script>
    document.getElementById('mainfile').addEventListener('change', function() {
        const file = this.files[0];
        const maxSize = 1024 * 1024 * 1024; // 300 MB in bytes

        if (file.size > maxSize) {
            document.getElementById('file-error').innerText = 'File size must not exceed 1024 MB';
            this.value = ''; // Clear the file input
        } else {
            document.getElementById('file-error').innerText = '';
        }
    });
</script>
@endsection