@extends('layouts.buyer')

@section('content')
<style>
    .card-body {
        padding: 1rem;
    }

    .chart-container {
        position: relative;
        height: 400px;
    }

    .table-responsive {
        margin-bottom: 1rem;
    }

    .list-group-item {
        padding: 0.75rem 1.25rem;
    }

    .list-group-item:nth-child(even) {
        background-color: #f8f9fa;
    }

    .card-header {
        background-color: #343a40;
    }

    .h5 {}
</style>

<div class="container-fluid">
    <div class="card" style="margin-top: 40px;">
        <div class="row">
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div class="banner-img" style="height: 100px; width: 100%; margin-top: 10px; overflow: hidden; text-align: center;">
                    <img @if(isset($user->avatar))src="{{ asset('Profile/'.$user->avatar) }}" @endif alt="" style="max-width: 100%; max-height: 100%;">
                </div>
            </div>
            <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                <div style="margin-top: 10px;">
                    <h5 class="font-15">{{ $user->username }}</h5>
                    <p>{{$user->countries->name}}, Member since {{ $user->created_at->format('Y') }}</p>
                </div>
            </div>
            <div class="col-lg-6 col-md-3 col-sm-6 col-xs-12">
                <div style="margin-top: 10px;">
                    <h6>Total Transactions: {{ $totalTransactions }}</h6>
                    <h6>Average Spend per Transaction: ${{ number_format($averageSpendPerTransaction, 2) }}</h6>
                </div>
            </div>
        </div>
    </div>
    <!-- Purchase History -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5>Purchase History</h5>
                    </div>
                    <div>
                        <h6 class="mt-4">Total Spend: ${{ number_format($totalSpend, 2) }}</h6>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Product Name</th>
                                <th>Date Purchased</th>
                                <th>Total Price</th>
                                <th>Download</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($purchasedProducts as $item)
                            <tr>
                                <td>{{ $item->product->productname }}</td>
                                <td>{{ $item->created_at }}</td>
                                <td>${{ number_format($item->total_price, 2) }}</td>
                                <td><a href="{{ asset($item->product->mainfile) }}" class="btn btn-primary downloadButton">Download</a></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="text-right">
                        <a href="{{ route('downloads') }}" class="btn btn-primary downloadButton">View All</a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Product Interaction -->
    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Product Interaction</h5>
                </div>
                <div class="card-body">
                    <h6>Ratings and Reviews</h6>
                    <ul class="list-group">
                        @foreach ($productRatingsAndReviews as $review)
                        <li class="list-group-item">
                            {{ $review->product->productname }} - {{ $review->rate }} stars - {{ $review->review }}
                        </li>
                        @endforeach
                    </ul>
                    <h6 class="mt-4">Support Tickets</h6>
                    @foreach ($supportTickets as $productId => $tickets)
                    <a href="{{ route('products.details', ['slug' => $tickets->first()->product->slug, 'uniqueidentifier' => $tickets->first()->product->id]) }}">{{ $tickets->first()->product->productname }}</a>

                    <ul class="list-group">
                        @foreach ($tickets as $ticket)
                        <li class="list-group-item">
                            {{ $ticket->comment }}
                            @if ($ticket->replies->isNotEmpty())
                            <ul class="list-group mt-2">
                                @foreach ($ticket->replies as $reply)
                                <li class="list-group-item">
                                    {{ $reply->comment }} (Author Reply)
                                </li>
                                @endforeach
                            </ul>
                            @endif
                        </li>
                        @endforeach
                    </ul>
                    @endforeach

                    <h6 class="mt-4">Wishlist</h6>
                    <ul class="list-group">
                        @foreach ($wishlistItems as $item)
                        <li class="list-group-item">
                            {{ $item->product->productname }}
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5>Recommendations and Trends</h5>
                </div>
                <div class="card-body">
                    <h6>Recommended Products</h6>
                    <ul class="list-group">
                        @foreach ($recommendedProducts as $product)
                        <li class="list-group-item">
                            {{ $product->productname }} - <a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}">View</a>
                        </li>
                        @endforeach
                    </ul>
                    <h6 class="mt-4">Trending Products</h6>
                    <ul class="list-group">
                        @foreach ($trendingProducts as $product)
                        <li class="list-group-item">
                            <a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}">{{ $product->productname }} - {{$product->sales}} Sales</a>
                        </li>
                        @endforeach
                    </ul>
                    <h6 class="mt-4">New Arrivals</h6>
                    <ul class="list-group">
                        @foreach ($newArrivals as $product)
                        <li class="list-group-item">
                            {{ $product->productname }} - <a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}">View</a>
                        </li>
                        @endforeach
                    </ul>
                    <h6 class="mt-4">Special Offers</h6>
                    <ul class="list-group">
                        @foreach ($specialOffers as $product)
                        <li class="list-group-item">
                            {{ $product->productname }} - <a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}">View</a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>



</div>
<script>
    document.querySelectorAll('.downloadButton').forEach(function(button) {
        button.addEventListener('click', function(event) {
            // Prevent the default action, which is to navigate to the href link
            event.preventDefault();

            // Get the file URL from the href attribute
            var fileUrl = this.getAttribute('href');

            // Create a hidden anchor element to trigger the download
            var downloadLink = document.createElement('a');
            downloadLink.href = fileUrl;
            downloadLink.download = fileUrl.split('/').pop(); // Set the filename
            document.body.appendChild(downloadLink);

            // Simulate a click on the anchor element to start the download
            downloadLink.click();

            // Clean up: remove the anchor element from the DOM
            document.body.removeChild(downloadLink);
        });
    });
</script>


@endsection