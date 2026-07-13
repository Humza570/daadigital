@extends('layouts.admin')

@section('content')
<style>
    /* ==========================================================================
       Daadigital Admin — Analytics Dashboard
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
        font-size: 24px;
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

    /* ---------- Clean list rows (replaces bootstrap list-group) ---------- */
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

    .dd-payout-row {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        padding: 12px 4px;
        border-bottom: 1px solid #F5F5FA;
        font-size: 13px;
    }

    .dd-payout-row:last-child { border-bottom: none; }

    .dd-payout-name {
        font-weight: 800;
        color: #1a1a2e;
        flex: 1 1 160px;
    }

    .dd-payout-meta {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
        font-size: 12.5px;
        color: #6c6c80;
    }

    .dd-payout-meta strong { color: #1a1a2e; }

    .dd-payout-meta .pending { color: #FF3D57; font-weight: 800; }

    .dd-plain-stat {
        font-size: 13.5px;
        color: #4a4a5e;
        margin-bottom: 4px;
    }

    .dd-plain-stat strong { color: #1a1a2e; }
</style>

<div class="dd-admin">
    <div class="container-fluid">

        <div class="dd-admin-header">
            <h1>Analytics Dashboard</h1>
            <p>Overview of sales, users, products and platform performance.</p>
        </div>

        <!-- Quick KPI strip -->
        <div class="dd-kpi-row">
            <div class="dd-kpi-card">
                <div class="dd-kpi-icon purple"><i class="fa fa-dollar"></i></div>
                <div class="dd-kpi-value">${{ number_format($totalSalesRevenue, 2) }}</div>
                <div class="dd-kpi-label">Total Sales Revenue</div>
            </div>
            <div class="dd-kpi-card">
                <div class="dd-kpi-icon pink"><i class="fa fa-exchange"></i></div>
                <div class="dd-kpi-value">{{ $totalTransactions }}</div>
                <div class="dd-kpi-label">Total Transactions</div>
            </div>
            <div class="dd-kpi-card">
                <div class="dd-kpi-icon blue"><i class="fa fa-users"></i></div>
                <div class="dd-kpi-value">{{ $totalUsers }}</div>
                <div class="dd-kpi-label">Total Users</div>
            </div>
            <div class="dd-kpi-card">
                <div class="dd-kpi-icon green"><i class="fa fa-bolt"></i></div>
                <div class="dd-kpi-value">{{ $activeUsers }}</div>
                <div class="dd-kpi-label">Active Users (Last Month)</div>
            </div>
            <div class="dd-kpi-card">
                <div class="dd-kpi-icon orange"><i class="fa fa-shopping-bag"></i></div>
                <div class="dd-kpi-value">{{ $totalBuyers }}</div>
                <div class="dd-kpi-label">Total Buyers</div>
            </div>
            <div class="dd-kpi-card">
                <div class="dd-kpi-icon dark"><i class="fa fa-code"></i></div>
                <div class="dd-kpi-value">{{ $activeDevelopers }}</div>
                <div class="dd-kpi-label">Active Developers</div>
            </div>
        </div>

        <!-- Overall Sales Metrics -->
        <div class="row">
            <div class="col-md-12">
                <div class="dd-card">
                    <div class="dd-card-header">
                        <span class="dd-ico"><i class="fa fa-line-chart"></i></span>
                        <h5>Overall Sales Metrics</h5>
                    </div>
                    <div class="dd-card-body">
                        <div class="dd-stat-inline">
                            <div class="stat">
                                <div class="num">${{ number_format($totalSalesRevenue, 2) }}</div>
                                <div class="lbl">Total Sales Revenue</div>
                            </div>
                            <div class="stat">
                                <div class="num">{{ $totalTransactions }}</div>
                                <div class="lbl">Total Transactions</div>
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
                        <span class="dd-ico"><i class="fa fa-th-large"></i></span>
                        <h5>Best Selling Categories</h5>
                    </div>
                    <div class="dd-card-body">
                        <ul class="dd-list">
                            @foreach ($bestSellingCategories as $category)
                            <li>
                                <span class="dd-rank">{{ $loop->iteration }}</span>
                                <span class="dd-list-text">{{ $category->subcategory->subcategory_name }}</span>
                                <span class="dd-list-value">{{ $category->total_sales }} sales</span>
                            </li>
                            @endforeach
                        </ul>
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

        <!-- User Metrics -->
        <div class="row">
            <div class="col-md-12">
                <div class="dd-card">
                    <div class="dd-card-header">
                        <span class="dd-ico"><i class="fa fa-user-plus"></i></span>
                        <h5>User Metrics</h5>
                    </div>
                    <div class="dd-card-body">
                        <div class="dd-stat-inline">
                            <div class="stat">
                                <div class="num">{{ $totalUsers }}</div>
                                <div class="lbl">Total Users</div>
                            </div>
                            <div class="stat">
                                <div class="num">{{ $activeUsers }}</div>
                                <div class="lbl">Active Users (Last Month)</div>
                            </div>
                        </div>
                        <div class="dd-chart-container">
                            <canvas id="newUserSignupsChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Performance -->
        <div class="row">
            <div class="col-md-6">
                <div class="dd-card">
                    <div class="dd-card-header">
                        <span class="dd-ico"><i class="fa fa-cube"></i></span>
                        <h5>Product Performance</h5>
                    </div>
                    <div class="dd-card-body">
                        <div class="dd-sub-title">Popular Products</div>
                        <ul class="dd-list">
                            @foreach ($popularProducts as $product)
                            <li>
                                <span class="dd-rank">{{ $loop->iteration }}</span>
                                <span class="dd-list-text">{{ $product->productname }}</span>
                                <span class="dd-list-value">{{ $product->views }} views</span>
                            </li>
                            @endforeach
                        </ul>

                        <div class="dd-sub-title">Top Rated Products</div>
                        <ul class="dd-list">
                            @foreach ($topRatedProducts as $product)
                            <li>
                                <span class="dd-rank">{{ $loop->iteration }}</span>
                                <span class="dd-list-text">{{ $product->productname }}</span>
                                <span class="dd-list-value">⭐ {{ number_format($product->avg_rating, 1) }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="dd-card">
                    <div class="dd-card-header">
                        <span class="dd-ico"><i class="fa fa-percent"></i></span>
                        <h5>Conversion Rates</h5>
                    </div>
                    <div class="dd-card-body">
                        <ul class="dd-list">
                            @foreach ($conversionRates as $rate)
                            <li>
                                <span class="dd-rank">{{ $loop->iteration }}</span>
                                <span class="dd-list-text">{{ $rate->productname }}</span>
                                <span class="dd-list-value green">{{ number_format($rate->conversion_rate * 100, 2) }}%</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Developer/Creator Metrics -->
        <div class="row">
            <div class="col-md-6">
                <div class="dd-card">
                    <div class="dd-card-header">
                        <span class="dd-ico"><i class="fa fa-code"></i></span>
                        <h5>Developer / Creator Metrics</h5>
                    </div>
                    <div class="dd-card-body">
                        <div class="dd-stat-inline">
                            <div class="stat">
                                <div class="num">{{ $activeDevelopers }}</div>
                                <div class="lbl">Active Developers</div>
                            </div>
                            <div class="stat">
                                <div class="num">{{ $totalProductsByDevelopers }}</div>
                                <div class="lbl">Total Products by Developers</div>
                            </div>
                            <div class="stat">
                                <div class="num">${{ $avgEarningsPerDeveloper }}</div>
                                <div class="lbl">Avg Earnings / Developer</div>
                            </div>
                        </div>
                        <div class="dd-sub-title">Top Performing Developers</div>
                        <ul class="dd-list">
                            @foreach ($topPerformingDevelopers as $developer)
                            <li>
                                <span class="dd-rank">{{ $loop->iteration }}</span>
                                <span class="dd-list-text">{{ $developer->name }}</span>
                                <span class="dd-list-value">${{ number_format($developer->total_earnings, 2) }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="dd-card">
                    <div class="dd-card-header">
                        <span class="dd-ico"><i class="fa fa-shopping-cart"></i></span>
                        <h5>Buyer Metrics</h5>
                    </div>
                    <div class="dd-card-body">
                        <div class="dd-stat-inline">
                            <div class="stat">
                                <div class="num">{{ $totalBuyers }}</div>
                                <div class="lbl">Total Buyers</div>
                            </div>
                            <div class="stat">
                                <div class="num">{{ number_format($repeatPurchaseRate * 100, 2) }}%</div>
                                <div class="lbl">Repeat Purchase Rate</div>
                            </div>
                            <div class="stat">
                                <div class="num">${{ number_format($avgOrderValue, 2) }}</div>
                                <div class="lbl">Average Order Value</div>
                            </div>
                        </div>
                        <div class="dd-sub-title">Buyer Demographics</div>
                        <ul class="dd-list">
                            @foreach ($buyerDemographics as $demographic)
                            <li>
                                <span class="dd-rank"><i class="fa fa-globe" style="font-size:11px;"></i></span>
                                <span class="dd-list-text">{{ $demographic->countries->name }}</span>
                                <span class="dd-list-value">{{ $demographic->count }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaction and Financial Metrics -->
        <div class="row">
            <div class="col-md-6">
                <div class="dd-card">
                    <div class="dd-card-header">
                        <span class="dd-ico"><i class="fa fa-credit-card"></i></span>
                        <h5>Transaction &amp; Financial Metrics</h5>
                    </div>
                    <div class="dd-card-body">
                        <div class="dd-sub-title">Payment Methods</div>
                        <ul class="dd-list">
                            @foreach ($paymentMethods as $paymentMethod)
                            <li>
                                <span class="dd-rank"><i class="fa fa-money" style="font-size:11px;"></i></span>
                                <span class="dd-list-text">{{ $paymentMethod->payment_method }}</span>
                                <span class="dd-list-value">{{ $paymentMethod->count }}</span>
                            </li>
                            @endforeach
                        </ul>

                        <div class="dd-sub-title">Refund Statistics</div>
                        <p class="dd-plain-stat">{{ $refundStatistics }}</p>

                        <div class="dd-sub-title">Refunds</div>
                        <p class="dd-plain-stat"><strong>${{ $totalRefunds }}</strong></p>

                        <div class="dd-sub-title">Revenue Split</div>
                        <p class="dd-plain-stat">Seller Revenue: <strong>${{ number_format($revenueSplit->seller_revenue, 2) }}</strong></p>
                        <p class="dd-plain-stat">Platform Revenue: <strong>${{ number_format($revenueSplit->platform_revenue, 2) }}</strong></p>
                        <p class="dd-plain-stat">Reskin Revenue: <strong>${{ number_format($revenueSplit->reskin_revenue, 2) }}</strong></p>

                        <div class="dd-sub-title">Pending Payouts</div>
                        <div>
                            @foreach ($pendingPayouts as $payout)
                            <div class="dd-payout-row">
                                <span class="dd-payout-name">{{ $payout['name'] }}</span>
                                <span class="dd-payout-meta">
                                    <span>Earnings: <strong>${{ number_format($payout['total_sell_amount'], 2) }}</strong></span>
                                    <span>Withdrawn: <strong>${{ number_format($payout['total_withdraw_amount'], 2) }}</strong></span>
                                    <span class="pending">Pending: ${{ number_format($payout['total_sell_amount'], 2)-number_format($payout['total_withdraw_amount'], 2) }}</span>
                                </span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="dd-card">
                    <div class="dd-card-header">
                        <span class="dd-ico"><i class="fa fa-server"></i></span>
                        <h5>Platform Performance</h5>
                    </div>
                    <div class="dd-card-body">
                        <div class="dd-sub-title">Website Traffic</div>
                        <!-- <div class="dd-chart-container">
                            <canvas id="websiteTrafficChart"></canvas>
                        </div> -->
                        <p class="dd-plain-stat" style="color:#a0a0b8;">Traffic chart not configured yet.</p>

                        <div class="dd-sub-title">Loading Times</div>
                        <ul class="dd-list">
                            <li>
                                <span class="dd-rank"><i class="fa fa-clock-o" style="font-size:11px;"></i></span>
                                <span class="dd-list-text">Average Loading Time</span>
                                <span class="dd-list-value">{{ $loadingTimes }} ms</span>
                            </li>
                        </ul>

                        <div class="dd-sub-title">Uptime Statistics</div>
                        <ul class="dd-list">
                            <li>
                                <span class="dd-rank"><i class="fa fa-heartbeat" style="font-size:11px;"></i></span>
                                <span class="dd-list-text">Uptime</span>
                                <span class="dd-list-value green">{{ number_format(100, 2) }}%</span>
                            </li>
                        </ul>

                        <div class="dd-sub-title">Error Tracking</div>
                        <p class="dd-plain-stat">{{ $errorTracking }}</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Sales Trends Chart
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

        // New User Signups Chart
        var ctx2 = document.getElementById('newUserSignupsChart').getContext('2d');
        var newUserSignupsChart = new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: @json($newUserSignups->pluck('date')),
                datasets: [{
                    label: 'New User Signups',
                    data: @json($newUserSignups->pluck('count')),
                    backgroundColor: 'rgba(255, 61, 129, 0.75)',
                    borderColor: '#FF3D81',
                    borderWidth: 0,
                    borderRadius: 6,
                    maxBarThickness: 36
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
    });
</script>
@endsection