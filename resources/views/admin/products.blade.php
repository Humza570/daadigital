@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-12 mb-2">
            <a href="{{route('addproduct')}}" class="btn btn-success float-left btn-lg p-2">Add Product</a>
        </div>
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Products</h4>
                    <div class="card-header-form">
                        <form>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search">
                                <div class="input-group-btn">
                                    <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <tbody>
                                <tr>
                                    <th>#</th>
                                    <th>Category</th>
                                    <th>Sub Category</th>
                                    <th>Product Name</th>
                                    <th>URL</th>
                                    <th>Price</th>
                                    @if(Auth::check() && Auth::user()->type=='seller')
                                    <th>Listing</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                    @endif
                                    @if(Auth::check() && Auth::user()->type=='admin')
                                    <th>Status</th>
                                    <th>Top Selling</th>
                                    <th>Flash Sale</th>
                                    <th>Featured</th>
                                    <th>Free</th>
                                    <th>Action</th>
                                    @endif
                                </tr>
                                @foreach ($products as $product)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $product->category->category_name }}</td>
                                    <td>{{ $product->subcategory->subcategory_name }}</td>
                                    <td>{{ $product->productname }}</td>
                                    <td>{{ $product->url }}</td>
                                    <td><b>Regular Price:</b>{{ $product->regular_price }}<br>
                                        <b>Extended Price:</b>{{ $product->extended_price }}
                                    </td>
                                    @if(Auth::check() && Auth::user()->type=='seller')
                                    <td>@if($product->featured==1)Featured @endif @if($product->top_sell==1) , Top Selling @endif @if($product->flash_sale==1) , Flash Sale @endif @if($product->weekly_free==1) , Freemuim @endif</td>
                                    <td>@if($product->status==1)Aprroved @else Pending @endif</td>
                                    <td><a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}" target="_blank" class="btn float-left mx-1 px-1"><i class="fas fa-eye"></i></a>
                                    <a href="{{route('EditProduct',$product->id)}}" class="btn float-left mx-1 px-1"><i class="fas fa-edit"></i></a></td>
                                    @endif
                                    @if(Auth::check() && Auth::user()->type=='admin')
                                    <td>
                                        <div class="form-group">
                                            <div class="custom-switches-stacked mt-2">
                                                <input type="hidden" name="_token" id="csrf-token" value="{{ csrf_token() }}">
                                                <label class="custom-switch p-0">
                                                    <input type="checkbox" class="custom-switch-input status-switch" data-product-id="{{ $product->id }}" @if ($product->status == 1) checked @endif>
                                                    <span class="custom-switch-indicator"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group">
                                            <div class="custom-switches-stacked mt-2">
                                                <input type="hidden" name="_token" id="csrf-token" value="{{ csrf_token() }}">
                                                <label class="custom-switch p-0">
                                                    <input type="checkbox" class="custom-switch-input topselling-switch" data-product-id="{{ $product->id }}" @if ($product->top_sell == 1) checked @endif>
                                                    <span class="custom-switch-indicator"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group">
                                            <div class="custom-switches-stacked mt-2">
                                                <input type="hidden" name="_token" id="csrf-token" value="{{ csrf_token() }}">
                                                <label class="custom-switch p-0">
                                                    <input type="checkbox" class="custom-switch-input flashsale-switch" data-product-id="{{ $product->id }}" @if ($product->flash_sale == 1) checked @endif>
                                                    <span class="custom-switch-indicator"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group">
                                            <div class="custom-switches-stacked mt-2">
                                                <input type="hidden" name="_token" id="csrf-token" value="{{ csrf_token() }}">
                                                <label class="custom-switch p-0">
                                                    <input type="checkbox" class="custom-switch-input featured-switch" data-product-id="{{ $product->id }}" @if ($product->featured == 1) checked @endif>
                                                    <span class="custom-switch-indicator"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="form-group">
                                            <div class="custom-switches-stacked mt-2">
                                                <input type="hidden" name="_token" id="csrf-token" value="{{ csrf_token() }}">
                                                <label class="custom-switch p-0">
                                                    <input type="checkbox" class="custom-switch-input weeklyfree-switch" data-product-id="{{ $product->id }}" @if ($product->weekly_free == 1) checked @endif>
                                                    <span class="custom-switch-indicator"></span>
                                                </label>
                                            </div>
                                        </div>
                                    </td>

                                    <td> <a href="{{ route('products.details', ['slug' => $product->slug, 'uniqueidentifier' => $product->id]) }}" target="_blank" class="btn float-left mx-1 px-1"><i class="fas fa-eye"></i></a>
                                        <a href="{{route('EditProduct',$product->id)}}" class="btn float-left mx-1 px-1"><i class="fas fa-edit"></i></a>
                                        @if ((Auth::user()->type == 'admin'))
                                        <a href="{{route('DeleteProduct',$product->id)}}" class="btn float-left mx-1 px-1"><i class="fas fa-trash"></i></a>
                                        @endif
                                    </td>
                                    @endif
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
    $(document).ready(function() {
        $('.status-switch').on('change', function() {
            var productId = $(this).data('product-id');
            var status = $(this).prop('checked') ? 1 : 0; // Use jQuery's .prop() to get the checked state
            var csrfToken = $('#csrf-token').val();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            $.ajax({
                url: '{{ route('make-product-live') }}',
                type: 'POST',
                data: {
                    productId: productId,
                    status: status
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Status Updated',
                        text: 'The status has been successfully updated.',
                        timer: 3000,
                        showConfirmButton: false
                    });
                },
                error: function(xhr, status, error) {
                    console.log('Error updating status');
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error updating status.',
                    });
                }
            });
        });

        $('.topselling-switch').on('change', function() {
            var productId = $(this).data('product-id');
            var topselling = $(this).prop('checked') ? 1 : 0; // Use jQuery's .prop() to get the checked state
            var csrfToken = $('#csrf-token').val();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            $.ajax({
                url: '{{ route('make-product-live') }}',
                type: 'POST',
                data: {
                    productId: productId,
                    topselling: topselling
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Top Selling Updated',
                        text: 'The Top Selling has been successfully updated.',
                        timer: 3000,
                        showConfirmButton: false
                    });
                },
                error: function(xhr, status, error) {
                    console.log('Error updating Top selling');
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error updating top selling.',
                    });
                }
            });
        });
        $('.flashsale-switch').on('change', function() {
    var productId = $(this).data('product-id');
    var flashsale = $(this).prop('checked') ? 1 : 0;

    if (flashsale === 1) {
        // Redirect to the flash sale settings page
        var url = '{{ route("flashsale-settings", ":productId") }}';
        url = url.replace(':productId', productId);
        window.location.href = url;
    } else {
        // Handle turning off the flash sale directly via AJAX
        var csrfToken = $('#csrf-token').val();

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        });

        $.ajax({
            url: '{{ route('make-product-live') }}',
            type: 'POST',
            data: {
                productId: productId,
                flashsale: flashsale
            },
            success: function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Flash Sale Updated',
                    text: 'The Flash Sale has been turned off successfully.',
                    timer: 3000,
                    showConfirmButton: false
                });
            },
            error: function(xhr, status, error) {
                console.log('Error updating Flash Sale');
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Error updating Flash Sale.',
                });
            }
        });
    }
});



        $('.featured-switch').on('change', function() {
            var productId = $(this).data('product-id');
            var featured = $(this).prop('checked') ? 1 : 0; // Use jQuery's .prop() to get the checked state
            var csrfToken = $('#csrf-token').val();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            $.ajax({
                url: '{{ route('make-product-live') }}',
                type: 'POST',
                data: {
                    productId: productId,
                    featured: featured
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Featured Updated',
                        text: 'The featured status has been successfully updated.',
                        timer: 3000,
                        showConfirmButton: false
                    });
                },
                error: function(xhr, status, error) {
                    console.log('Error updating featured status');
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error updating featured status.',
                    });
                }
            });
        });
        $('.weeklyfree-switch').on('change', function() {
            var productId = $(this).data('product-id');
            var weeklyfree = $(this).prop('checked') ? 1 : 0; // Use jQuery's .prop() to get the checked state
            var csrfToken = $('#csrf-token').val();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            $.ajax({
                url: '{{ route('make-product-live') }}',
                type: 'POST',
                data: {
                    productId: productId,
                    weeklyfree: weeklyfree
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Weekly Free',
                        text: 'The Product Status About Free is Updated.',
                        timer: 3000,
                        showConfirmButton: false
                    });
                },
                error: function(xhr, status, error) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error updating Weekly Free status.',
                    });
                }
            });
        });
    });
</script>




@endsection