@extends('layouts.layout')
@section('content')
<div class="container">
    <div class="product-list" style="margin-top: 30px;">
        @if ($products->isEmpty())
        <div class="card">
            <div class="card-body">
                <p>You have not bought any products. <a href="{{route('shop')}}">Click here to buy</a>.</p>
            </div>
        </div>
        @else
        <div class="row">
            @foreach ($products as $product)
            <div class="col-lg-12">
                <div class="product-item">
                    <div class="row">
                        <div class="col-lg-3">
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
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="pi-text">
                                <a href="#">
                                    <h5>{{ $product->productname }}</h5>
                                </a>
                                <div class="product-price">
                                    <a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}">Renew Support</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <a href="{{ Str::startsWith($product->mainfile, 'http') ? $product->mainfile : asset($product->mainfile) }}" class="btn btn-primary" id="downloadButton">
                                Download
                            </a>

                        </div>
                    </div>
                </div>
            </div>
            <script>
                document.getElementById("downloadButton").addEventListener("click", function(event) {
                    // Prevent the default action, which is to navigate to the href link
                    event.preventDefault();

                    // Get the file URL from the href attribute
                    var fileUrl = this.getAttribute("href");

                    // Create a hidden anchor element to trigger the download
                    var downloadLink = document.createElement("a");
                    downloadLink.href = fileUrl;
                    downloadLink.download = fileUrl.split("/").pop(); // Set the filename
                    document.body.appendChild(downloadLink);

                    // Simulate a click on the anchor element to start the download
                    downloadLink.click();

                    // Clean up: remove the anchor element from the DOM
                    document.body.removeChild(downloadLink);
                });
            </script>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection