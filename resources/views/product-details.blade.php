@extends('layouts.layout')
@section('content')
<style>
    .category-btn {
        background-color: #b2b2b2;
    }

    .category-btn.active {
        border-color: green !important;
        border-width: 4px !important;
        background-color: #b2b2b2;
    }

    /* Add this CSS to hide the hero section on mobile devices */
    @media (max-width: 767px) {
        .hero-section {
            display: none;
        }
    }

    .product-item {
        position: relative;
        margin-bottom: 20px;
        transition: transform 0.2s;
    }

    .product-item:hover {
        transform: scale(1.05);
    }

    .pi-pic {
        position: relative;
    }

    .pi-pic img {
        width: 100%;
        height: auto;
        display: block;
        border-radius: 8px;
    }

    .weekly-free-label {
        position: absolute;
        top: 10px;
        left: 10px;
        background-color: #28a745;
        color: white;
        padding: 5px 10px;
        transform: rotate(-15deg);
        font-size: 14px;
        font-weight: bold;
        border-radius: 4px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .icon {
        position: absolute;
        top: 10px;
        right: 10px;
    }

    .icon a {
        color: #ff4757;
        font-size: 20px;
        text-decoration: none;
    }

    .icon a.active {
        color: #ff6b81;
    }

    .pi-text {
        margin-top: 10px;
    }

    .pi-text .catagory-name {
        color: #6c757d;
        font-size: 14px;
        margin-bottom: 5px;
    }

    .pi-text h5 {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .pi-text .btn {
        display: inline-block;
        padding: 10px 20px;
        font-size: 14px;
        font-weight: bold;
        border-radius: 4px;
        text-transform: uppercase;
        text-decoration: none;
    }



    .stats-section {
        background-color: #f8f9fa;
        color: #343a40;
    }

    .stats-section h2 {
        font-size: 2rem;
        font-weight: 700;
    }

    .stats-section .text-muted {
        font-size: 1rem;
        font-weight: 300;
    }

    .live-dot {
        display: inline-block;
        width: 8px;
        height: 8px;
        background-color: #6f42c1;
        border-radius: 50%;
        margin-left: 5px;
    }


    /* General styles */
    .category-section {
        padding: 20px;
        background-color: #f9f9f9;
    }

    .category-wrapper {
        max-width: 1200px;
        margin: 0 auto;
    }

    .category-slider .category-tile {
        padding: 10px;
        box-sizing: border-box;
    }

    .tile-detail {
        text-align: center;
        margin-bottom: 10px;
    }

    .tile-title {
        font-size: 24px;
        color: #333;
        text-decoration: none;
    }

    .tile-title:hover {
        color: #007bff;
    }

    .tile-subtitle {
        font-size: 14px;
        color: #777;
        margin-bottom: 10px;
    }

    .tile-links {
        display: flex;
        justify-content: center;
        gap: 15px;
        /* Adjust the gap between links as needed */
        margin-bottom: 10px;
    }

    .tile-link {
        font-size: 14px;
        color: #007bff;
        text-decoration: none;
    }

    .tile-link:hover {
        text-decoration: underline;
    }

    .tile-art {
        display: block;
        text-align: center;
    }

    .image-icon-wrapper {
        position: relative;
    }

    .image-wrapper {
        display: inline-block;
    }

    .tile-image {
        width: 100%;
        height: auto;
    }

    .tile-icon {
        position: absolute;
        bottom: -32px;
        left: 50%;
        transform: translateX(-50%);
    }

    * {
        box-sizing: border-box;
    }

    .v2_978 {
        width: 628px;
        height: 76px;
        background: url("../images/v2_978.png");
        background-repeat: no-repeat;
        background-position: center center;
        background-size: cover;
        opacity: 1;
        left: 17px;
        overflow: hidden;
    }

    .v2_979 {
        width: 555px;
        color: rgba(14, 14, 15, 1);
        top: 0px;
        left: 37px;
        font-family: Inter;
        font-weight: Bold;
        font-size: 32px;
        opacity: 1;
        text-align: center;
    }

    .v2_980 {
        width: 662px;
        height: 56px;
        background: url("../images/v2_980.png");
        background-repeat: no-repeat;
        background-position: center center;
        background-size: cover;
        padding: 8px 0px;
        opacity: 1;
        top: 204px;
        left: 0px;
        overflow: hidden;
    }

    .v2_981 {
        width: 662px;
        height: 48px;
        background: url("../images/v2_981.png");
        background-repeat: no-repeat;
        background-position: center center;
        background-size: cover;
        opacity: 1;
        top: 8px;
        left: 0px;
        overflow: hidden;
    }

    .v2_982 {
        width: 662px;
        color: rgba(14, 14, 15, 1);
        top: 0px;
        left: 0px;
        font-family: Inter;
        font-weight: Regular;
        font-size: 16px;
        opacity: 1;
        text-align: center;
    }

    .v2_983 {
        width: 662px;
        height: 107px;
        background: url("../images/v2_983.png");
        background-repeat: no-repeat;
        background-position: center center;
        background-size: cover;
        padding: 40px 0px;
        opacity: 1;
        top: 260px;
        left: 0px;
        overflow: hidden;
    }

    .v2_984 {
        width: 662px;
        height: 67px;
        background: url("../images/v2_984.png");
        background-repeat: no-repeat;
        background-position: center center;
        background-size: cover;
        opacity: 1;
        top: 40px;
        left: 0px;
        overflow: hidden;
    }

    .v2_985 {
        width: 220px;
        height: 67px;
        background: url("../images/v2_985.png");
        background-repeat: no-repeat;
        background-position: center center;
        background-size: cover;
        opacity: 1;
        top: 0px;
        left: 0px;
        overflow: hidden;
    }

    .v2_986 {
        width: 220px;
        height: 33px;
        background: url("../images/v2_986.png");
        background-repeat: no-repeat;
        background-position: center center;
        background-size: cover;
        opacity: 1;
        top: 0px;
        left: 0px;
        overflow: hidden;
    }

    .v2_987 {
        width: 61px;
        color: rgba(40, 41, 46, 1);
        top: 0px;
        left: 80px;
        font-family: Inter;
        font-weight: Medium;
        font-size: 28px;
        opacity: 1;
        text-align: center;
    }

    .v2_988 {
        width: 220px;
        height: 34px;
        background: url("../images/v2_988.png");
        background-repeat: no-repeat;
        background-position: center center;
        background-size: cover;
        opacity: 1;
        top: 33px;
        left: 0px;
        overflow: hidden;
    }

    .v2_989 {
        width: 104px;
        color: rgba(136, 142, 150, 1);
        top: 0px;
        left: 58px;
        font-family: Inter;
        font-weight: Regular;
        font-size: 14px;
        opacity: 1;
        text-align: center;
    }

    .v2_990 {
        width: 1px;
        height: 67px;
        background: rgba(0, 0, 0, 0.10000000149011612);
        opacity: 1;
        top: 0px;
        left: 220px;
        overflow: hidden;
    }

    .v2_991 {
        width: 220px;
        height: 67px;
        background: url("../images/v2_991.png");
        background-repeat: no-repeat;
        background-position: center center;
        background-size: cover;
        opacity: 1;
        top: 0px;
        left: 221px;
        overflow: hidden;
    }

    .v2_992 {
        width: 220px;
        height: 33px;
        background: url("../images/v2_992.png");
        background-repeat: no-repeat;
        background-position: center center;
        background-size: cover;
        opacity: 1;
        top: 0px;
        left: 0px;
        overflow: hidden;
    }

    .v2_993 {
        width: 58px;
        color: rgba(40, 41, 46, 1);
        top: 0px;
        left: 81px;
        font-family: Inter;
        font-weight: Medium;
        font-size: 28px;
        opacity: 1;
        text-align: center;
    }

    .v2_994 {
        width: 220px;
        height: 34px;
        background: url("../images/v2_994.png");
        background-repeat: no-repeat;
        background-position: center center;
        background-size: cover;
        opacity: 1;
        top: 33px;
        left: 0px;
        overflow: hidden;
    }

    .v2_995 {
        width: 104px;
        color: rgba(136, 142, 150, 1);
        top: 0px;
        left: 58px;
        font-family: Inter;
        font-weight: Regular;
        font-size: 14px;
        opacity: 1;
        text-align: center;
    }

    .v2_996 {
        width: 1px;
        height: 67px;
        background: rgba(0, 0, 0, 0.10000000149011612);
        opacity: 1;
        top: 0px;
        left: 441px;
        overflow: hidden;
    }

    .v2_997 {
        width: 220px;
        height: 67px;
        background: url("../images/v2_997.png");
        background-repeat: no-repeat;
        background-position: center center;
        background-size: cover;
        opacity: 1;
        top: 0px;
        left: 442px;
        overflow: hidden;
    }

    .v2_998 {
        width: 220px;
        height: 33px;
        background: url("../images/v2_998.png");
        background-repeat: no-repeat;
        background-position: center center;
        background-size: cover;
        opacity: 1;
        top: 0px;
        left: 0px;
        overflow: hidden;
    }

    .v2_999 {
        width: 109px;
        color: rgba(40, 41, 46, 1);
        top: 0px;
        left: 55px;
        font-family: Inter;
        font-weight: Medium;
        font-size: 28px;
        opacity: 1;
        text-align: center;
    }

    .v2_1000 {
        width: 220px;
        height: 34px;
        background: url("../images/v2_1000.png");
        background-repeat: no-repeat;
        background-position: center center;
        background-size: cover;
        opacity: 1;
        top: 33px;
        left: 0px;
        overflow: hidden;
    }

    .v2_1001 {
        width: 200px;
        color: rgba(136, 142, 150, 1);
        top: 0px;
        left: 9px;
        font-family: Inter;
        font-weight: Regular;
        font-size: 14px;
        opacity: 1;
        text-align: center;
    }

    .v2_1002 {
        width: 1000px;
        height: 348px;
        background: rgba(98, 91, 246, 1);
        opacity: 0.10000000149011612;
        top: 39px;
        left: 169px;
        border-top-left-radius: 650px;
        border-top-right-radius: 650px;
        border-bottom-left-radius: 650px;
        border-bottom-right-radius: 650px;
        overflow: hidden;
    }

    .pi-pic img {
        width: 100%;
        height: 200px;
        /* Adjust height as needed */
        object-fit: cover;
        /* Ensures images are cropped to fit within the defined size */
    }

    /* Style for price at the top-left corner */
    .pi-price {
        position: absolute;
        top: 10px;
        left: 10px;
        background-color: #0072BC;
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 14px;
        font-weight: bold;
    }

    /* Ensure the price appears on top of the image */
    .pi-pic {
        position: relative;
    }

    .product-big-img {
        width: 100%;
        /* Full width */
        height: 400px;
        /* Adjust the height as needed */
        object-fit: cover;
        /* Ensures image maintains aspect ratio while filling the element */
    }

    /* Style for the thumbnail images */
    .thumb-img {
        width: 100px;
        /* Adjust the width as needed */
        height: 100px;
        /* Adjust the height to keep thumbnails uniform */
        object-fit: cover;
        /* Ensures the image maintains aspect ratio */
    }

    /* Optional: Adjust the thumbnail container if needed */
    .pt {
        margin-right: 5px;
        /* Adjust spacing between thumbnails */
    }
</style>
<!-- Breadcrumb Section Begin -->
<div class="breacrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text product-more">
                    <a href="{{route('main')}}"><i class="fa fa-home"></i> Home</a>
                    <a href="{{route('shop')}}">Shop</a>
                    <span>Detail</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Section Begin -->

<!-- Product Shop Section Begin -->
<section class="product-shop spad page-details">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="product-pic-zoom">
                    <img class="product-big-img" src="{{ asset('storage/product_images/' . unserialize($products->images)[0]) }}" alt="Daadigital">
                    <div class="zoom-icon">
                        <i class="fa fa-search-plus"></i>
                    </div>
                </div>
                <div class="product-thumbs">
                    <div class="product-thumbs-track ps-slider owl-carousel">
                        @foreach (unserialize($products->images) as $image)
                        <div class="pt" data-imgbigurl="{{ asset('storage/product_images/' . $image) }}">
                            <img class="thumb-img" src="{{ asset('storage/product_images/' . $image) }}" alt="Daadigital">
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="product-details">
                    <div class="pd-title">
                        <span>{{ $products->category->category_name }}</span>
                        <h1>{{ $products->productname }}</h1>
                        <a href="#" class="heart-icon"><i class="icon_heart_alt"></i></a>
                    </div>
                    <div class="pd-rating">
                        @for($i=1;$i<=5;$i++) @if($products->getReview->avg('rate')>=$i)
                            <i class="fa fa-star"></i>
                            @else
                            <span class="fa fa-star-o"></span>
                            @endif
                            @endfor
                            <span>({{$products->getReview->avg('rate')}})</span>
                    </div>


                    <form action="{{ route('cart.add', $products->id) }}" method="GET">
                        <div class="product-price">
                            <div>
                                <!-- Radio Buttons for selecting price type with question mark for info -->
                                <label>
                                    <input type="radio" name="price_type" value="0" checked>
                                    Regular Price: $<span id="regular-price">{{ $products->regular_price }}</span>
                                    <a href="javascript:void(0);" onclick="showPriceInfo('0')">?</a>
                                </label>
                                <br>
                                <label>
                                    <input type="radio" name="price_type" value="1">
                                    Extended Price: $<span id="extended-price">{{ $products->extended_price }}</span>
                                    <a href="javascript:void(0);" onclick="showPriceInfo('1')">?</a>
                                </label>
                            </div>
                        </div>


                        @if($products->reskin_price>0)
                        <div>
                            <label>
                                <div class="sma-checkbox" bis_skin_checked="1">
                                    <div class="sma-checkbox-display" bis_skin_checked="1">
                                        <span class="option-name" style="font-size: large;">
                                            <input data-price="{{$products->reskin_price}}" type="checkbox" name="reskin" value="1" id="reskin">
                                            Reskin &amp; Launch service: + ${{$products->reskin_price}}
                                        </span>
                                    </div>
                                </div>
                            </label>
                            <label class="option-desc" for="product_secondary_option_2_2">
                                <ul>
                                    <li class="ql-rendered-bullet-list" data-block-id="block-b9e3936b-a695-4864-8f9f-5eef2cce49f7">
                                        <p>🖌️&nbsp;<strong>Stunning Graphics</strong>: Immerse users with top-tier artwork that you can legally publish.</p>
                                    </li>
                                    <li class="ql-rendered-bullet-list" data-block-id="block-f7cf7cba-dce0-410e-a938-6c0a64eaff12">
                                        <p>📲&nbsp;<strong>Engaging Icons &amp; Screenshots</strong>: Capture attention and entice clicks.</p>
                                    </li>
                                    <li class="ql-rendered-bullet-list" data-block-id="block-1bfc52e1-b5c2-436d-8d4c-02391ad98c21">
                                        <p>💸&nbsp;<strong>Smart Ad Integration</strong>: Unlock revenue potential effortlessly.</p>
                                    </li>
                                    <li class="ql-rendered-bullet-list" data-block-id="block-d35aa460-50d2-4a1a-842b-50f9f9fadf53">
                                        <p>🐞&nbsp;<strong>Friendly Bugs Guarantee</strong>: App functionality with a 3-month warranty.</p>
                                    </li>
                                    <li class="ql-rendered-bullet-list" data-block-id="block-21b17c66-ef21-4893-aa16-0500213e241a">
                                        <p>🏁&nbsp;<strong>Swift Store Submission</strong>: We navigate Appstore/Google Play submission for you.</p>
                                    </li>
                                    <li class="ql-rendered-bullet-list" data-block-id="block-c987ac5d-b7b7-4609-8557-c8504bd83c48">
                                        <p>🧑‍💼&nbsp;<strong>Expert Management</strong>: Your project championed by a dedicated manager.</p>
                                    </li>
                                </ul>
                            </label>
                        </div>
                        @endif
                        <div class="summary">
                            <h5>Summary: $<span id="summary-price">{{ $products->regular_price }}</span></h5>
                        </div>
                        <div class="quantity">
                            <button type="submit" class="primary-btn pd-cart">Add To Cart</button>
                        </div>
                    </form>

                    <!-- Modal structure for price information -->
                    <div id="price-info-modal" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%, -50%); background-color: #fff; padding:20px; border: 1px solid #ccc; z-index: 1000;">
                        <p id="price-info-text"></p>
                        <button onclick="closeModal()">Close</button>
                    </div>

                    <!-- Overlay to darken the background when modal is open -->
                    <div id="modal-overlay" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background-color:rgba(0,0,0,0.5); z-index: 999;" onclick="closeModal()"></div>

                    <ul class="pd-tags">
                        <li><span>CATEGORIES</span>: {{$products->category->category_name}} , {{$products->subcategory->subcategory_name}}</li>
                        <li><span>TAGS</span>: </li>
                    </ul>
                    <div class="pd-share">
                        <div class="pd-social">
                            <a href="#"><i class="ti-facebook"></i></a>
                            <a href="#"><i class="ti-twitter-alt"></i></a>
                            <a href="#"><i class="ti-linkedin"></i></a>
                        </div>
                    </div>
                </div>
                <div class="shared-item_cards-list-image_card_component__attrsWrapper">
                    @php
                    $product = $products;
                    @endphp
                    <ul>
                        @if($product->compatiblebrowsers && !in_array($product->compatiblebrowsers, ['N;', null, '']))
                        <li class="shared-item_cards-attributes_component__attribute">
                            <span class="shared-item_cards-attributes_component__label">Compatible Browser: </span>
                            <span class="shared-item_cards-attributes_component__value">
                                @foreach ($product->compatiblebrowsers as $index => $attribute)
                                {{ $attribute }}@if (!$loop->last),@endif
                                @endforeach
                            </span>
                        </li>
                        @endif

                        @if($product->compatiblewith && !in_array($product->compatiblewith, ['N;', null, '']))
                        <li class="shared-item_cards-attributes_component__attribute">
                            <span class="shared-item_cards-attributes_component__label">Compatible With: </span>
                            <span class="shared-item_cards-attributes_component__value">
                                @foreach ($product->compatiblewith as $index => $attribute)
                                {{ $attribute }}@if (!$loop->last),@endif
                                @endforeach
                            </span>
                        </li>
                        @endif

                        @if($product->framework && !in_array($product->framework, ['N;', null, '']))
                        <li class="shared-item_cards-attributes_component__attribute">
                            <span class="shared-item_cards-attributes_component__label">Framework: </span>
                            <span class="shared-item_cards-attributes_component__value">
                                @if(is_array(unserialize($product->framework)))
                                @foreach (unserialize($product->framework) as $index => $attribute)
                                {{ $attribute }}@if (!$loop->last),@endif
                                @endforeach
                                @else
                                {{ $product->framework }}
                                @endif
                            </span>
                        </li>
                        @endif

                        @if($product->software && !in_array($product->software, ['N;', null, '']))
                        <li class="shared-item_cards-attributes_component__attribute">
                            <span class="shared-item_cards-attributes_component__label">Software Version/Operating System: </span>
                            <span class="shared-item_cards-attributes_component__value">
                                @if(is_array(unserialize($product->software)))
                                @foreach (unserialize($product->software) as $index => $attribute)
                                {{ $attribute }}@if (!$loop->last),@endif
                                @endforeach
                                @else
                                {{ $product->software }}
                                @endif
                            </span>
                        </li>
                        @endif

                        @if($product->download_subcategories && !in_array($product->download_subcategories, ['N;', null, '']))
                        @if($product->sub_category_id == '15')
                        @php
                        $attributes = unserialize($product->download_subcategories);
                        @endphp
                        @foreach ($attributes as $key => $value)
                        <li class="shared-item_cards-attributes_component__attribute">
                            <span class="shared-item_cards-attributes_component__label">{{ $key }}: </span>
                            <span class="shared-item_cards-attributes_component__value">{{ $value }}</span>
                        </li>
                        @endforeach
                        @else
                        <li class="shared-item_cards-attributes_component__attribute">
                            <span class="shared-item_cards-attributes_component__label">Category: </span>
                            <span class="shared-item_cards-attributes_component__value">
                                @if(is_array(unserialize($product->download_subcategories)))
                                @foreach (unserialize($product->download_subcategories) as $index => $attribute)
                                {{ $attribute }}@if (!$loop->last),@endif
                                @endforeach
                                @else
                                {{ $product->download_subcategories }}
                                @endif
                            </span>
                        </li>
                        @endif
                        @endif

                        @if($product->extensions && !in_array($product->extensions, ['N;', null, '']))
                        <li class="shared-item_cards-attributes_component__attribute">
                            <span class="shared-item_cards-attributes_component__label">Files Included: </span>
                            <span class="shared-item_cards-attributes_component__value">
                                @if(is_array(unserialize($product->extensions)))
                                @foreach (unserialize($product->extensions) as $index => $attribute)
                                {{ $attribute }}@if (!$loop->last),@endif
                                @endforeach
                                @else
                                {{ $product->extensions }}
                                @endif
                            </span>
                        </li>
                        @endif
                    </ul>

                    <div class="shared-item_cards-included_files_component__root">
                        File Types Included:
                        <ul>
                            @if(is_array(unserialize($product->extensions)))
                            @foreach (unserialize($product->extensions) as $index => $attribute)
                            <li class="shared-item_cards-included_files_component__fileType">{{ $attribute }}</li>
                            @endforeach
                            @else
                            <li class="shared-item_cards-included_files_component__fileType">{{ $product->extensions }}</li>
                            @endif
                        </ul>
                    </div>


                </div>
            </div>
            <div class="product-tab">
                <div class="tab-item">
                    <ul class="nav" role="tablist">
                        <li>
                            <a class="active" data-toggle="tab" href="#tab-1" role="tab">DESCRIPTION</a>
                        </li>
                        <li>
                            <a data-toggle="tab" href="#tab-2" role="tab">SPECIFICATIONS</a>
                        </li>
                        <li>
                            <a data-toggle="tab" href="#tab-3" role="tab">({{$products->getReview->count()}}) Reviews ({{ceil($products->getReview->avg('rate'))}})</a>
                        </li>
                        <li>
                            <a data-toggle="tab" href="#tab-4" role="tab">Comments ({{$products->allComments->count()}})</a>
                        </li>
                    </ul>
                </div>
                <div class="tab-item-content">
                    <div class="tab-content">
                        <div class="tab-pane fade-in active" id="tab-1" role="tabpanel">
                            <div class="product-content">
                                <div class="row">
                                    <div class="col-lg-7">
                                        <p>{!! $products->description !!}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab-2" role="tabpanel">
                            <div class="specification-table">
                                <table>
                                    @if($products->compatiblebrowsers && !in_array($products->compatiblebrowsers, ['N;', null, '']))
                                    <tr>
                                        <td class="p-category">Compatible Browser</td>
                                        <td>
                                            @foreach ($products->compatiblebrowsers as $index => $attribute)
                                            {{ $attribute }}@if (!$loop->last),@endif
                                            @endforeach
                                        </td>
                                    </tr>
                                    @endif

                                    @if($products->compatiblewith && !in_array($products->compatiblewith, ['N;', null, '']))
                                    <tr>
                                        <td class="p-category">Compatible With</td>
                                        <td>
                                            @foreach ($products->compatiblewith as $index => $attribute)
                                            {{ $attribute }}@if (!$loop->last),@endif
                                            @endforeach
                                        </td>
                                    </tr>
                                    @endif

                                    @if($products->framework && !in_array($products->framework, ['N;', null, '']))
                                    <tr>
                                        <td class="p-category">Framework</td>
                                        <td>
                                            @if(is_array(unserialize($products->framework)))
                                            @foreach (unserialize($products->framework) as $index => $attribute)
                                            {{ $attribute }}@if (!$loop->last),@endif
                                            @endforeach
                                            @else
                                            {{ $products->framework }}
                                            @endif
                                        </td>
                                    </tr>
                                    @endif

                                    @if($products->software && !in_array($products->software, ['N;', null, '']))
                                    <tr>
                                        <td class="p-category">Software Version/Operating System</td>
                                        <td>
                                            @if(is_array(unserialize($products->software)))
                                            @foreach (unserialize($products->software) as $index => $attribute)
                                            {{ $attribute }}@if (!$loop->last),@endif
                                            @endforeach
                                            @else
                                            {{ $products->software }}
                                            @endif
                                        </td>
                                    </tr>
                                    @endif

                                    @if($products->download_subcategories && !in_array($products->download_subcategories, ['N;', null, '']))
                                    @if($products->sub_category_id=='15')
                                    @php
                                    $attributes = unserialize($products->download_subcategories);
                                    @endphp
                                    @foreach ($attributes as $key => $value)
                                    <tr>
                                        <td class="p-category">{{ $key }}</td>
                                        <td>{{ $value }}</td>
                                    </tr>
                                    @endforeach

                                    @else
                                    <tr>
                                        <td class="p-category">Category</td>
                                        <td>
                                            @if(is_array(unserialize($products->download_subcategories)))
                                            @foreach (unserialize($products->download_subcategories) as $index => $attribute)
                                            {{ $attribute }}@if (!$loop->last),@endif
                                            @endforeach
                                            @else
                                            {{ $products->download_subcategories }}
                                            @endif
                                        </td>
                                    </tr>
                                    @endif
                                    @endif

                                    @if($products->extensions && !in_array($products->extensions, ['N;', null, '']))
                                    <tr>
                                        <td class="p-category">Files Included</td>
                                        <td>
                                            @if(is_array(unserialize($products->extensions)))
                                            @foreach (unserialize($products->extensions) as $index => $attribute)
                                            {{ $attribute }}@if (!$loop->last),@endif
                                            @endforeach
                                            @else
                                            {{ $products->extensions }}
                                            @endif
                                        </td>
                                    </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab-3" role="tabpanel">
                            <div class="customer-review-option">
                                <h4>{{$products->getReview->count()}} Reviews {{ceil($products->getReview->avg('rate'))}}</h4>
                                <div class="comment-option">
                                    @foreach($products['getReview'] as $data)
                                    <div class="co-item">
                                        <div class="avatar-pic">
                                            @if($data->user_info['photo'])
                                            <img src="{{asset($data->user_info['photo'])}}" alt="Daadigital">
                                            @else
                                            <img src="{{asset('backend/img/avatar.png')}}" alt="Daadigital">
                                            @endif
                                        </div>
                                        <div class="avatar-text">
                                            <div class="at-rating">
                                                @for($i=1; $i<=5; $i++) @if($data->rate>=$i)
                                                    <i class="fa fa-star"></i>
                                                    @else
                                                    <i class="fa fa-star-o"></i>
                                                    @endif
                                                    @endfor
                                            </div>
                                            <h5>{{$data->user_info['name']}} <span>({{$data->rate}})</span></h5>
                                            <div class="at-reply">{{$data->review}}</div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                                <div class="personal-rating">

                                </div>
                                @auth
                                <div class="leave-comment">
                                    <h4>Write A Review</h4>
                                    <form method="post" action="{{route('review.store',$products->slug)}}">
                                        @csrf
                                        <div class="personal-rating">
                                            <div class="rating">
                                                <input class="star-rating__input" id="star-rating-1" type="radio" name="rate" value="1">
                                                <i class="fa fa-star-o">1</i>
                                                <input class="star-rating__input" id="star-rating-2" type="radio" name="rate" value="2">
                                                <i class="fa fa-star-o">2</i>
                                                <input class="star-rating__input" id="star-rating-3" type="radio" name="rate" value="3">
                                                <i class="fa fa-star-o">3</i>
                                                <input class="star-rating__input" id="star-rating-4" type="radio" name="rate" value="4">
                                                <i class="fa fa-star-o">4</i>
                                                <input class="star-rating__input" id="star-rating-5" type="radio" name="rate" value="5">
                                                <i class="fa fa-star-o">5</i>
                                            </div>
                                        </div>
                                        <div class="row comment-form">
                                            <div class="col-lg-12">
                                                <textarea placeholder="Review" name="review"></textarea>
                                                <button type="submit" class="site-btn">Send Review</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                @endauth
                            </div>
                        </div>
                        <div class="tab-pane fade" id="tab-4" role="tabpanel">
                            <div class="customer-review-option">
                                <h4>Comments ({{$products->allComments->count()}})</h4>
                                <div class="comment-option">
                                    @include('comment', ['comments' => $products->comments, 'product_id' => $products->id, 'depth' => 3])
                                </div>
                                @auth
                                @if(Auth::user()->type=='admin' || $products->uid == Auth::user()->id || $products->orderItems->contains('user_id', Auth::user()->id))
                                <div class="leave-comment">
                                    <h4>Leave A Comment</h4>
                                    <form class="comment-form" id="commentForm" action="{{route('product-comment.store',$products->slug)}}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <textarea placeholder="Messages" name="comment"></textarea>
                                                <input type="hidden" name="product_id" value="{{ $products->id }}" />
                                                <input type="hidden" name="parent_id" id="parent_id" value="" />
                                                <button type="submit" class="site-btn">Message</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Product Shop Section End -->

<!-- Related Products Section End -->
<div class="related-products spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-title">
                    <h3>Related Products</h3>
                </div>
            </div>
        </div>
        <div class="row">
            @php
            $relatedProducts = App\Models\Product::where('status',1)->where('sub_category_id',$products->sub_category_id)->take(4)->get();
            @endphp
            @foreach($relatedProducts as $product)
            <a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}">
                <div class="product-item col-md-3">
                    <div class="pi-pic">
                        @php
                        // Unserialize the 'images' column data
                        $images = unserialize($product->images);
                        @endphp

                        @if (!empty($images) && is_array($images) && count($images) > 0)
                        <img src="{{ asset('storage/product_images/' . $images[0]) }}" alt="Daadigital">
                        @else
                        <!-- Default image if there are no images -->
                        <img src="{{ asset('assets/img/default-image.jpg') }}" alt="No Image">
                        @endif

                        <!-- Price in top-left corner -->
                        <div class="pi-price">
                            @if($product->flash_sale==1)
                            <span style="text-decoration: line-through; color: white;">
                                ${{ $product->regular_price }}
                            </span>
                            <span>
                                ${{ $product->flashsale_price }}
                            </span>
                            @else
                            ${{ $product->regular_price }}
                            @endif
                        </div>

                        <div class="icon">
                            @if($product->isWishlist()) <!-- Check if product is in wishlist for current user -->
                            <a onclick="removeFromWishlist({{ $product->id }})" class="heart-icon active"><i class="icon_heart_alt"></i></a>
                            @else
                            <a onclick="addToWishlist({{ $product->id }})" class="heart-icon"> <i class="icon_heart_alt"></i></a>
                            @endif
                        </div>
                        <ul>
                            <li class="w-icon active"><a href="{{route('cart.add',$product->id)}}"><i class="icon_bag_alt"></i></a></li>
                            <li class="quick-view"><a href="{{$product->url}}" target="_blank">+ Quick View</a></li>
                            <li class="w-icon"><a href="#"><i class="fa fa-random"></i></a></li>
                        </ul>
                    </div>
                    <div class="pi-text">
                        <div class="catagory-name">{{ $product->category->category_name }}</div>
                        <h5>{{ $product->productname }}</h5>
                        <div class="catagory-name">Sales: {{$product->sales}}</div>
                        <div class="catagory-name"><a href="{{route('seller.profile',$product->user->username)}}">{{ $product->user->username }}</a></div>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Related Products Section End -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const regularPriceElement = document.getElementById('regular-price');
        const extendedPriceElement = document.getElementById('extended-price');
        const summaryPriceElement = document.getElementById('summary-price');

        // Function to update summary price
        function updateSummary() {
            let selectedPrice;
            const priceType = document.querySelector('input[name="price_type"]:checked');

            if (priceType) {
                selectedPrice = parseFloat(priceType.nextElementSibling.textContent.replace('$', '').trim());
            } else {
                // Default to regular price if no radio button is checked
                selectedPrice = parseFloat(regularPriceElement.textContent.replace('$', '').trim());
            }

            // Handle reskin checkbox if it is present
            const reskinCheckbox = document.getElementById('reskin');
            if (reskinCheckbox) {
                const reskinPrice = parseFloat(reskinCheckbox.dataset.price);

                if (reskinCheckbox.checked) {
                    selectedPrice += reskinPrice;
                }
            }

            summaryPriceElement.textContent = selectedPrice.toFixed(2);
        }

        // Event listeners for radio buttons
        document.querySelectorAll('input[name="price_type"]').forEach(radio => {
            radio.addEventListener('change', updateSummary);
        });

        // Event listener for checkbox, if it exists
        const reskinCheckbox = document.getElementById('reskin');
        if (reskinCheckbox) {
            reskinCheckbox.addEventListener('change', updateSummary);
        }

        // Initialize the summary price
        updateSummary();
    });
</script>
<script>
    function showPriceInfo(priceType) {
        // Define the messages for each price type
        var infoText = '';
        if (priceType === '0') {
            infoText = `
            <strong>Single License</strong><br>
            This means you can use this code to launch your own product for one time only but after doing complete customization.<br>
            <ul>
                <li>*To integrate the product for one App/Website & Launch</li>
                <li>*To distribute and publish your single website, or publish a single app as binary on App Stores, but distribution or sale of code is forbidden.</li>
                <li>*To launch your commercial product</li>
                <li>*Edit, Enhance & Further develop the code for your product development</li>
            </ul>
        `;
        } else if (priceType === '1') {
            infoText = `
            <strong>Extended or Multiple License</strong><br>
            Extended License means you can customize and launch your commercial or personal product or products, and you can edit the code to resell it, but you cannot sell it "AS IS".<br>
            <ul>
                <li> *To integrate code files in unlimited projects</li>
                <li> *To redistribute or sub-license it in a new project</li>
                <li> *To further develop the products by editing the code base</li>
            </ul>
        `;
        }

        // Set the text in the modal and display it
        document.getElementById('price-info-text').innerHTML = infoText;
        document.getElementById('price-info-modal').style.display = 'block';
        document.getElementById('modal-overlay').style.display = 'block';
    }

    function closeModal() {
        // Close the modal and hide the overlay
        document.getElementById('price-info-modal').style.display = 'none';
        document.getElementById('modal-overlay').style.display = 'none';
    }

    $(document).ready(function() {

        (function($) {
            "use strict";

            $('.btn-reply.reply').click(function(e) {
                e.preventDefault();
                $('.btn-reply.reply').show();

                $('.comment_btn.comment').hide();
                $('.comment_btn.reply').show();

                $(this).hide();
                $('.btn-reply.cancel').hide();
                $(this).siblings('.btn-reply.cancel').show();

                var parent_id = $(this).data('id');
                var html = $('#commentForm');
                $(html).find('#parent_id').val(parent_id);
                $('#commentFormContainer').hide();
                $(this).parents('.comment-list').append(html).fadeIn('slow').addClass('appended');
            });

            $('.comment-list').on('click', '.btn-reply.cancel', function(e) {
                e.preventDefault();
                $(this).hide();
                $('.btn-reply.reply').show();

                $('.comment_btn.reply').hide();
                $('.comment_btn.comment').show();

                $('#commentFormContainer').show();
                var html = $('#commentForm');
                $(html).find('#parent_id').val('');

                $('#commentFormContainer').append(html);
            });

        })(jQuery)
    })
</script>
@endsection