@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>New Sellers</h4>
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
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Country</th>
                                    <th>Create At</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                                @foreach ($sellers as $seller)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $seller->name }}</td>
                                    <td>{{ $seller->email }}</td>
                                    <td>{{ $seller->countries->name }}</td>
                                    <td>{{ $seller->created_at->format('d-m-Y') }}</td>
                                    <td>
                                        @if($seller->email_verified_at)
                                        <span class="text-success">Email Verified</span>
                                        @else
                                        <span class="text-danger">Email Not Verified Yet</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="form-group">
                                            <div class="custom-switches-stacked mt-2">
                                                <input type="hidden" name="_token" id="csrf-token" value="{{ csrf_token() }}">
                                                <label class="custom-switch p-0">
                                                    <input type="checkbox" class="custom-switch-input status-switch" data-seller-id="{{ $seller->id }}" @if ($seller->status == 1) checked @endif>
                                                    <span class="custom-switch-indicator"></span>
                                                </label>
                                            </div>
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
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
<script>
    $(document).ready(function() {
        $('.status-switch').on('change', function() {
            var sellerId = $(this).data('seller-id');
            var status = $(this).prop('checked') ? 1 : 0; // Use jQuery's .prop() to get the checked state
            var csrfToken = $('#csrf-token').val();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                }
            });

            $.ajax({
                url: '{{ route('sellerstatus') }}',
                type: 'POST',
                data: {
                    sellerId: sellerId,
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
                    location.reload();
                },
                error: function(xhr, status, error) {
                    console.log('Error updating status');
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Error updating status.',
                    });
                    location.reload();
                }
            });
        });
    });
</script>




@endsection