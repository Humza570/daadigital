@extends('layouts.layout')
@section('content')

<!-- Breadcrumb Section Begin -->
<div class="breacrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text product-more">
                    <a href="{{ route('main') }}"><i class="fa fa-home"></i> Home</a>
                    <a href="{{ route('shop') }}">Shop</a>
                    <span>Shopping Cart</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Section Begin -->

<!-- Shopping Cart Section Begin -->
<section class="shopping-cart spad">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="cart-table">
                    <table>
                        <thead>
                            <tr>
                                <th class="p-name">Product Name</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Reskin & Launch Service</th>
                                <th>Total</th>
                                <th><a href="{{ route('cart.remove', 'all') }}"><i class="ti-close"></i></a></th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($cartItems))
                            @foreach($cartItems as $cartItem)
                            <tr>
                                <form  action="{{ route('cart.update', $cartItem->id) }}" method="POST">
                                    @csrf
                                    @method('post')
                                    <td class="cart-title first-row">
                                        <h5>{{ $cartItem->product->productname }}</h5> License: <label>
                                            <input type="radio" name="price_type" value="0" {{ $cartItem->type == 0 ? 'checked' : '' }}>
                                            Regular
                                        </label>
                                        <label>
                                            <input type="radio" name="price_type" value="1" {{ $cartItem->type == 1 ? 'checked' : '' }}>
                                            Extended
                                        </label>
                                    </td>
                                    <td class="p-price first-row"> $ @if($cartItem->type == 0) @if($cartItem->product->flash_sale==1)
                                        {{$cartItem->product->flashsale_price;}}
                                        @else
                                        {{$cartItem->product->regular_price}}
                                        @endif
                                        @else {{ $cartItem->product->extended_price }} @endif
                                    </td>
                                    <td class="qua-col first-row">
                                        <div class="quantity">
                                            <div class="pro-qty">
                                                <input type="text" name="quantity" value="{{ $cartItem->quantity }}" @if($cartItem->type == 0) data-regular-price="{{ $cartItem->product->regular_price }}" @else data-regular-price="{{ $cartItem->product->extended_price }}" @endif >
                                            </div>
                                        </div>
                                        <button type="submit" class="primary-btn up-cart">Update</button>
                                    </td>
                                </form>
                                <td class="total-price first-row">$ {{$cartItem->reskin_price}}</td>
                                <td class="total-price first-row">$ @if($cartItem->type == 0)
                                    @if($cartItem->product->flash_sale==1)
                                    {{($cartItem->quantity * $cartItem->product->flashsale_price) + $cartItem->reskin_price}}
                                    @else
                                    {{($cartItem->quantity * $cartItem->product->regular_price) + $cartItem->reskin_price}}

                                    @endif @else {{ ($cartItem->product->extended_price*$cartItem->quantity) + $cartItem->reskin_price}} @endif
                                </td>
                                <td class="close-td first-row"><a href="{{ route('cart.remove', $cartItem->id) }}"><i class="ti-close"></i></a></td>
                            </tr>
                            <script>
                                $('input[name="type_{{ $cartItem->id }}"]').change(function() {
                                    var cartItemId = {
                                        {
                                            $cartItem->id
                                        }
                                    };
                                    var newType = $(this).val();

                                    $.ajax({
                                        url: "{{ route('update.cartItem.type') }}",
                                        method: 'POST',
                                        data: {
                                            cartItemId: cartItemId,
                                            newType: newType,
                                            _token: '{{ csrf_token() }}'
                                        },
                                        success: function(response) {
                                            location.reload();
                                        },
                                        error: function(xhr) {
                                            // Handle error
                                        }
                                    });
                                });
                            </script>
                            @endforeach
                            @else
                            <a href="{{route('main')}}" class="primary-btn continue-shop">Continue shopping</a>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col-lg-4">
                        <div class="cart-buttons">
                            <a href="{{route('main')}}" class="primary-btn continue-shop">Continue shopping</a>
                        </div>
                    </div>
                    <div class="col-lg-4 offset-lg-4">
                        <div class="proceed-checkout">
                            <ul>
                                <li class="cart-total">Sub Total <span>${{$totalprice}}</span></li>
                                <li class="cart-total">VAT Tax(12%) <span>${{(($totalprice * 12)/100)}}</span></li>
                                <li class="cart-total">Total<span>${{(($totalprice * 12)/100)+$totalprice}}</span></li>
                            </ul>
                            <a href="{{route('checkout')}}" class="proceed-btn">PROCEED TO CHECK OUT</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Shopping Cart Section End -->

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var quantityInputs = document.querySelectorAll('.pro-qty input');

        quantityInputs.forEach(function(input) {
            var regularPrice = parseFloat(input.dataset.regularPrice);

            input.addEventListener('input', function() {
                var quantity = parseInt(input.value);
                if (!isNaN(quantity)) {
                    var totalPrice = quantity * regularPrice;
                    var row = input.closest('tr');
                    row.querySelector('.total-price').textContent = '$' + totalPrice.toFixed(2);
                }
            });
        });
    });
</script>

@endsection