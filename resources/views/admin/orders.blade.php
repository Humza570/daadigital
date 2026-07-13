@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-12">
        <form method="GET" action="{{ route('orders.list') }}">
            <div class="row">
                <div class="col-md">
                    <div class="form-group">
                        <label for="start_date">Start Date</label>
                        <input type="date" id="start_date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                    </div>
                </div>
                <div class="col-md">
                    <div class="form-group">
                        <label for="end_date">End Date</label>
                        <input type="date" id="end_date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                    </div>
                </div>
                <div class="col-md">
                    <div class="form-group">
                        <label for="search">Search</label>
                        <input type="text" id="search" name="search" class="form-control" placeholder="Search by Order ID or Buyer Name" value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md">
                    <button type="submit" class="btn btn-primary mt-4">Filter</button>
                </div>
            </div>
        </form>
        <div class="card">

            <div class="card-header">
                <h4>Orders ({{ $orders->count() }})</h4>
                <div class="card-header-form">

                    <div class="row">
                        <div class="col-md">
                            <h5>Total Sales: ${{ number_format($totalSalesRevenue, 2) }}</h5>
                        </div>
                        <div class="col-md">
                            <h5>Seller: ${{ number_format($revenueSplit->seller_revenue, 2) }}</h5>
                        </div>
                        <div class="col-md">
                            <h5>Platform: ${{ number_format($revenueSplit->platform_revenue, 2) }}</h5>
                        </div>
                        <div class="col-md">
                            <h5>Reskin: ${{ number_format($revenueSplit->reskin_revenue, 2) }}</h5>
                        </div>
                        <div class="col-md">
                            <h5>Tax: ${{ number_format($tax, 2) }}</h5>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Buyer Name</th>
                                <th>Order ID</th>
                                <th>Tax Price</th>
                                <th>Seller Revenue</th>
                                <th>Commission</th>
                                <th>Reskin Price</th>
                                <th>Total Price</th>
                                <th>Order Date</th>
                                <th>Print</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $order)
                            <tr data-toggle="collapse" data-target="#order-{{ $order->id }}" class="clickable">
                                <td>{{ $order->user->name }}</td>
                                <td>{{ $order->order_no }}</td>
                                <td>${{ $order->vat_price }}</td>
                                <td>
                                    ${{ number_format($order->items->where('status', 'complete')->sum('seller_amount'), 2) }}
                                </td>
                                <td>
                                    ${{ number_format($order->items->where('status', 'complete')->sum('commission'), 2) }}
                                </td>
                                <td>
                                    ${{ number_format($order->items->where('status', 'complete')->sum('reskin_price'), 2) }}
                                </td>
                                <td>${{ number_format($order->items->where('status', 'complete')->sum('total_price'), 2) }}</td>
                                <td>{{ \Carbon\Carbon::parse($order->updated_at)->format('d M Y') }}</td>
                                <td><a href="{{ route('generatepdf', ['order_id' => $order->id]) }}">Download</a></td>
                            </tr>

                            <!-- Collapsible row for items -->
                            <tr id="order-{{ $order->id }}" class="collapse">
                                <td colspan="8">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th>Product Name</th>
                                                    <th>Quantity</th>
                                                    <th>License Type</th>
                                                    <th>Seller Revenue</th>
                                                    <th>Commission</th>
                                                    <th>Reskin Price</th>
                                                    <th>Total Price</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($order->items as $item)
                                                <tr>
                                                    <td>{{ $item->product->productname }}</td>
                                                    <td>{{ $item->quantity }}</td>
                                                    <td>{{ $item->type == 1 ? 'Extended License' : 'Regular License' }}</td>
                                                    <td>${{ number_format($item->seller_amount, 2) }}</td>
                                                    <td>${{ number_format($item->commission, 2) }}</td>
                                                    <td>${{ number_format($item->reskin_price, 2) }}</td>
                                                    <td>${{ number_format($item->total_price, 2) }}</td>
                                                    <td style="color: {{ $item->status === 'refund' ? 'red' : 'green' }}">
                                                        {{ ucfirst($item->status) }}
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
        </div>
    </div>
</div>
@endsection