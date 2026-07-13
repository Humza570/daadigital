<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Refund;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BuyerController extends Controller
{
    public function Refunds()
    {
        if (Auth::check() && Auth::user()->type == 'buyer') {
            $purchasedProducts = OrderItem::leftJoin('refunds', 'order_items.id', '=', 'refunds.order_item_id')
                ->where('order_items.user_id', Auth::user()->id)
                ->where('order_items.created_at', '>=', Carbon::now()->subDays(10))
                ->whereNull('refunds.id') // Only select items that do not have an associated refund
                ->with('product')
                ->select('order_items.*') // Ensure only OrderItem columns are selected
                ->get();
            $refunds = Refund::where('user_id', Auth::user()->id)->with('orderItem')->get();
            return view('buyer.refunds', compact('purchasedProducts', 'refunds'));
        } elseif (Auth::check() && Auth::user()->type == 'admin') {
            $refunds = Refund::with('orderItem')->get();
            return view('admin.refunds', compact('refunds'));
        } else {
            return redirect()->route('login');
        }
    }
    public function requestRefund(Request $request)
    {
        $request->validate([
            'order_item_id' => 'required|exists:order_items,id',
            'reason' => 'required|string',
        ]);

        $orderItem = OrderItem::find($request->order_item_id);

        $refund = new Refund();
        $refund->order_id = $orderItem->order_id;
        $refund->user_id = $orderItem->user_id;
        $refund->order_item_id = $orderItem->id;
        $price = ($orderItem->total_price * 90) / 100;
        $refund->amount = $price;
        $refund->reason = $request->reason;
        $refund->status = 'pending';
        $refund->save();
        return redirect()->back()->with('success', 'Refund Request is submitted.');
    }
    public function updateRefundStatus(Request $request, $id)
    {
        $refund = Refund::findOrFail($id);
        $refund->status = $request->status;
        if ($request->status == 'approved') {
            $orderItem = OrderItem::where('id', $refund->order_item_id)->first();
            $product = Product::where('id', $refund->product_id)->first();
            $product->sales = $product->sales - $orderItem->quantity;
            $product->save();
            $orderItem->status = 'refund';
            $orderItem->save();
        }
        $refund->save();
        return redirect()->back()->with('success', 'Refund status updated successfully.');
    }
    
}
