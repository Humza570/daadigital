@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Reskin Services</h4>
                <div class="card-header-form">
                    <!-- Button to trigger modal -->
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <tr>
                            <th>Buyer Name</th>
                            <th>Product Nmae</th>
                            <th>Reskin Price</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        @foreach($orderItems as $orderItem)
                        <tr>
                            <td>{{ $orderItem->user->name }}</td>
                            <td>{{ $orderItem->product->productname }}</td>
                            <td>${{ $orderItem->reskin_price }}</td>
                            <td>@if($orderItem->reskin_status == 1) Pending @elseif($orderItem->reskin_status == 2) Approved @endif</td>
                            <td>
                                @if($orderItem->reskin_status == 1)
                                <div class="form-group">
                                    <div class="custom-switches-stacked mt-2">
                                        <input type="hidden" name="_token" id="csrf-token" value="{{ csrf_token() }}">
                                        <label class="custom-switch p-0">
                                            <input type="checkbox" class="custom-switch-input status-switch" data-product-id="{{ $orderItem->id }}" @if ($orderItem->reskin_status == 2) checked @endif>
                                            <span class="custom-switch-indicator"></span>
                                        </label>
                                    </div>
                                </div>
                                <a href="{{ route('communications', ['buyer_id' => $orderItem->user_id]) }}" target="_blank" rel="noopener noreferrer">Chat with Buyer</a>
                                @elseif($orderItem->reskin_status == 2)
                                <a href="{{ route('communications', ['buyer_id' => $orderItem->user_id]) }}" target="_blank" rel="noopener noreferrer">Chat with Buyer</a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </table>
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
            var orderitem = $(this).data('product-id');
            var status = $(this).prop('checked') ? 2 : 1; // Use jQuery's .prop() to get the checked state
            var csrfToken = $('#csrf-token').val();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            $.ajax({
                url: '{{ route('reskin-update') }}',
                type: 'POST',
                data: {
                    orderitem: orderitem,
                    status: status
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Reskin Services and Launch',
                        text: 'The status has been successfully updated.',
                        timer: 3000,
                        showConfirmButton: false
                    });
                    location.reload();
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
    });
</script>

@endsection