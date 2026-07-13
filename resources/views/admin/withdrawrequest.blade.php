@extends('layouts.admin')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4>Withdrawal Requests</h4>
                <div class="card-header-form">
                    <!-- Button to trigger modal -->
                </div>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <tr>
                            <th>Seller</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Payout Method</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                        @foreach($withdraws as $withdraw)
                        <tr>
                            <td>{{ $withdraw->user->name }}</td>
                            <td>${{ $withdraw->amount }}</td>
                            <td>{{ \Carbon\Carbon::parse($withdraw->created_at)->format('d M Y') }}</td>
                            <td>Account Holder Name: {{$withdraw->user->payoutMethod->account_holdername}} <br> Bank Name: {{$withdraw->user->payoutMethod->bank_name}} <br> IBAN: {{$withdraw->user->payoutMethod->account_iban}} </td>
                            <td>{{ ucfirst($withdraw->status) }}</td>
                            <td>
                                <form id="withdrawalForm" action="{{ route('handle.withdrawal', $withdraw->id) }}" method="POST">
                                    @csrf
                                    <select id="statusSelect" name="status" class="form-control">
                                        <option value="">Select</option>
                                        <option value="approved">Approve</option>
                                        <option value="rejected">Reject</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.getElementById('statusSelect').addEventListener('change', function() {
        document.getElementById('withdrawalForm').submit();
    });
</script>
@endsection