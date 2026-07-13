@extends('layouts.layout')
@section('content')

<style>
    .banner {
        background-color: #1a1a1a;
        color: white;
        padding: 30px;
        text-align: center;
        border-radius: 10px;
    }

    .banner h1 {
        font-size: 24px;
        font-weight: bold;
        color: white;
    }

    .banner h1 span {
        color: #7f58ff;
    }

    .banner p {
        margin: 10px 0 20px;
    }

    .banner .btn {
        background-color: #3e3c8e;
        color: white;
        border: none;
        padding: 10px 20px;
        font-size: 16px;
        border-radius: 25px;
    }

    .banner .btn:hover {
        background-color: #5b59d1;
    }
</style>

<!-- Blog Section Begin -->
<div class="container">
    <div class="row">
        <div class="col-lg-12 col-md-5">
            <div class="blog__sidebar">
                @foreach ($blogCategories as $category)
                <div class="blog__sidebar__item">
                    <h4>{{ $category->subcategory_name }}</h4>
                    <div class="blog__sidebar__recent">
                        <div class="row">
                            @foreach ($category->posts as $blog)
                            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                                <a href="{{ route('blogs.details', ['slug' => $blog->post_slug]) }}" class="blog__sidebar__recent__item">
                                    <div class="blog__sidebar__recent__item__pic">
                                        <img src="{{ asset('images/post_images/thumbnails/thumbnail_200x200_' . $blog->featured_image) }}" alt="Daadigital" width="70">
                                    </div>
                                    <p class="text-primary">{{ $blog->subCategory->subcategory_name }}</p>
                                    <div class="blog__sidebar__recent__item__text">
                                        <h6>{{ $blog->post_title }}</h6>
                                        <p>by {{ $blog->author->username }}  &bull; <span>{{ $blog->created_at->format('M d, Y') }}</span></p>
                                    </div>
                                </a>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
<!-- Blog Section End -->

<!-- Blog Section Begin -->
<div class="container">
    <div class="row">
        <div class="col-lg-12 col-md-5">
            <div class="blog__sidebar">
                <div class="blog__sidebar__item">
                    <h4>Recent News</h4>
                    <div class="blog__sidebar__recent">
                        <div class="row">
                            @foreach ($blogs as $blog)
                            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                                <a href="{{ route('blogs.details', ['slug' => $blog->post_slug]) }}" class="blog__sidebar__recent__item">
                                    <div class="blog__sidebar__recent__item__pic">
                                        <img src="{{ asset('images/post_images/thumbnails/thumbnail_200x200_' . $blog->featured_image) }}" alt="{{ $blog->post_title }}" width="70">
                                    </div>
                                    <p class="text-primary">{{ $blog->subCategory->subcategory_name }}</p>
                                    <div class="blog__sidebar__recent__item__text">
                                        <h6>{{ $blog->post_title }}</h6>
                                        <p>by {{ $blog->author->username }} &bull; <span>{{ $blog->created_at->format('M d, Y') }}</span></p>
                                    </div>
                                </a>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Blog Section End -->



<div class="container mt-5">
    <div class="banner">
        <h1>People like you make over <span>$1M per year</span></h1>
        <p>Start your business for free, no credit card required.</p>
        <a class="btn" href="{{route('register')}}">Sell now</a>
    </div>
</div>
@endsection