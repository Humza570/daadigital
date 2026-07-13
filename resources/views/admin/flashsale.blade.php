@extends('layouts.admin') <!-- Extend your main layout -->

@section('content')
<div class="container mt-5">
    <h2>Set Flash Sale Details</h2>
    <form action="{{ route('make-product-live') }}" method="POST">
        @csrf
        <input type="hidden" name="productId" value="{{ $product->id }}">
          <input type="hidden" name="flashsale" value="1">
        <div class="mb-3">
            <label for="start-date" class="form-label">Start Date</label>
            <input type="date" class="form-control" id="start-date" name="start_date" required>
        </div>

        <div class="mb-3">
            <label for="end-date" class="form-label">End Date</label>
            <input type="date" class="form-control" id="end-date" name="end_date" required>
        </div>

        <div class="mb-3">
            <label for="sale-price" class="form-label">Sale Price</label>
            <input type="number" class="form-control" id="sale-price" name="flashsale_price" step="0.01" required>
        </div>

        <button type="submit" class="btn btn-primary">Save Flash Sale</button>
    </form>
</div>
@endsection
