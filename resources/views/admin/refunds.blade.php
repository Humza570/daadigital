@extends('layouts.admin')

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
                <h5>Refund Requests</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Refund Date</th>
                            <th>Order Date</th>
                            <th>Buyer Name</th>
                            <th>Status</th>
                            <th>Action</th> <!-- New Action Column -->
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($refunds as $item)
                        <tr>
                            <td>{{ $item->orderItem->product->productname }}</td>
                            <td>${{ number_format($item->orderItem->total_price, 2) }}</td>
                            <td>{{ $item->created_at }}</td>
                            <td>{{ $item->orderItem->created_at }}</td>
                            <td>{{ $item->orderItem->user->name }}</td>
                            <td>
                                {{ ucfirst($item->status) }}
                            </td>
                            <td>
                                @if($item->status == 'pending')
                                <a href="{{ route('communications', ['buyer_id' => $item->user_id]) }}" target="_blank" rel="noopener noreferrer">Chat with Buyer</a>
                                <br>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="true">
                                        Select
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a href="#" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('accept-form-{{ $item->id }}').submit();">Accept</a></li>
                                        <li><a href="#" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('reject-form-{{ $item->id }}').submit();">Reject</a></li>
                                    </ul>
                                </div>
                                <form id="accept-form-{{ $item->id }}" action="{{ route('admin.refunds.update', $item->id) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="approved">
                                </form>
                                <form id="reject-form-{{ $item->id }}" action="{{ route('admin.refunds.update', $item->id) }}" method="POST" style="display: none;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="rejected">
                                </form>
                                @else
                                <span class="badge bg-success">{{ ucfirst($item->status) }}</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- Bootstrap CSS (already included in your project) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap JS and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>

@endsection
