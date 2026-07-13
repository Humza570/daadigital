@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Payout History</h4>
                <div class="card-header-form">
                    <!-- Button to trigger modal -->
                    <a href="{{route('withdrawrequest.form')}}" class="btn btn-primary">Add Request</a>
                    <a href="{{route('payout_methods.create')}}" class="btn btn-secondary">Update Payout Method</a>
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <tr>
                            <th>Amount</th>
                            <th>Payout Method</th>
                            <th>Date Processed</th>
                            <th>Status</th>
                        </tr>
                        @foreach($withdraws as $withdraw)
                        <tr>
                            <td>${{$withdraw->amount}}</td>
                            <td>Paypal to
                                <?php
                                // Split the string by the "<br>" tag
                                $parts = explode("<br>", $withdraw->payout_method);

                                // Output each part separately
                                foreach ($parts as $part) {
                                    echo $part . "<br>";
                                }
                                ?>

                            </td>
                            <td>{{ \Carbon\Carbon::parse($withdraw->updated_at)->format('d M Y') }}</td>
                            <td>{{$withdraw->status}}</td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- The Modal -->
<div class="modal" id="withdrawalModal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">
                <h4 class="modal-title">Withdrawal Request</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <!-- Modal body -->
            <div class="modal-body">
                <!-- Withdrawal Request Form -->
                <form action="{{ route('request.withdrawal') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="amount">Withdrawal Amount:</label>
                        <input type="number" name="amount" id="amount" class="form-control" min="0" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Request Withdrawal</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection