@extends('layouts.admin')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-primary text-white">My Earnings</div>
                <div class="card-body">
                    <p>Total Earnings: <strong>${{ number_format($totalEarningsOverTime, 2) }}</strong></p>
                    <p>Pending Payouts: <strong>${{ number_format($pendingPayouts, 2) }}</strong></p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-info text-white">In Progress Earnings</div>
                <div class="card-body">
                    <p>Payments under inquiry: <strong>${{ number_format($inProgressEarnings, 2) }}</strong></p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-warning text-white">Payments Schedule</div>
                <div class="card-body">
                    <p>Frequency: <strong>{{ ucfirst($paymentSchedule['frequency']) }}</strong></p>
                    <p>Payment Method: <strong>{{ $paymentSchedule['method'] }}</strong></p>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-success text-white">Transactions</div>
        <div class="card-body">
            <ul class="nav nav-tabs" id="transactionsTabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="recent-transactions-tab" data-toggle="tab" href="#recent-transactions" role="tab" aria-controls="recent-transactions" aria-selected="true">Recent Transactions</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="input-transactions-tab" data-toggle="tab" href="#input-transactions" role="tab" aria-controls="input-transactions" aria-selected="false">Input Transactions</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="pending-transactions-tab" data-toggle="tab" href="#pending-transactions" role="tab" aria-controls="pending-transactions" aria-selected="false">Pending Transactions</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="earning-breakdown-tab" data-toggle="tab" href="#earning-breakdown" role="tab" aria-controls="earning-breakdown" aria-selected="false">Earning Breakdown</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="payouts-tab" data-toggle="tab" href="#payouts" role="tab" aria-controls="payouts" aria-selected="false">Payouts</a>
                </li>
            </ul>
            <div class="tab-content mt-3">
                <div class="tab-pane fade show active" id="recent-transactions" role="tabpanel" aria-labelledby="recent-transactions-tab">
                    <ul class="list-group">
                        @foreach($recentTransactions as $transaction)
                        <li class="list-group-item"> ${{ number_format($transaction->amount, 2) }} on {{ $transaction->updated_at->format('M d, Y h:i A') }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="tab-pane fade" id="input-transactions" role="tabpanel" aria-labelledby="input-transactions-tab">
                    <ul class="list-group">
                        @foreach($inputTransactions as $transaction)
                        <li class="list-group-item">Order ID: {{ $transaction->order->order_no }} - ${{ number_format($transaction->total_amount, 2) }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="tab-pane fade" id="pending-transactions" role="tabpanel" aria-labelledby="pending-transactions-tab">
                    <ul class="list-group">
                        @foreach($pendingTransactions as $transaction)
                        <li class="list-group-item"> ${{ number_format($transaction->amount, 2) }} on {{ $transaction->updated_at->format('M d, Y h:i A') }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="tab-pane fade" id="earning-breakdown" role="tabpanel" aria-labelledby="earning-breakdown-tab">
                    <ul class="list-group">
                        @foreach($pendingTransactions as $transaction)
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product Name</th>
                                    <th>Total Earnings</th>
                                    <th>Total Sales</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($earningsBreakdown as $product)
                                <tr>
                                    <td>{{ $product->productname }}</td>
                                    <td>${{ number_format($product->orderItems->sum('seller_amount'), 2) }}</td>
                                    <td>{{ $product->orderItems->count() }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @endforeach
                    </ul>
                </div>
                <div class="tab-pane fade" id="payouts" role="tabpanel" aria-labelledby="payouts-tab">
                    <ul class="list-group">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($payouts as $payout)
                                <tr>
                                    <td>{{ $payout->created_at->format('d-m-Y') }}</td>
                                    <td>${{ number_format($payout->amount, 2) }}</td>
                                    <td>{{ ucfirst($payout->status) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white">Payment Settings</div>
        <div class="card-body">
            @if($paymentMethodDetails)
            <div class="table-responsive">
                <table class="table table-striped">
                    <tbody>
                        <tr>
                            <th>Bank Name</th>
                            <td>{{ $paymentMethodDetails->bank_name }}</td>
                        </tr>
                        <tr>
                            <th>Account Holder</th>
                            <td>{{ $paymentMethodDetails->account_holdername }}</td>
                        </tr>
                        <tr>
                            <th>Account Number</th>
                            <td>{{ $paymentMethodDetails->account_number }}</td>
                        </tr>
                        <tr>
                            <th>IBAN</th>
                            <td>{{ $paymentMethodDetails->account_iban }}</td>
                        </tr>
                        <tr>
                            <th>Date of Birth</th>
                            <td>{{ $paymentMethodDetails->dob }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            @else
            <p>No payment details available.</p>
            @endif
        </div>
    </div>





    <!-- 4. Reports and Analytics -->
    <div class="card mb-4">
        <div class="card-body">
            <h2>Sales Trends</h2>
            <canvas id="salesTrendsChart"></canvas>

            <!-- Table for Date and Earnings -->
            <table class="table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Earnings</th>
                    </tr>
                </thead>
                <tbody id="earningsTableBody">
                    <!-- Table rows will be dynamically populated -->
                </tbody>
            </table>

            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                const salesData = @json($salesTrends);

                // Process the sales data for Chart.js
                const labels = salesData.map(item => {
                    // Format the date to dd-mm-yyyy
                    const date = new Date(item.created_at);
                    return `${date.getDate().toString().padStart(2, '0')}-${(date.getMonth() + 1).toString().padStart(2, '0')}-${date.getFullYear()}`;
                });

                const earnings = salesData.map(item => item.seller_amount || 0); // Use total_earnings from sales data

                const ctx = document.getElementById('salesTrendsChart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Earnings',
                            data: earnings,
                            borderColor: 'rgba(75, 192, 192, 1)',
                            backgroundColor: 'rgba(75, 192, 192, 0.2)',
                            fill: true,
                            tension: 0.1
                        }]
                    },
                    options: {
                        scales: {
                            x: {
                                title: {
                                    display: true,
                                    text: 'Date'
                                }
                            },
                            y: {
                                title: {
                                    display: true,
                                    text: 'Earnings($)'
                                }
                            }
                        }
                    }
                });

                // Populate the table with data
                const tableBody = document.getElementById('earningsTableBody');
                salesData.forEach(item => {
                    const date = new Date(item.created_at);
                    const formattedDate = `${date.getDate().toString().padStart(2, '0')}-${(date.getMonth() + 1).toString().padStart(2, '0')}-${date.getFullYear()}`;
                    const earnings = item.seller_amount || 0;

                    const row = document.createElement('tr');
                    row.innerHTML = `<td>${formattedDate}</td><td> $${earnings}</td>`;
                    tableBody.appendChild(row);
                });
            </script>
        </div>
    </div>




    @endsection