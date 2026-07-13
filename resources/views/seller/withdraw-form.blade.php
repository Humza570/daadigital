@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Total Balance: ${{ $balance }}</div>

                <div class="card-body">

                    <form action="{{ route('request.withdrawal') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="amount">Withdrawal Amount:</label>
                            <input type="number" name="amount" id="amount" class="form-control" min="1" max="{{ $balance }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Request Withdrawal</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection