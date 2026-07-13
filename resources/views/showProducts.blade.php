@extends('layouts.layout')
@section('content')
<style>
    .product-image {
        width: 200px;
        /* Set your desired width */
        height: 200px;
        /* Set your desired height */
        object-fit: cover;
        /* Ensures the image covers the area without stretching */
    }
</style>
<!-- Breadcrumb Section Begin -->
<div class="breacrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text">
                    <a href="{{ route('main') }}"><i class="fa fa-home"></i> Home</a>
                    <span>Shop</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Section End -->

<!-- Product Shop Section Begin -->
<section class="product-shop spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-md-6 col-sm-8 order-2 order-lg-1 produts-sidebar-filter">
                <!-- Category Filter -->
                <div class="filter-widget">
                    <h4 class="fw-title">Categories</h4>
                    <ul class="filter-catagories">
                        @if (Route::currentRouteName() == 'categories.products' || Route::currentRouteName() == 'maincategories.products' )
                        @foreach ($categories as $category)
                        <li><a href="{{ route('categories.products', ['slug' => $category->slug]) }}">
                                {{ $category->subcategory_name }}
                            </a></li>
                        @endforeach
                        @else
                        @foreach (\App\Models\Category::all() as $category)
                        <li><a href="{{ route('maincategories.products', ['slug' => $category->slug]) }}">
                                {{ $category->category_name }}
                            </a></li>
                        @endforeach
                        @endif
                    </ul>
                </div>

                <!-- Price Range Filter -->
                <div class="filter-widget">
                    <h4 class="fw-title">Price</h4>
                    <div class="filter-range-wrap">
                        <div class="range-slider">
                            <div class="price-input">
                                <input type="text" id="minamount" placeholder="Min">
                                <input type="text" id="maxamount" placeholder="Max">
                            </div>
                        </div>
                        <div class="price-range ui-slider ui-corner-all ui-slider-horizontal ui-widget ui-widget-content" data-min="0" data-max="1000">
                            <div class="ui-slider-range ui-corner-all ui-widget-header"></div>
                            <span tabindex="0" class="ui-slider-handle ui-corner-all ui-state-default"></span>
                            <span tabindex="0" class="ui-slider-handle ui-corner-all ui-state-default"></span>
                        </div>
                    </div>
                    <a href="#" class="filter-btn" onclick="applyFilters()">Filter</a>
                </div>

                <!-- Tags Filter -->
                <div class="filter-widget">
                    <h4 class="fw-title">Tags</h4>
                    <div class="fw-tags">
                        @foreach ($products as $product)
                        @php
                        // Unserialize the 'inputtags' column data
                        $tagsArray = unserialize($product->inputtags);

                        // Check if unserialization was successful and $tagsArray is an array
                        $tags = is_array($tagsArray) ? explode(',', $tagsArray[0]) : [];
                        @endphp

                        @if (!empty($tags))
                        @foreach ($tags as $tag)
                        <a href="#">{{ $tag }}</a>
                        @endforeach
                        @else
                        No tags available
                        @endif
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-9 order-1 order-lg-2">
                <!-- Sorting and Viewing Options -->
                <div class="product-show-option">
                    <div class="row">
                        <div class="search-index_content__searchResultHeader">
                            <div class="search-index_content__headerRightSideContainer">
                                <div class="search-index_content__headerRightSide">
                                    <div class="search-sort_pills_component__root">
                                        <div class="search-sort_pills_component__sortButtonRow">
                                            @foreach(['Best sellers', 'Newest', 'Best rated', 'Trending', 'Price'] as $sortOption)
                                            <a href="#" class="search-sort_pills_component__sortButton {{ request('sort') == $sortOption ? 'search-sort_pills_component__selected' : '' }}" data-analytics-element-id="sort" data-analytics-element-label="{{ $sortOption }}" rel="nofollow" onclick="applySort('{{ $sortOption }}')">
                                                {{ $sortOption }}
                                            </a>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product List -->
                <div class="product-list">
                    <div class="row">
                        @foreach ($products as $product)
                        <div class="shared-item_cards-card_component__root">
                            <div class="shared-item_cards-list-image_card_component__root">
                                <div class="shared-item_cards-list-image_card_component__contentWrapper shared-item_cards-list-image_card_component__landscapeImage">
                                    <a class="shared-item_cards-list-image_card_component__itemLinkOverlay" href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}"></a>
                                    <div class="shared-item_cards-list-image_card_component__imageWrapper">
                                        <div class="shared-item_cards-preview_image_component__carousel shared-item_cards-preview_image_component__singleImage" style="padding-bottom: 50.847457627118644%">
                                            <a class="shared-item_cards-preview_image_component__imageLink" href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}">
                                                @php
                                                // Unserialize the 'images' column data
                                                $images = unserialize($product->images);
                                                @endphp

                                                @if (!empty($images) && is_array($images) && count($images) > 0)
                                                <img src="{{ asset('storage/product_images/' . $images[0]) }}" alt="Daadigital" class="product-image">
                                                @else
                                                <!-- Default image if there are no images -->
                                                <img src="{{ asset('assets/img/default-image.jpg') }}" alt="No Image" class="product-image">
                                                @endif
                                            </a>
                                        </div>

                                        <div class="shared-item_cards-list-image_card_component__gradient" style="padding-top: 50.847457627118644%;">
                                            <div class="shared-item_cards-list-image_card_component__buttons">

                                                @if($product->isWishlist()) <!-- Check if product is in wishlist for current user -->
                                                <a onclick="removeFromWishlist({{ $product->id }})" class="heart-icon active"><i class="icon_heart_alt"></i></a>
                                                @else
                                                <a onclick="addToWishlist({{ $product->id }})" class="heart-icon"> <i class="icon_heart_alt"></i></a>
                                                @endif


                                            </div>
                                        </div>
                                    </div>

                                    <div class="shared-item_cards-list-image_card_component__detailsWrapper">
                                        <h3 class="shared-item_cards-item_name_component__root">
                                            <a class="shared-item_cards-item_name_component__itemNameLink" tabindex="0" href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}">{{ $product->productname }}</a>
                                        </h3>

                                        <div>
                                            <div class="shared-item_cards-author_category_component__root">
                                                <i>by</i>
                                                <a href="{{route('seller.profile',$product->user->username)}}" class="shared-item_cards-author_category_component__link" rel="nofollow">
                                                    {{ $product->user->username }}
                                                </a>
                                                in
                                                <a href="{{ route('categories.products', ['slug' => $category->slug]) }}" class="shared-item_cards-author_category_component__link">
                                                    {{ $product->subcategory->subcategory_name }}
                                                </a>
                                            </div>

                                        </div>
                                        <div class="shared-item_cards-list-image_card_component__attrsWrapper">
                                            @if($product->extensions !='N;')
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
                                            @endif
                                        </div>
                                    </div>
                                    <div class="shared-item_cards-list-image_card_component__priceWrapper">
                                        <div class="shared-item_cards-list-image_card_component__info">
                                            <div class="shared-item_cards-list-image_card_component__favAndCollections">
                                                <div class="icon">
                                                    @if($product->isWishlist()) <!-- Check if product is in wishlist for current user -->
                                                    <a onclick="removeFromWishlist({{ $product->id }})" class="heart-icon active"><i class="icon_heart_alt"></i></a>
                                                    @else
                                                    <a onclick="addToWishlist({{ $product->id }})" class="heart-icon"> <i class="icon_heart_alt"></i></a>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="shared-item_cards-price_component__root">
                                                <span role="group" aria-label="promotional price" class="shared-item_cards-price_component__promoPrice"> @if($product->flash_sale==1)
                                                    <span style="text-decoration: line-through; color: red;">
                                                        ${{ $product->regular_price }}
                                                    </span>
                                                    <span style="color: green;">
                                                        ${{ $product->flashsale_price }}
                                                    </span>
                                                    @else
                                                    ${{ $product->regular_price }}
                                                    @endif</span>
                                            </div>

                                            <div class="shared-item_cards-list-image_card_component__ratingWrapper"></div>
                                            <div class="shared-item_cards-sales_component__root">
                                                {{$product->sales}} Sales
                                            </div>

                                            <div class="shared-item_cards-list-image_card_component__lastUpdated shared-item_cards-list-image_card_component__tinyText">
                                                Last updated: {{ $product->updated_at->format('d M y') }}
                                            </div>
                                        </div>
                                        <div class="shared-item_cards-list-image_card_component__coverWrapper">
                                            <a class="shared-item_cards-add_to_cart_button_component__root shared-item_cards-add_to_cart_button_component__compact" role="button" title="Add to cart" aria-label="Add to cart" href="{{route('cart.add',$product->id)}}" rel="nofollow">
                                                <span class="icon_bag_alt">
                                                    <svg width="100%" height="100%">
                                                        <use xlink:href="/storefront/assets/icon_spritesheet-f6681e837aa64f7d66888c6082f81eaf79ab4d26ac5dfb502549ed602e1d1f5e.svg#cart"></use>
                                                    </svg>

                                                </span>
                                            </a>

                                            <a href="{{$product->url}}" class="shared-item_cards-preview_button_with_analytics_component__root" target="_blank" rel="noopener">
                                                Live Preview
                                            </a>

                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Product Shop Section End -->

<script>
    function applyFilters() {
        var minPrice = $('#minamount').val();
        var maxPrice = $('#maxamount').val();
        var url = new URL(window.location.href);
        url.searchParams.set('minprice', minPrice);
        url.searchParams.set('maxprice', maxPrice);
        window.location.href = url.href;
    }

    function applySort(sort) {
        var url = new URL(window.location.href);
        url.searchParams.set('sort', sort);
        window.location.href = url.href;
    }
</script>
@endsection