<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\PayoutMethod;
use App\Models\Product;
use App\Models\User;
use App\Models\WithdrawalRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class FinanceController extends Controller
{
    public function CommissionList(Request $request)
    {
        if (Auth::check() && Auth::user()->type == 'admin') {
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
                $pendingAmount = $totalSellAmount - $totalWithdrawAmount;

                if ($totalSellAmount > 0 || $totalWithdrawAmount > 0) {
                    $orderItems = OrderItem::whereHas('product', function ($query) use ($user) {
                        $query->where('uid', $user->id);
                    })
                        ->with('product:id,productname')
                        ->get(['product_id', 'quantity', 'total_price', 'reskin_price', 'seller_amount', 'status', 'created_at']);

                    $pendingPayouts[$user->id] = [
                        'name' => $user->name,
                        'total_sell_amount' => $totalSellAmount,
                        'total_withdraw_amount' => $totalWithdrawAmount,
                        'pending_amount' => $pendingAmount,
                        'order_items' => $orderItems,
                    ];
                }
            }

            return view('admin.commission', compact('pendingPayouts'));
        } else {
            return redirect()->route('login');
        }
    }
    public function Earnings()
    {
        $user = Auth::user();
        $userId = auth()->user()->id;

        // Earnings calculations
        $earningsPerProduct = OrderItem::whereHas('product', fn($query) => $query->where('uid', $userId))
            ->where('status', '!=', 'refund')
            ->select('product_id', DB::raw('SUM(seller_amount) as total_earnings'))
            ->groupBy('product_id')
            ->get();

        $totalEarningsOverTime = OrderItem::where('status', '!=', 'refund')
            ->whereHas('product', fn($query) => $query->where('uid', $userId))
            ->sum('seller_amount');

        $totalSellAmount = OrderItem::whereHas('product', fn($query) => $query->where('uid', $userId))
            ->where('status', 'complete')
            ->sum('seller_amount');

        $totalWithdrawAmount = WithdrawalRequest::where('user_id', $userId)
            ->where('status', 'approved')
            ->sum('amount');

        $pendingPayouts = $totalSellAmount - $totalWithdrawAmount;

        $payoutHistory = WithdrawalRequest::where('user_id', $userId)
            ->where('status', 'approved')
            ->get();

        $inProgressEarnings = OrderItem::where('status', '!=', 'refund')
            ->whereHas('product', fn($query) => $query->where('uid', $userId))
            ->where('created_at', '>=', now()->subDays(5))
            ->sum('seller_amount');

        $latestWithdrawalRequest = WithdrawalRequest::where('user_id', $userId)
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->first();

        $paymentSchedule = [
            'frequency' => 'weekly',  // Set dynamically if needed
            'method' => $latestWithdrawalRequest->payout_method ?? 'Traditional Bank Wire',
        ];

        $recentTransactions = WithdrawalRequest::where('user_id', $userId)
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $inputTransactions = OrderItem::whereHas('product', fn($query) => $query->where('uid', $userId))
            ->select('order_id', DB::raw('SUM(seller_amount) as total_amount'))
            ->groupBy('order_id')
            ->get();

        $outputTransactions = OrderItem::whereHas('product', fn($query) => $query->where('uid', $userId))
            ->where('status', 'complete')
            ->select('product_id', DB::raw('SUM(commission) as total_commission'))
            ->groupBy('product_id')
            ->get();

        $pendingTransactions = WithdrawalRequest::where('user_id', $userId)
            ->where('status', 'pending')
            ->get();

        $paymentMethodDetails = PayoutMethod::where('user_id', $userId)->first();

        $earningsBreakdown = $user->products()
            ->with(['orderItems' => function ($query) {
                $query->select('product_id', 'total_price', 'seller_amount');
            }])
            ->get();

        // 3. Payouts: Fetch seller's payout history
        $payouts = $user->withdrawalRequests()->orderBy('created_at', 'desc')->get();

        // 4. Reports and Analytics: Fetch sales trends data
        $salesTrends = OrderItem::whereHas('product', function ($query) use ($user) {
            $query->where('uid', $user->id);
        })->where('status', '!=', 'refund')->get();
        $statements = [];
        return view('seller.earnings', compact(
            'totalEarningsOverTime',
            'pendingPayouts',
            'inProgressEarnings',
            'paymentSchedule',
            'recentTransactions',
            'inputTransactions',
            'outputTransactions',
            'pendingTransactions',
            'paymentMethodDetails',
            'earningsBreakdown',
            'payouts',
            'salesTrends',
            'statements'
        ));
    }
    public function generatePDF(Request $request)
    {
        $order = Order::where('id', $request->order_id)->first(); // Fix: Use 'first()' instead of 'fist()'
        $orderItems = OrderItem::where('order_id', $order->id)->with('product')->get();

        //  return view('admin.orderpdf', compact('order', 'orderItems'));
        $pdf = PDF::loadView('admin.orderpdf', compact('order', 'orderItems'));

        return $pdf->download($order->order_no . '.pdf');
    }
}
