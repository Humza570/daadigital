@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Commission List</h2>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Seller Name</th>
                    <th>Total Earning</th>
                    <th>Total Withdraw</th>
                    <th>Pending Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pendingPayouts as $userId => $payout)
                <tr data-toggle="collapse" data-target="#order-{{ $userId }}" class="clickable">
                    <td>{{ $payout['name'] }}</td>
                    <td>${{ number_format($payout['total_sell_amount'], 2) }}</td>
                    <td>${{ number_format($payout['total_withdraw_amount'], 2) }}</td>
                    <td>${{ number_format($payout['pending_amount'], 2) }}</td>
                </tr>
                <tr id="order-{{ $userId }}" class="collapse">
                    <td colspan="4">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Product Name</th>
                                        <th>Quantity</th>
                                        <th>Total Amount</th>
                                        <th>Seller Commission</th>
                                        <th>Order Date</th>
                                        <th>Order Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($payout['order_items'] as $orderItem)
                                    <tr>
                                        <td>{{ $orderItem->product->productname }}</td>
                                        <td>{{ $orderItem->quantity }}</td>
                                        <td>${{ number_format((($orderItem->total_price/1.12)-$orderItem->reskin_price), 2) }}</td>
                                        <td>${{ number_format($orderItem->seller_amount, 2) }}</td>
                                        <td>{{ \Carbon\Carbon::parse($orderItem->created_at)->format('D, d-m-Y') }}</td>
                                        <td style="color: {{ $orderItem->status === 'refund' ? 'red' : 'green' }}">
                                            {{ ucfirst($orderItem->status) }}
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection