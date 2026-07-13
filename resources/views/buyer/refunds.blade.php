@extends('layouts.buyer')

@section('content')
<style>
    .modal {
        z-index: 1050 !important;
    }

    .modal-backdrop {
        z-index: 1040 !important;
    }
</style>
<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Want to Refund?</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Date Purchased</th>
                            <th>Total Price(90% will be refunded!)</th>
                            <th>Enter Reason</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($purchasedProducts as $item)
                        <tr>
                            <td>{{ $item->product->productname }}</td>
                            <td>{{ $item->created_at }}</td>
                            <td>${{ number_format($item->total_price, 2) }}</td>
                            <form id="refundForm" method="POST" action="{{ route('request.refund') }}">
                                @csrf
                                <input type="hidden" name="order_item_id" id="orderItemId" value="{{$item->id}}">
                                <td> <textarea class="form-control" name="reason" id="refundReason" rows="3" required></textarea></td>
                                <td>
                                   <button class="btn btn-primary downloadButton" type="submit">Refund</button>
                                </td>
                            </form>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Refund History</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Refund Date</th>
                            <th>Order Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($refunds as $item)
                        <tr>
                            <td>{{ $item->orderItem->product->productname }}</td>
                            <td>${{ number_format($item->orderItem->total_price, 2) }}</td>
                            <td>{{ $item->created_at }}</td>
                            <td>{{ $item->orderItem->created_at }}</td>
                            <td>{{$item->status}}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>



@endsection