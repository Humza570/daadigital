@extends('layouts.admin')

@section('content')
<style>
    /* ==========================================================================
       Daadigital Admin — Seller / Developer Dashboard
       (same design system as the main analytics dashboard)
       ========================================================================== */

    .dd-admin {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        color: #1a1a2e;
    }

    .dd-admin * { box-sizing: border-box; }

    .dd-admin-header {
        margin: 24px 0 26px;
    }

    .dd-admin-header h1 {
        font-size: 24px;
        font-weight: 800;
        color: #1a1a2e;
        margin-bottom: 4px;
        letter-spacing: -0.5px;
    }

    .dd-admin-header p {
        color: #6c6c80;
        font-size: 14px;
        margin: 0;
    }

    /* ---------- KPI strip ---------- */
    .dd-kpi-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }

    .dd-kpi-card {
        background: #fff;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 16px rgba(20,20,50,0.06);
        border: 1px solid #F0F0F7;
        position: relative;
        overflow: hidden;
    }

    .dd-kpi-card .dd-kpi-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        color: #fff;
        margin-bottom: 14px;
    }

    .dd-kpi-card .dd-kpi-value {
        font-size: 22px;
        font-weight: 800;
        color: #1a1a2e;
        letter-spacing: -0.5px;
        line-height: 1.1;
    }

    .dd-kpi-card .dd-kpi-label {
        font-size: 12.5px;
        color: #6c6c80;
        font-weight: 600;
        margin-top: 4px;
    }

    .dd-kpi-icon.purple { background: linear-gradient(120deg,#6C5CE7,#A66CFF); }
    .dd-kpi-icon.pink    { background: linear-gradient(120deg,#FF3D81,#FF6B35); }
    .dd-kpi-icon.green   { background: linear-gradient(120deg,#00C48C,#00E0A4); }
    .dd-kpi-icon.blue    { background: linear-gradient(120deg,#2E86FF,#5DA8FF); }
    .dd-kpi-icon.orange  { background: linear-gradient(120deg,#FF9A3D,#FFD36E); }
    .dd-kpi-icon.dark    { background: linear-gradient(120deg,#1B0F3A,#3D1A6B); }

    /* ---------- Section cards ---------- */
    .dd-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #F0F0F7;
        box-shadow: 0 4px 16px rgba(20,20,50,0.05);
        margin-bottom: 24px;
        overflow: hidden;
    }

    .dd-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 18px 22px;
        border-bottom: 1px solid #F0F0F7;
    }

    .dd-card-header .dd-ico {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: rgba(108,92,231,0.1);
        color: #6C5CE7;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .dd-card-header h5 {
        font-size: 15.5px;
        font-weight: 800;
        color: #1a1a2e;
        margin: 0;
    }

    .dd-card-body {
        padding: 22px;
    }

    .dd-stat-inline {
        display: flex;
        flex-wrap: wrap;
        gap: 24px;
        margin-bottom: 18px;
    }

    .dd-stat-inline .stat {
        min-width: 140px;
    }

    .dd-stat-inline .stat .num {
        font-size: 20px;
        font-weight: 800;
        color: #1a1a2e;
    }

    .dd-stat-inline .stat .lbl {
        font-size: 12.5px;
        color: #6c6c80;
        font-weight: 600;
    }

    .dd-chart-container {
        position: relative;
        height: 320px;
    }

    .dd-sub-title {
        font-size: 13px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #6c6c80;
        margin: 22px 0 12px;
    }

    .dd-sub-title:first-child { margin-top: 0; }

    /* ---------- Clean list rows ---------- */
    .dd-list {
        list-style: none;
        margin: 0;
        padding: 0;
    }

    .dd-list li {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 4px;
        border-bottom: 1px solid #F5F5FA;
        font-size: 13.5px;
        color: #1a1a2e;
    }

    .dd-list li:last-child { border-bottom: none; }

    .dd-list .dd-rank {
        width: 26px;
        height: 26px;
        border-radius: 8px;
        background: #F0F0F7;
        color: #6C5CE7;
        font-weight: 800;
        font-size: 11.5px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .dd-list li:nth-child(1) .dd-rank { background: linear-gradient(120deg,#FFD36E,#FF9A3D); color: #fff; }
    .dd-list li:nth-child(2) .dd-rank { background: linear-gradient(120deg,#D6D6E6,#A0A0B8); color: #fff; }
    .dd-list li:nth-child(3) .dd-rank { background: linear-gradient(120deg,#E0A66C,#C77D3D); color: #fff; }

    .dd-list .dd-list-text {
        flex: 1;
        min-width: 0;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .dd-list .dd-list-value {
        font-weight: 800;
        color: #6C5CE7;
        font-size: 12.5px;
        white-space: nowrap;
        background: rgba(108,92,231,0.08);
        padding: 3px 10px;
        border-radius: 20px;
    }

    .dd-list .dd-list-value.green { color: #00A876; background: rgba(0,196,140,0.1); }
    .dd-list .dd-list-value.pink { color: #FF3D81; background: rgba(255,61,129,0.1); }
    .dd-list .dd-list-value.orange { color: #C77D22; background: rgba(255,154,61,0.14); }
    .dd-list .dd-list-value.red { color: #FF3D57; background: rgba(255,61,87,0.1); }

    .dd-plain-stat {
        font-size: 13.5px;
        color: #4a4a5e;
        margin-bottom: 4px;
    }

    .dd-plain-stat strong { color: #1a1a2e; }

    /* ---------- Support ticket threads ---------- */
    .dd-ticket-group {
        margin-bottom: 22px;
        padding-bottom: 18px;
        border-bottom: 1px solid #F0F0F7;
    }

    .dd-ticket-group:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }

    .dd-ticket-product-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-weight: 800;
        font-size: 14px;
        color: #6C5CE7 !important;
        margin-bottom: 10px;
    }

    .dd-ticket-product-link:hover { text-decoration: underline; }

    .dd-ticket {
        background: #F7F7FB;
        border-radius: 12px;
        padding: 12px 14px;
        margin-bottom: 10px;
        font-size: 13.5px;
        color: #1a1a2e;
    }

    .dd-ticket:last-child { margin-bottom: 0; }

    .dd-reply-list {
        list-style: none;
        margin: 10px 0 0;
        padding: 10px 0 0 16px;
        border-left: 2px solid #E4E4F0;
    }

    .dd-reply {
        background: #fff;
        border: 1px solid #ECECF5;
        border-radius: 10px;
        padding: 9px 12px;
        margin-bottom: 8px;
        font-size: 13px;
        color: #4a4a5e;
    }

    .dd-reply:last-child { margin-bottom: 0; }

    .dd-reply .tag {
        display: inline-block;
        font-size: 10.5px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        color: #6C5CE7;
        background: rgba(108,92,231,0.1);
        padding: 2px 8px;
        border-radius: 10px;
        margin-left: 8px;
        vertical-align: middle;
    }
</style>

<div class="dd-admin">
    <div class="container-fluid">

        <div class="dd-admin-header">
            <h1>Seller Dashboard</h1>
            <p>Your sales, products, earnings and customer interactions at a glance.</p>
        </div>

        <!-- Quick KPI strip -->
        <div class="dd-kpi-row">
            <div class="dd-kpi-card">
                <div class="dd-kpi-icon purple"><i class="fa fa-dollar"></i></div>
                <div class="dd-kpi-value">${{ number_format($totalSalesRevenue, 2) }}</div>
                <div class="dd-kpi-label">Total Sales Revenue</div>
            </div>
            <div class="dd-kpi-card">
                <div class="dd-kpi-icon pink"><i class="fa fa-cube"></i></div>
                <div class="dd-kpi-value">{{ $numberOfProductsSold }}</div>
                <div class="dd-kpi-label">Products Sold</div>
            </div>
            <div class="dd-kpi-card">
                <div class="dd-kpi-icon green"><i class="fa fa-money"></i></div>
                <div class="dd-kpi-value">${{ number_format($totalEarningsOverTime, 2) }}</div>
                <div class="dd-kpi-label">Total Earnings</div>
            </div>
            <div class="dd-kpi-card">
                <div class="dd-kpi-icon orange"><i class="fa fa-clock-o"></i></div>
                <div class="dd-kpi-value">${{ number_format($pendingPayouts, 2) }}</div>
                <div class="dd-kpi-label">Pending Payouts</div>
            </div>
            <div class="dd-kpi-card">
                <div class="dd-kpi-icon blue"><i class="fa fa-comments"></i></div>
                <div class="dd-kpi-value">{{ $responseRate }}</div>
                <div class="dd-kpi-label">Response Rate</div>
            </div>
            <div class="dd-kpi-card">
                <div class="dd-kpi-icon dark"><i class="fa fa-bolt"></i></div>
                <div class="dd-kpi-value">{{ $responseTime }}s</div>
                <div class="dd-kpi-label">Avg Response Time</div>
            </div>
        </div>

        <!-- Sales Performance -->
        <div class="row">
            <div class="col-md-12">
                <div class="dd-card">
                    <div class="dd-card-header">
                        <span class="dd-ico"><i class="fa fa-line-chart"></i></span>
                        <h5>Sales Overview</h5>
                    </div>
                    <div class="dd-card-body">
                        <div class="dd-stat-inline">
                            <div class="stat">
                                <div class="num">${{ number_format($totalSalesRevenue, 2) }}</div>
                                <div class="lbl">Total Sales Revenue</div>
                            </div>
                            <div class="stat">
                                <div class="num">{{ $numberOfProductsSold }}</div>
                                <div class="lbl">Number of Products Sold</div>
                            </div>
                        </div>
                        <div class="dd-chart-container">
                            <canvas id="salesTrendsChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="dd-card">
                    <div class="dd-card-header">
                        <span class="dd-ico"><i class="fa fa-star"></i></span>
                        <h5>Best Selling Products</h5>
                    </div>
                    <div class="dd-card-body">
                        <ul class="dd-list">
                            @foreach ($bestSellingProducts as $product)
                            <li>
                                <span class="dd-rank">{{ $loop->iteration }}</span>
                                <span class="dd-list-text">{{ $product->productname }}</span>
                                <span class="dd-list-value">{{ $product->sales }} sales</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Metrics -->
        <div class="row">
            <div class="col-md-6">
                <div class="dd-card">
                    <div class="dd-card-header">
                        <span class="dd-ico"><i class="fa fa-eye"></i></span>
                        <h5>Product Metrics</h5>
                    </div>
                    <div class="dd-card-body">
                        <div class="dd-sub-title">Number of Views Per Product</div>
                        <ul class="dd-list">
                            @foreach ($viewsPerProduct as $product)
                            <li>
                                <span class="dd-rank">{{ $loop->iteration }}</span>
                                <span class="dd-list-text">{{ $product->productname }}</span>
                                <span class="dd-list-value">{{ $product->views }} views</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="dd-card">
                    <div class="dd-card-header">
                        <span class="dd-ico"><i class="fa fa-thumbs-up"></i></span>
                        <h5>Ratings &amp; Reviews</h5>
                    </div>
                    <div class="dd-card-body">
                        <div class="dd-sub-title">Customer Ratings and Reviews</div>
                        <ul class="dd-list">
                            @foreach ($customerRatingsAndReviews as $product)
                            <li>
                                <span class="dd-rank">{{ $loop->iteration }}</span>
                                <span class="dd-list-text">{{ $product->productname }}</span>
                                <span class="dd-list-value">⭐ {{ number_format($product->avg_rating, 1) }}</span>
                            </li>
                            @endforeach
                        </ul>

                        <div class="dd-sub-title">Refund and Dispute Rates</div>
                        <p class="dd-plain-stat">{{ $refundAndDisputeRates }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Earnings -->
        <div class="row">
            <div class="col-md-6">
                <div class="dd-card">
                    <div class="dd-card-header">
                        <span class="dd-ico"><i class="fa fa-dollar"></i></span>
                        <h5>Earnings Per Product</h5>
                    </div>
                    <div class="dd-card-body">
                        <ul class="dd-list">
                            @foreach ($earningsPerProduct as $earning)
                            <li>
                                <span class="dd-rank">{{ $loop->iteration }}</span>
                                <span class="dd-list-text">{{ $earning->product->productname }}</span>
                                <span class="dd-list-value green">${{ number_format($earning->total_earnings, 2) }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="dd-card">
                    <div class="dd-card-header">
                        <span class="dd-ico"><i class="fa fa-bank"></i></span>
                        <h5>Earnings &amp; Payouts</h5>
                    </div>
                    <div class="dd-card-body">
                        <div class="dd-stat-inline">
                            <div class="stat">
                                <div class="num">${{ number_format($totalEarningsOverTime, 2) }}</div>
                                <div class="lbl">Total Earnings Over Time</div>
                            </div>
                            <div class="stat">
                                <div class="num">${{ number_format($pendingPayouts, 2) }}</div>
                                <div class="lbl">Pending Payouts</div>
                            </div>
                        </div>

                        <div class="dd-sub-title">Payout History</div>
                        <ul class="dd-list">
                            @foreach ($payoutHistory as $payout)
                            @php
                                $statusLower = strtolower($payout->status);
                                $statusClass = 'orange';
                                if (in_array($statusLower, ['paid', 'completed', 'success'])) { $statusClass = 'green'; }
                                elseif (in_array($statusLower, ['failed', 'rejected', 'cancelled'])) { $statusClass = 'red'; }
                            @endphp
                            <li>
                                <span class="dd-rank"><i class="fa fa-money" style="font-size:11px;"></i></span>
                                <span class="dd-list-text">${{ number_format($payout->amount, 2) }}</span>
                                <span class="dd-list-value {{ $statusClass }}">{{ ucfirst($payout->status) }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customer Interaction -->
        <div class="row">
            <div class="col-md-6">
                <div class="dd-card">
                    <div class="dd-card-header">
                        <span class="dd-ico"><i class="fa fa-comments-o"></i></span>
                        <h5>Customer Interaction</h5>
                    </div>
                    <div class="dd-card-body">
                        <div class="dd-sub-title">Customer Inquiries and Messages</div>

                        @foreach ($supportTickets as $productId => $tickets)
                        <div class="dd-ticket-group">
                            <a href="{{ route('products.details', ['slug' => $tickets->first()->product->slug, 'uniqueidentifier' => $tickets->first()->product->id]) }}" class="dd-ticket-product-link">
                                <i class="fa fa-cube"></i> {{ $tickets->first()->product->productname }}
                            </a>
                            @foreach ($tickets as $ticket)
                            <div class="dd-ticket">
                                {{ $ticket->comment }}
                                @if ($ticket->replies->isNotEmpty())
                                <ul class="dd-reply-list">
                                    @foreach ($ticket->replies as $reply)
                                    <li class="dd-reply">
                                        {{ $reply->comment }}
                                        <span class="tag">Author Reply</span>
                                    </li>
                                    @endforeach
                                </ul>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        @endforeach

                        <div class="dd-sub-title">Response Rates and Times</div>
                        <p class="dd-plain-stat">Response Rate: <strong>{{ $responseRate }}</strong></p>
                        <p class="dd-plain-stat">Response Time: <strong>{{ $responseTime }} seconds</strong></p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="dd-card">
                    <div class="dd-card-header">
                        <span class="dd-ico"><i class="fa fa-globe"></i></span>
                        <h5>Traffic Sources</h5>
                    </div>
                    <div class="dd-card-body">
                        <div class="dd-sub-title">Traffic Sources</div>
                        <ul class="dd-list">
                            @foreach ($trafficSources as $source)
                            <li>
                                <span class="dd-rank">{{ $loop->iteration }}</span>
                                <span class="dd-list-text">{{ $source->source }}</span>
                                <span class="dd-list-value">{{ $source->visits }} visits</span>
                            </li>
                            @endforeach
                        </ul>

                        <div class="dd-sub-title">Keywords Driving Traffic</div>
                        <ul class="dd-list">
                            @foreach ($keywordsDrivingTraffic as $keyword)
                            <li>
                                <span class="dd-rank"><i class="fa fa-search" style="font-size:11px;"></i></span>
                                <span class="dd-list-text">{{ $keyword->keyword }}</span>
                                <span class="dd-list-value">{{ $keyword->count }} searches</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
<script>
    var ctx1 = document.getElementById('salesTrendsChart').getContext('2d');
    var salesGradient = ctx1.createLinearGradient(0, 0, 0, 320);
    salesGradient.addColorStop(0, 'rgba(108, 92, 231, 0.35)');
    salesGradient.addColorStop(1, 'rgba(108, 92, 231, 0)');

    var salesTrendsChart = new Chart(ctx1, {
        type: 'line',
        data: {
            labels: @json($salesTrends->pluck('date')),
            datasets: [{
                label: 'Sales Trends',
                data: @json($salesTrends->pluck('total')),
                borderColor: '#6C5CE7',
                backgroundColor: salesGradient,
                borderWidth: 2.5,
                pointBackgroundColor: '#6C5CE7',
                pointBorderColor: '#fff',
                pointRadius: 4,
                pointHoverRadius: 6,
                tension: 0.35,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: { display: false },
            scales: {
                xAxes: [{ gridLines: { display: false } }],
                yAxes: [{ gridLines: { color: '#F0F0F7' } }]
            }
        }
    });
</script>
@endsection