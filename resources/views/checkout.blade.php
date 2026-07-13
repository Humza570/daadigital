@extends('layouts.layout')
@section('content')
<!-- Breadcrumb Section Begin -->
<div class="breacrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="breadcrumb-text product-more">
                    <a href="{{route('main')}}"><i class="fa fa-home"></i> Home</a>
                    <a href="{{route('shop')}}">Shop</a>
                    <span>Check Out</span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Breadcrumb Section Begin -->

<!-- Shopping Cart Section Begin -->
<section class="checkout-section spad">
    <div class="container">
        <form method="POST" action="{{ route('checkout.placeOrder') }}" class="checkout-form">
            @csrf
            <div class="row">
                <div class="col-lg-6">
                    <div class="checkout-content">
                        <a href="{{route('login')}}" class="content-btn">Click Here To Login</a>
                    </div>
                    <h4>Biiling Details</h4>
                    <div class="row">
                        <div class="col-lg-6">
                            <label for="fir">First Name<span>*</span></label>
                            <input type="text" id="fir" name="first_name" @if($billing) value="{{$billing->first_name}}" @endif required>
                        </div>
                        <div class="col-lg-6">
                            <label for="last">Last Name<span>*</span></label>
                            <input type="text" id="last" name="last_name" @if($billing) value="{{$billing->last_name}}" @endif required>
                        </div>
                        <div class="col-lg-12">
                            <label for="cun-name">Company Name</label>
                            <input type="text" id="cun-name" name="company_name" @if($billing) value="{{$billing->company_name}}" @endif>
                        </div>
                        <div class="col-lg-12">
                            <label for="cun">Country<span>*</span></label>
                            <input type="text" id="cun" name="country" @if($billing) value="{{$billing->country}}" @endif required>
                        </div>
                        <div class="col-lg-12">
                            <label for="street">Street Address<span>*</span></label>
                            <input type="text" id="street" name="street_address" class="street-first" @if($billing) value="{{$billing->street_address}}" @endif required>
                        </div>
                        <div class="col-lg-12">
                            <label for="zip">Postcode / ZIP (optional)</label>
                            <input type="text" id="zip" name="postcode" @if($billing) value="{{$billing->postcode}}" @endif>
                        </div>
                        <div class="col-lg-12">
                            <label for="town">Town / City<span>*</span></label>
                            <input type="text" id="town" name="town_city" required @if($billing) value="{{$billing->town_city}}" @endif>
                        </div>
                        <div class="col-lg-6">
                            <label for="email">Email Address<span>*</span></label>
                            <input type="text" id="email" name="email" required @if($billing) value="{{$billing->email}}" @endif>
                        </div>
                        <div class="col-lg-6">
                            <label for="phone">Phone<span>*</span></label>
                            <input type="text" id="phone" name="phone" required @if($billing) value="{{$billing->phone}}" @endif>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="checkout-content">
                        <input type="text" placeholder="Enter Your Coupon Code" id="code" name="code">
                    </div>
                    <div class="place-order">
                        <h4>Your Order</h4>
                        <div class="order-total">
                            <ul class="order-table">
                                <li>Product <span>Total</span></li>
                                @foreach($cartItems as $cartItem)
                                <li class="fw-normal">{{ $cartItem->product->productname }} x {{ $cartItem->quantity }} @if($cartItem->reskin_price>0)  (+ ${{$cartItem->reskin_price}})Reskin @endif  <span>$ @if($cartItem->type == 0) @if($cartItem->product->flash_sale==1)
                                    {{($cartItem->quantity * $cartItem->product->flashsale_price) + $cartItem->reskin_price}}
                                    @else
                                    {{($cartItem->quantity * $cartItem->product->regular_price) + $cartItem->reskin_price}}

                                    @endif @else {{ ($cartItem->quantity * $cartItem->product->extended_price) + $cartItem->reskin_price }} @endif</span></li>
                                @endforeach
                                <li class="total-price">Sub Total <span>${{$totalprice}}</span></li>
                                <li class="total-price">VAT Tax(12%) <span>${{(($totalprice * 12)/100)}}</span></li>
                                <li class="total-price">Total<span>${{(($totalprice * 12)/100)+$totalprice}}</span></li>
                                <input type="hidden" id="total_amount" name="total_amount" value="{{$totalprice}}"> 
                            </ul>
                            <div class="payment-check">
                                <div class="pc-item">
                                    <label for="pc-paypal">
                                        *Payment with Paypal
                                    </label>
                                </div>
                            </div>
                            <div class="order-btn">
                                <button type="submit" class="site-btn place-btn">Place Order</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
<!-- Shopping Cart Section End -->
@endsection