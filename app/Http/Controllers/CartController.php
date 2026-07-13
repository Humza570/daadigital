<?php

namespace App\Http\Controllers;

use App\Models\BillingAdress;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PayPal\Api\Amount;
use PayPal\Api\Payer;
use PayPal\Api\Payment;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Transaction;
use PayPal\Auth\OAuthTokenCredential;
use PayPal\Rest\ApiContext;

class CartController extends Controller
{
    //cart View
    public function Cart(Request $request)
    {
        $totalprice = 0;
        if (Auth::check()) {
            $cartItems = CartItem::where('user_id', Auth::user()->id)->with('product')->get();
        } else {
            $cartItems = CartItem::where('ip_address', $request->ip())->with('product')->get();
        }
        if (Auth::check()) {
            $user = Auth::user();
            // Update cart items
            CartItem::where('ip_address', $request->ip())
                ->update([
                    'ip_address' => null,
                    'user_id' => $user->id
                ]);
            $cartItemscount = CartItem::where('user_id', Auth::user()->id)->with('product')->count();
        } else {
            $cartItemscount = CartItem::where('ip_address', $request->ip())->with('product')->count();
        }
        foreach ($cartItems as $cartItem) {
            if ($cartItem->type == 0) {
                if ($cartItem->product->flash_sale == 1) {
                    $totalprice += ($cartItem->quantity * $cartItem->product->flashsale_price) + $cartItem->reskin_price;
                } else {
                    $totalprice += ($cartItem->quantity * $cartItem->product->regular_price) + $cartItem->reskin_price;
                }
            } elseif ($cartItem->type == 1) {
                $totalprice += ($cartItem->quantity * $cartItem->product->extended_price)  + $cartItem->reskin_price;
            }
        }
        return view('cartitem', compact('cartItems', 'cartItemscount', 'totalprice'));
    }
    //add to cart
    public function addToCart(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        if (Auth::check()) {
            $userId = Auth::user()->id;

            // Check for reskin price
            $reskin = $request->reskin ? $product->reskin_price : 0;

            // Determine the price type
            $type = $request->price_type == 1 ? 1 : 0;

            // Check if the cart item already exists
            $cartItem = CartItem::where('user_id', $userId)
                ->where('product_id', $productId)
                ->where('type', $type)
                ->first();

            if ($cartItem) {
                // If it exists, update the quantity
                $cartItem->increment('quantity');
            } else {
                // Otherwise, create a new cart item
                CartItem::create([
                    'product_id' => $product->id,
                    'user_id' => $userId,
                    'type' => $type,
                    'quantity' => 1,
                    'reskin_price' => $reskin,
                ]);
            }
        } else {
            return redirect('login');
        }

        return redirect()->route('cart')->with('success', 'Product added to cart');
    }

    //remove from cart
    public function removeFromCart($cartItemId, Request $request)
    {
        if ($cartItemId == 'all') {
            if (Auth::check()) {
                $cartItems = CartItem::where('user_id', Auth::user()->id)->with('product')->delete();
            } else {
                $cartItems = CartItem::where('ip_address', $request->ip())->with('product')->delete();
            }
            return redirect()->route('cart')->with('success', 'Product removed from cart');
        }
        $cartItem = CartItem::findOrFail($cartItemId);
        $cartItem->delete();
        return redirect()->route('cart')->with('success', 'Product removed from cart');
    }
    //quantity update
    public function update(Request $request, $id)
    {
        // Retrieve the cart item being updated
        $cartItem = CartItem::findOrFail($id);

        // Get the new quantity and price type from the request
        $newQuantity = $request->input('quantity');
        $newPriceType = $request->input('price_type');
        $productId = $cartItem->product_id; // Assuming you have a product_id field

        // Check for an existing cart item with the same product_id and price_type
        $existingItem = CartItem::where('product_id', $productId)
            ->where('type', $newPriceType)
            ->where('id', '!=', $id) // Exclude the current item being updated
            ->first();

        if ($existingItem) {
            // Update the quantity of the existing item
            $existingItem->quantity += $newQuantity;
            $existingItem->save();

            // Remove the current item (new item) from the cart
            $cartItem->delete();
        } else {
            // If no existing item found, just update the current item
            $cartItem->quantity = $newQuantity;
            $cartItem->type = $newPriceType;
            $cartItem->save();
        }

        return redirect()->route('cart')->with('success', 'Cart item updated successfully.');
    }

    //typeupdate
    public function updateType(Request $request)
    {
        $cartItem = CartItem::findOrFail($request->cartItemId);
        $cartItem->type = $request->newType;
        $cartItem->save();
        return redirect()->route('cart')->with('success', 'Cart item Type Updated successfully.');
    }
    //WishList Functionality
    public function addToWishlist(Request $request, $productId)
    {
        $user = Auth::user();
        $wishlistItem = Wishlist::where('user_id', $user->id)->where('product_id', $productId)->first();
        if ($wishlistItem) {
            return response()->json(['success' => true]);
        } else {
            $wishlistItem = Wishlist::create([
                'user_id' => $user->id,
                'product_id' => $productId
            ]);
            return response()->json(['success' => true]);
        }
    }

    public function removeFromWishlist(Request $request, $productId)
    {
        $user = Auth::user();
        Wishlist::where('user_id', $user->id)
            ->where('product_id', $productId)
            ->delete();

        return response()->json(['success' => true]);
    }
    //CheckOut
    public function CheckOut(Request $request)
    {
        if (Auth::check()) {
            $cartItems = CartItem::where('user_id', Auth::user()->id)->with('product')->get();
            $totalprice = 0;
            foreach ($cartItems as $cartItem) {
                if ($cartItem->type == 0) {
                    if ($cartItem->product->flash_sale == 1) {
                        $totalprice += ($cartItem->quantity * $cartItem->product->flashsale_price) + $cartItem->reskin_price;
                    } else {
                        $totalprice += ($cartItem->quantity * $cartItem->product->regular_price) + $cartItem->reskin_price;
                    }
                } elseif ($cartItem->type == 1) {
                    $totalprice += ($cartItem->quantity * $cartItem->product->extended_price)  + $cartItem->reskin_price;
                }
            }
            $billing = BillingAdress::where('user_id', Auth::id())->first();
            return view('checkout', compact('totalprice', 'cartItems', 'billing'));
        } else {
            return redirect('login');
        }
    }
    //Orders List
    public function OrdersList(Request $request)
    {
        if (Auth::check() && Auth::user()->type == 'admin') {
            // Get filter inputs
            $startDate = $request->input('start_date');
            $endDate = $request->input('end_date');
            $search = $request->input('search');

            // Initialize query for orders
            $orderQuery = Order::where('status', 1)->with('items', 'user');

            // Apply date range filter
            if ($startDate && $endDate) {
                $orderQuery->whereBetween('created_at', [$startDate, $endDate]);
            }

            // Apply search filter
            if ($search) {
                $orderQuery->where(function ($q) use ($search) {
                    $q->where('order_no', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%");
                        });
                });
            }

            // Get filtered orders
            $orders = $orderQuery->get();

            // Calculate totals and revenue splits based on filters
            $totalSalesRevenue = OrderItem::whereIn('order_id', $orders->pluck('id'))
                ->where('status', 'complete')
                ->sum('total_price');

            $revenueSplit = OrderItem::whereIn('order_id', $orders->pluck('id'))
                ->where('status', '!=', 'refund')
                ->selectRaw('SUM(seller_amount) as seller_revenue, SUM(commission) as platform_revenue, SUM(reskin_price) as reskin_revenue')
                ->first();

            $tax = Order::whereIn('id', $orders->pluck('id'))
                ->where('status', 1)
                ->sum('vat_price');

            return view('admin.orders', compact('orders', 'totalSalesRevenue', 'revenueSplit', 'tax'));
        }
    }
}
