@extends('layouts.layout')
@section('content')
<style>
    .nav-tabs .nav-link {
        background-color: transparent;
        color: #007bff;
        border: 1px solid transparent;
        border-radius: 0;
    }

    .nav-tabs .nav-link.active {
        background-color: #fff;
        color: #495057;
        border-color: #dee2e6 #dee2e6 #fff;
    }

    .nav-tabs .nav-link:hover {
        background-color: #f8f9fa;
        color: #0056b3;
    }

    .card {
        border: 1px solid #ddd;
        border-radius: 5px;
        overflow: hidden;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .card-img {
        width: 100%;
        height: auto;
        object-fit: cover;
    }

    .card-body {
        padding: 15px;
    }

    .pd-rating i {
        color: #ffcc00;
    }

    .pd-rating .fa-star-o {
        color: #ddd;
    }
</style>
<div class="container">
    <div class="card" style="margin-top: 40px;">
        <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="banner-img" style="height: 100px; width: 100%; margin-top: 10px; overflow: hidden; text-align: center;">
                    <img alt="Daadigital" @if(isset($user->avatar)) src="{{ asset('Profile/'.$user->avatar) }}" @endif alt="" style="max-width: 100%; max-height: 100%;" >
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div style="margin-top: 10px;">
                    <h5 class="font-15">{{ $user->username }}</h5>
                    <p>{{$user->countries->name}}, Member since {{ $user->created_at->format('Y') }}</p>
                    @if(Auth::check())
                    @if(Auth::user()->followings()->where('following_id', $user->id)->exists())
                    <form action="{{ route('unfollow', $user->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger">Unfollow</button>
                    </form>
                    @else
                    <form action="{{ route('follow', $user->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary">Follow</button>
                    </form>
                    @endif
                    @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Login to Follow</a>
                    @endif

                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="card-content" style="margin-top: 10px;">
                    <h5 class="font-18">Author Rating</h5>
                    <div class="pd-rating">
                        @for($i=1; $i<=5; $i++) @if($authorrating>= $i)
                            <i class="fa fa-star"></i>
                            @else
                            <i class="fa fa-star-o"></i>
                            @endif
                            @endfor
                            <span class="rating-number">({{$authorrating}})</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="card-content" style="margin-top: 10px;">
                    <h5 class="font-18">Sales</h5>
                    <p class="sales-number">{{$sales}}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-tabs" style="margin-top: 20px;">
        <li class="nav-item">
            <a class="nav-link active" data-toggle="tab" href="#profile">Profile</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#portfolio">Portfolio</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#followers">Followers</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-toggle="tab" href="#following">Following</a>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content">
        <!-- Profile Tab -->
        <div id="profile" class="container tab-pane active">
            @if (isset($user->homepage_image))
            <div class="image-container" style="height: 400px; max-width: 100%; margin-top: 20px;">
                <img src="{{ asset('HomePage/'.$user->homepage_image) }}" alt="Daadigital" style="max-width: 100%; max-height: 100%;">
            </div>
            @endif
            <h3>{{ $user->profile_heading }}</h3>
            <p>{{ $user->profile_text }}</p>
        </div>

        <!-- Portfolio Tab -->
        <div id="portfolio" class="container tab-pane fade">
            <div class="product-list" style="margin-top: 30px;">
                <div class="row">
                    @foreach ($products as $product)
                    <div class="col-lg-4 col-sm-6">
                        <a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}">
                            <div class="product-item">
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
                                    <div class="icon">
                                        @if($product->isWishlist())
                                        <!-- Check if product is in wishlist for current user -->
                                        <a onclick="removeFromWishlist({{ $product->id }})" class="heart-icon active"><i class="icon_heart_alt"></i></a>
                                        @else
                                        <a onclick="addToWishlist({{ $product->id }})" class="heart-icon"> <i class="icon_heart_alt"></i></a>
                                        @endif
                                    </div>
                                    <ul>
                                        <li class="w-icon active"><a href="{{route('cart.add',$product->id)}}"><i class="icon_bag_alt"></i></a></li>
                                        <li class="quick-view"><a href="{{$product->url}}">+ Quick View</a></li>
                                        <li class="w-icon"><a href="#"><i class="fa fa-random"></i></a></li>
                                    </ul>
                                </div>
                                <div class="pi-text">
                                    <div class="catagory-name">{{ $product->category->category_name }}</div>
                                    <a href="#">
                                        <h5>{{ $product->productname }}</h5>
                                    </a>
                                    <div class="catagory-name">Sales: {{$product->sales}}</div>
                                    <div class="catagory-name"><a href="{{route('seller.profile',$product->user->username)}}">{{ $product->user->username }}</a></div>
                                    <div class="product-price">
                                        ${{ $product->regular_price }}
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Followers Tab -->
        <div id="followers" class="container tab-pane fade">
            <div class="row">
                @foreach($user->followers as $follower)
                <div class="col-md-12">
                    <div class="card" style="margin-top: 20px;">
                        <div class="row no-gutters">
                            <div class="col-md-4">
                                <img src="{{ asset('Profile/' . $follower->avatar) }}" class="card-img" alt="Follower Image">
                                <br>
                                <br>
                                @if(Auth::check())
                                @if(Auth::user()->followings()->where('following_id', $follower->id)->exists())
                                <form action="{{ route('unfollow', $follower->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">Unfollow</button>
                                </form>
                                @else
                                <form action="{{ route('follow', $follower->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">Follow</button>
                                </form>
                                @endif
                                @else
                                <a href="{{ route('login') }}" class="btn btn-primary">Login to Follow</a>
                                @endif
                            </div>
                            <div class="col-md-8">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $follower->username }}</h5>
                                    <p class="card-text">Member since: {{ $follower->created_at->format('Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Following Tab -->
        <div id="following" class="container tab-pane fade">
            <div class="row">
                @foreach($user->followings as $following)
                <div class="col-md-12">
                    <div class="card" style="margin-top: 20px;">
                        <div class="row no-gutters">
                            <!-- Left Side: Image -->
                            <div class="col-md-4">
                                <img src="{{ asset('Profile/' . $following->avatar) }}" class="card-img" alt="Image" style="max-width: 100%; height: auto;" alt="Daadigital">
                                <br>
                                <br>
                                @if(Auth::check())
                                @if(Auth::user()->followings()->where('following_id', $following->id)->exists())
                                <form action="{{ route('unfollow', $following->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">Unfollow</button>
                                </form>
                                @else
                                <form action="{{ route('follow', $following->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary">Follow</button>
                                </form>
                                @endif
                                @else
                                <a href="{{ route('login') }}" class="btn btn-primary">Login to Follow</a>
                                @endif
                            </div>
                            <!-- Center: Items, Followers, Member Since -->
                            <div class="col-md-4 d-flex align-items-center">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $following->username }}</h5>
                                    <p class="card-text">
                                        {{ $following->products->count() }} Items<br>
                                        {{ $following->followers->count() }} Followers<br>
                                        Member since: {{ $following->created_at->format('Y') }}
                                    </p>
                                </div>
                            </div>
                            <!-- Right Side: Sales, Stars, Rating -->
                            <div class="col-md-4 d-flex align-items-center">
                                <div class="card-body text-right">
                                    <p class="card-text">
                                        {{ $following->getTotalSalesAttribute() }}<br>
                                        Sales<br>
                                    <div class="pd-rating">
                                        @for($i=1; $i<=5; $i++) @if($following->getAverageRatingAttribute() >= $i)
                                            <i class="fa fa-star"></i>
                                            @else
                                            <i class="fa fa-star-o"></i>
                                            @endif
                                            @endfor
                                            <span class="rating-number">({{ $following->getTotalRating() }})</span>
                                    </div>
                                    </p>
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
@endsection