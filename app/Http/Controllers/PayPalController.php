<?php

namespace App\Http\Controllers;

use App\Models\BillingAdress;
use Illuminate\Http\Request;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use PayPal\Api\Amount;
use PayPal\Api\Item;
use PayPal\Api\ItemList;
use PayPal\Api\Payer;
use PayPal\Api\Payment;
use PayPal\Api\RedirectUrls;
use PayPal\Api\Transaction;
use PayPal\Auth\OAuthTokenCredential;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use PayPal\Rest\ApiContext;
use App\Mail\PurchaseConfirmation;
use App\Models\History;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class PayPalController extends Controller
{
    //placeorder
    public function PlaceOrder(Request $request)
    {
        if (Auth::check()) {
            $request->validate([
                'first_name' => 'required|string',
                'last_name' => 'required|string',
                'country' => 'required|string',
                'street_address' => 'required|string',
                'town_city' => 'required|string',
                'email' => 'required|email',
                'phone' => 'required|string',
            ]);
            $checkrecord = Order::where('user_id', Auth::user()->id)->where('status', 0)->first();
            if ($checkrecord) {
                $checkrecord->delete();
            }
            $randomNumber = 0;
            do {
                $randomNumber = rand(100000000, 999999999);
                $checkrandom = Order::where('order_no', $randomNumber)->first();
            } while ($checkrandom);
            $order = new Order();
            $order->user_id = Auth::id();
            $order->order_no = $randomNumber;
            $totalprice = $request->input('total_amount');
            $order->vat_price = (($totalprice * 12) / 100);
            $order->total_amount = $totalprice + (($totalprice * 12) / 100);
            $totalprice = $totalprice + (($totalprice * 12) / 100);
            $order->save();
            $check = BillingAdress::where('user_id', Auth::user()->id)->first();
            if ($check) {
                $check->first_name = $request->input('first_name');
                $check->last_name = $request->input('last_name');
                $check->company_name = $request->input('company_name');
                $check->country = $request->input('country');
                $check->street_address = $request->input('street_address');
                $check->postcode = $request->input('postcode');
                $check->town_city = $request->input('town_city');
                $check->email = $request->input('email');
                $check->phone = $request->input('phone');
                $check->save();
            } else {
                $billing = new BillingAdress();
                $billing->user_id = Auth::id();
                $billing->first_name = $request->input('first_name');
                $billing->last_name = $request->input('last_name');
                $billing->company_name = $request->input('company_name');
                $billing->country = $request->input('country');
                $billing->street_address = $request->input('street_address');
                $billing->postcode = $request->input('postcode');
                $billing->town_city = $request->input('town_city');
                $billing->email = $request->input('email');
                $billing->phone = $request->input('phone');
                $billing->save();
            }
            $provider = new PayPalClient;
            $provider->setApiCredentials(config('paypal'));
            $paypalToken = $provider->getAccessToken();
            $response = $provider->createOrder([
                "intent" => "CAPTURE",
                "application_context" => [
                    "return_url" => route('success'),
                    "cancel_url" => route('cancel'),
                ],
                "purchase_units" => [
                    0 => [
                        "amount" => [
                            "currency_code" => "USD",
                            "value" => $totalprice
                        ]
                    ]
                ]
            ]);
            if (isset($response['id']) && $response['id'] != null) {
                // redirect to approve href
                foreach ($response['links'] as $links) {
                    if ($links['rel'] == 'approve') {
                        return redirect()->away($links['href']);
                    }
                }
                return redirect()
                    ->back()
                    ->with('error', 'Something went wrong.');
            } else {
                return redirect()
                    ->back()
                    ->with('error', $response['message'] ?? 'Something went wrong.');
            }
        } else {
            return redirect('login');
        }
    }
    //paypal payment success
    public function success(Request $request)
    {
        if (Auth::check()) {
            $provider = new PayPalClient;
            $provider->setApiCredentials(config('paypal'));
            $provider->getAccessToken();
            $response = $provider->capturePaymentOrder($request['token']);

            try {
                 if (isset($response['status']) && $response['status'] == 'COMPLETED') {
                    $order = Order::where('user_id', Auth::id())->where('status', 0)->latest()->first();
                    $totalAmount = 0;
                    $products = [];

                    if ($order) {
                        $cartItems = CartItem::where('user_id', Auth::user()->id)->with('product')->get();
                        foreach ($cartItems as $cartItem) {
                            $license='';
                            if ($cartItem->type == 0) {
                                if ($cartItem->product->flash_sale == 1) {
                                    $totalprice = ($cartItem->quantity * $cartItem->product->flashsale_price);
                                } else {
                                    $totalprice = ($cartItem->quantity * $cartItem->product->regular_price);
                                }
                                $license='Regular License';
                            } elseif ($cartItem->type == 1) {
                                $totalprice = $cartItem->quantity * $cartItem->product->extended_price;
                                $license='Extened License';
                            }
                            $seller = ($totalprice * 70) / 100;
                            $admin = ($totalprice * 30) / 100;
                            $totalprice = $totalprice + $cartItem->reskin_price;
                            $admin = $admin + $cartItem->reskin_price + (($totalprice * 12) / 100);
                            $totalprice = $totalprice + (($totalprice * 12) / 100);
                            if ($cartItem->reskin_price > 0) {
                                $reskin_status = 1;
                            } else {
                                $reskin_status = 0;
                            }
                            OrderItem::create([
                                'order_id' => $order->id,
                                'user_id' => Auth::user()->id,
                                'product_id' => $cartItem->product_id,
                                'quantity' => $cartItem->quantity,
                                'type' => $cartItem->type,
                                'reskin_price' => $cartItem->reskin_price,
                                'reskin_status' => $reskin_status,
                                'commission' => $admin,
                                'seller_amount' => $seller,
                                'total_price' => $totalprice,
                                'payment_method' => 'Pay Pal',
                            ]);
                            $product = Product::where('id', $cartItem->product_id)->first();
                            $history = new History();
                            $history->product_id = $product->id;
                            $history->product_name = $product->productname;
                            $history->user_id = Auth::user()->id;
                            $history->free = 0;
                            $history->comment = 'Someone just purchased product';
                            $history->save();
                            $product->sales = $product->sales + $cartItem->quantity;
                            $product->save();
                            $cartItem->delete();
                            $totalprice = $totalprice;

                            $products[] = ['name' => $product->productname, 'price' => $totalprice,'license' => $license];
                            $totalAmount += $totalprice;
                        }
                        $order->status = 1;
                        $order->paypal_id = $response['id'];
                        $order->save();
                    }

                    $buyerEmail = Auth::user()->email;
                    $user = User::where('id', Auth::user()->id)->first();
                    Mail::to($buyerEmail)->send(new PurchaseConfirmation($products, $user, $totalAmount, $order));
                    return redirect()->back()->with('success', 'Transaction complete Successfully. Please Download Zip Files.');
                } else {
                    return redirect()->back()->with('error', $response['message'] ?? 'Something went wrong.');
                }
            } catch (\Exception $e) {
                return redirect()->back()->with('error', $e->getMessage());
            }
        } else {
            return redirect('login');
        }
    }

    //paypal payment cancel
    public function cancel()
    {
        if (Auth::check()) {
            $check = Order::where('user_id', Auth::id())->where('status', 0)->latest()->first();
            if ($check) {
                $check->delete();
                return back()->with('error', 'Your Order Cancelled.');
            }
            return back()->with('error', 'Order Not Found');
        } else {
            return redirect('login');
        }
    }
}
