<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductComment;
use App\Models\ProductReview;
use App\Models\Refund;
use App\Models\User;
use App\Models\Wishlist;
use App\Models\WithdrawalRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard()
    {
        if (Auth::check() && Auth::user()->type == 'admin') {
            // Overall Sales Metrics
            $totalSalesRevenue = OrderItem::where('status', 'complete')->sum('total_price');
            $totalTransactions = Order::where('status', 1)->count();
            $salesTrends = Order::where('orders.status', 1)->selectRaw('DATE(orders.created_at) as date, SUM(orders.total_amount - IFNULL(refunds.amount, 0)) as total')
                ->leftJoin('refunds', 'orders.id', '=', 'refunds.order_id')
                ->groupBy('date')
                ->get();
            $bestSellingCategories = Product::select('sub_category_id', DB::raw('SUM(sales) as total_sales'))
                ->groupBy('sub_category_id')
                ->orderBy('total_sales', 'desc')
                ->take(5)
                ->get();
            $bestSellingProducts = Product::orderBy('sales', 'desc')->take(5)->get();

            // User Metrics
            $totalUsers = User::count();
            $activeUsers = User::where('last_login', '>=', Carbon::now()->subMonth())->count();
            $newUserSignups = User::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->get();

            // Product Performance
            $popularProducts = Product::orderBy('views', 'desc')->take(5)->get();
            $topRatedProducts = DB::table('products')
                ->select('products.*', DB::raw('(SELECT AVG(product_reviews.rate) FROM product_reviews WHERE products.id = product_reviews.product_id AND status = "active") as avg_rating'))
                ->orderBy('avg_rating', 'desc')
                ->limit(5)
                ->get();
            $conversionRates = DB::table('products')
                ->select('products.id', 'products.productname', DB::raw('SUM(order_items.quantity) / COUNT(*) as conversion_rate'))
                ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
                ->where('order_items.status', '!=', 'refund')
                ->groupBy('products.id', 'products.productname')
                ->orderBy('conversion_rate', 'desc')
                ->limit(5)
                ->get();
            $avgRevenuePerProduct = Product::withSum('orderItems', 'total_price')->orderBy('order_items_sum_total_price', 'desc')->take(5)->get();

            // Developer/Creator Metrics
            $activeDevelopers = User::whereHas('products')->count();
            $totalProductsByDevelopers = Product::count();
            $avgEarningsPerDeveloper = User::join('products', 'users.id', '=', 'products.uid')
                ->join('order_items', 'products.id', '=', 'order_items.product_id')
                ->whereIn('users.type', ['seller', 'admin'])
                ->where('order_items.status', '!=', 'refund') // Exclude refunded items
                ->groupBy('users.id')
                ->select(DB::raw('SUM(order_items.seller_amount) as total_earnings'))
                ->pluck('total_earnings')
                ->average();

            $topPerformingDevelopers = User::select('users.id', 'users.name', DB::raw('SUM(order_items.seller_amount) as total_earnings'))
                ->join('products', 'users.id', '=', 'products.uid')
                ->join('order_items', 'products.id', '=', 'order_items.product_id')
                ->where('order_items.status', '!=', 'refund')
                ->whereIn('users.type', ['seller', 'admin'])
                ->groupBy('users.id', 'users.name')
                ->orderByDesc('total_earnings')
                ->take(5)
                ->get();
            // Buyer Metrics
            $totalBuyers = User::whereHas('orders')->count();
            $repeatPurchaseRate = $totalBuyers > 0 ? Order::where('orders.status', 1)->select('orders.user_id', DB::raw('COUNT(*) as purchase_count'))
                ->leftJoin('refunds', 'orders.id', '=', 'refunds.order_id')
                ->whereNull('refunds.id') // Exclude orders that have refunds
                ->groupBy('orders.user_id')
                ->having('purchase_count', '>', 1)
                ->count() / $totalBuyers : 0;
            $avgOrderValue = Order::where('orders.status', 1)->leftJoin('refunds', 'orders.id', '=', 'refunds.order_id')
                ->selectRaw('AVG(orders.total_amount - IFNULL(refunds.amount, 0)) as avg_order_value')
                ->value('avg_order_value');

            $buyerDemographics = User::where('type', 'buyer')->select('country', DB::raw('COUNT(*) as count'))
                ->groupBy('country')
                ->orderBy('count', 'desc')
                ->take(5)
                ->get();

            // Transaction and Financial Metrics
            $paymentMethods = DB::table('order_items')
                ->select('payment_method', DB::raw('COUNT(DISTINCT order_id) as count'))
                ->groupBy('payment_method')
                ->get();
            $refundStatistics = Refund::count();
            $revenueSplit = OrderItem::where('order_items.status', '!=', 'refund')->selectRaw('SUM(seller_amount) as seller_revenue, SUM(commission) as platform_revenue , SUM(reskin_price) as reskin_revenue')
                ->first();

            $users = User::whereIn('type', ['seller', 'admin'])
                ->get(['id', 'name']);
            $sellerAmounts = [];
            foreach ($users as $user) {
                $totalSellAmount = OrderItem::whereHas('product', function ($query) use ($user) {
                    $query->where('uid', $user->id);
                })
                    ->where('status', 'complete')
                    ->sum('seller_amount');
                $sellerAmounts[$user->id] = $totalSellAmount;
            }
            $withdrawAmounts = [];
            foreach ($users as $user) {
                $totalWithdrawAmount = WithdrawalRequest::where('user_id', $user->id)
                    ->where('status', 'approved')
                    ->sum('amount');
                $withdrawAmounts[$user->id] = $totalWithdrawAmount;
            }
            $pendingPayouts = [];
            foreach ($users as $user) {
                $totalSellAmount = $sellerAmounts[$user->id] ?? 0;
                $totalWithdrawAmount = $withdrawAmounts[$user->id] ?? 0;
                if ($totalSellAmount > 0 || $totalWithdrawAmount > 0) {
                    $pendingPayouts[$user->id] = [
                        'name' => $user->name,
                        'total_sell_amount' => $totalSellAmount,
                        'total_withdraw_amount' => $totalWithdrawAmount,
                    ];
                }
            }
            $totalRefunds = Refund::where('status', 'approved')->sum('amount');
            // Platform Performance
            // Replace these hardcoded values with actual analytics data fetching
            $websiteTraffic = 100;
            $loadingTimes = 23;
            $errorTracking = 10;

            return view('admin.dashboard', compact(
                'totalSalesRevenue',
                'totalTransactions',
                'totalRefunds',
                'salesTrends',
                'bestSellingCategories',
                'bestSellingProducts',
                'totalUsers',
                'activeUsers',
                'newUserSignups',
                'popularProducts',
                'topRatedProducts',
                'conversionRates',
                'avgRevenuePerProduct',
                'activeDevelopers',
                'totalProductsByDevelopers',
                'avgEarningsPerDeveloper',
                'topPerformingDevelopers',
                'totalBuyers',
                'repeatPurchaseRate',
                'avgOrderValue',
                'buyerDemographics',
                'paymentMethods',
                'refundStatistics',
                'revenueSplit',
                'pendingPayouts',
                'websiteTraffic',
                'loadingTimes',
                'errorTracking'
            ));
        } elseif (Auth::check() && Auth::user()->type == 'seller') {
            $userId = Auth::user()->id;
            // Sales Performance
            $totalSalesRevenue = OrderItem::where('status', '!=', 'refund')->whereHas('product', function ($query) use ($userId) {
                $query->where('uid', $userId);
            })->sum('seller_amount');
            $numberOfProductsSold = OrderItem::where('status', '!=', 'refund')->whereHas('product', function ($query) use ($userId) {
                $query->where('uid', $userId);
            })->count();
            $salesTrends = OrderItem::where('status', '!=', 'refund')->whereHas('product', function ($query) use ($userId) {
                $query->where('uid', $userId);
            })
                ->selectRaw('DATE(created_at) as date, SUM(seller_amount) as total')
                ->groupBy('date')
                ->get();
            $bestSellingProducts = Product::where('uid', $userId)->orderBy('sales', 'desc')->take(5)->get();

            // Product Metrics
            $viewsPerProduct = Product::where('uid', $userId)->orderBy('views', 'desc')->get();
            $conversionRates = DB::table('products')
                ->select('products.id', 'products.productname', DB::raw('SUM(order_items.quantity) / COUNT(*) as conversion_rate'))
                ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
                ->where('products.uid', $userId)
                ->where('order_items.status', '!=', 'refund')
                ->groupBy('products.id', 'products.productname')
                ->orderBy('conversion_rate', 'desc')
                ->get();
            $customerRatingsAndReviews = DB::table('products')
                ->select('products.*', DB::raw('(SELECT AVG(product_reviews.rate) FROM product_reviews WHERE products.id = product_reviews.product_id AND status = "active") as avg_rating'))
                ->where('products.uid', $userId)
                ->orderBy('avg_rating', 'desc')
                ->get();
            $refundAndDisputeRates = OrderItem::whereHas('product', function ($query) use ($userId) {
                $query->where('uid', $userId);
            })
                ->whereHas('refunds', function ($query) {
                    $query->where('status', 'approved');
                })
                ->count();


            // Earnings
            $earningsPerProduct = OrderItem::whereHas('product', function ($query) use ($userId) {
                $query->where('uid', $userId);
            })
                ->where('status', '!=', 'refund')
                ->select('product_id', DB::raw('SUM(seller_amount) as total_earnings'))
                ->groupBy('product_id')
                ->get();
            $totalEarningsOverTime = OrderItem::where('status', '!=', 'refund')->whereHas('product', function ($query) use ($userId) {
                $query->where('uid', $userId);
            })->sum('seller_amount');

            $totalSellAmount = OrderItem::whereHas('product', function ($query) {
                $query->where('uid', Auth::user()->id);
            })
                ->where('status', 'complete')
                ->sum('seller_amount');
            $totalWithdrawAmount = WithdrawalRequest::where('user_id', Auth::user()->id)
                ->where('status', 'approved')
                ->sum('amount');
            $pendingPayouts = $totalSellAmount-$totalWithdrawAmount;
            $payoutHistory = DB::table('withdrawal_requests')
                ->where('user_id', $userId)
                ->get();

            // Customer Interaction
            $supportTickets = ProductComment::whereHas('product', function ($query) use ($userId) {
                $query->where('uid', $userId);
            })
                ->whereNull('parent_id')
                ->with('replies', 'product')
                ->get()
                ->groupBy('product_id');
            $totalComments = DB::table('product_comments')
                ->where('user_id', $userId)
                ->count();
            $commentsWithRepliesSubquery = DB::table('product_comments')
                ->select('parent_id')
                ->whereNotNull('parent_id')
                ->groupBy('parent_id');
            $commentsWithReplies = DB::table('product_comments')
                ->where('user_id', $userId)
                ->whereIn('id', $commentsWithRepliesSubquery)
                ->count();
            $responseRate = ($totalComments > 0) ? ($commentsWithReplies / $totalComments) * 100 : 0;
            $responseTime = DB::table('product_comments as comments')
                ->join('product_comments as replies', 'comments.id', '=', 'replies.parent_id')
                ->where('comments.user_id', $userId)
                ->avg(DB::raw('TIMESTAMPDIFF(SECOND, comments.created_at, replies.created_at)'));

            // Traffic Sources
            $trafficSources = DB::table('product_reviews')
                ->where('user_id', $userId)
                ->get();
            $keywordsDrivingTraffic = DB::table('product_reviews')
                ->where('user_id', $userId)
                ->get();
            return view('seller.dashboard', compact(
                'totalSalesRevenue',
                'numberOfProductsSold',
                'salesTrends',
                'bestSellingProducts',
                'viewsPerProduct',
                'conversionRates',
                'customerRatingsAndReviews',
                'refundAndDisputeRates',
                'earningsPerProduct',
                'totalEarningsOverTime',
                'pendingPayouts',
                'payoutHistory',
                'supportTickets',
                'responseRate',
                'responseTime',
                'trafficSources',
                'keywordsDrivingTraffic'
            ));
        } elseif (Auth::check() && (Auth::user()->type == 'buyer')) {
            $user = User::where('id', Auth::user()->id)->with('countries')->first();
            $orderItems = OrderItem::where('user_id', Auth::id())->where('status', '!=', 'refund')->with('product')->get();
            $products = $orderItems->pluck('product')->unique();
            $userId = Auth::user()->id;

            // Purchase History
            $purchasedProducts = OrderItem::where('user_id', $userId)->where('status', '!=', 'refund')->with('product')->latest()->take(5)->get();
            $totalSpend = OrderItem::where('user_id', $userId)
                ->where('status', '!=', 'refund')
                ->sum(DB::raw('total_price * 1.12'));

            // Product Interaction
            $productRatingsAndReviews = ProductReview::where('user_id', $userId)->get();
            $supportTickets = ProductComment::where('user_id', $userId)
                ->whereNull('parent_id')
                ->with('replies', 'product')
                ->get()
                ->groupBy('product_id');
            $wishlistItems = Wishlist::where('user_id', $userId)->with('product')->get();

            // Account Metrics
            $accountCreationDate = Auth::user()->created_at;
            $totalTransactions = Order::where('status', 1)->where('user_id', $userId)->count();
            $averageSpendPerTransaction = $totalSpend / ($totalTransactions ?: 1);

            // Recommendations and Trends
            $recommendedProducts = Product::whereHas('orderItems', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })->take(5)->get();

            $trendingProducts = Product::orderBy('sales', 'desc')->take(5)->get();

            $newArrivals = Product::orderBy('created_at', 'desc')->take(5)->get();
            $specialOffers = Product::where('weekly_free', 1)->take(5)->get();
            return view('buyer.dashboard', compact(
                'user',
                'purchasedProducts',
                'totalSpend',
                'productRatingsAndReviews',
                'supportTickets',
                'wishlistItems',
                'accountCreationDate',
                'totalTransactions',
                'averageSpendPerTransaction',
                'recommendedProducts',
                'trendingProducts',
                'newArrivals',
                'specialOffers'
            ));
        } else {
            return redirect('login');
        }
    }
}
