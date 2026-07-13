<?php

namespace App\Http\Controllers;

use App\Jobs\SendEmailJob;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagmentController extends Controller
{
    //new sellers

    public function NewSellers(Request $request)
    {
        if (Auth::check() && Auth::user()->type == 'admin') {
            $sellers = User::where('type', 'seller')->where('status', 0)->get();
            return view('admin.new_sellers', compact('sellers'));
        } else {
            return redirect('login');
        }
    }
    //sellerstatus save
    public function sellerstatus(Request $request)
    {
        if (Auth::check() && Auth::user()->type == 'admin') {
            $seller = User::where('id', $request->sellerId)->first();
            $seller->status = $request->status;
            $saved = $seller->save();
            if ($saved) {
                return response()->json(['code' => 1, 'msg' => 'Status Updated Successfully']);
            } else {
                return response()->json(['code' => 3, 'msg' => 'Something went wrong in updating status']);
            }
        } else {
            return redirect('login');
        }
    }
    // Sellers

    public function Sellers(Request $request)
    {
        if (Auth::check() && Auth::user()->type == 'admin') {
            $users = User::where('type', 'seller')->where('status', 1)->get();
            $heading = 'Sellers';
            return view('admin.users', compact('users', 'heading'));
        } else {
            return redirect('login');
        }
    }
    //Buyers
    public function Buyers(Request $request)
    {
        if (Auth::check() && Auth::user()->type == 'admin') {
            $users = User::where('type', 'buyer')->where('status', 1)->get();
            $heading = 'Buyers';
            return view('admin.users', compact('users', 'heading'));
        } else {
            return redirect('login');
        }
    }
    //subscribers
    public function Subscribers(Request $request)
    {
        if (Auth::check() && Auth::user()->type == 'admin') {
            $users = Subscription::all();
            $heading = 'Subscribers';
            return view('admin.users', compact('users', 'heading'));
        } else {
            return redirect('login');
        }
    }
    //newsletter
    public function NewsLetter(Request $request)
    {
        if (Auth::check() && (Auth::user()->type == 'admin')) {
            return view('admin.newsletter');
        } else {
            return redirect('login');
        }
    }
    //send newsletters
    public function SendNewsLetter(Request $request)
    {
        if (Auth::check() && (Auth::user()->type == 'admin')) {
            $subject = $request->subject;
            $message = $request->message;
            if ($request->subscriber || $request->buyer || $request->seller) {
                if ($request->subscriber) {
                    $emails = Subscription::all()->pluck('email')->toArray();
                    dispatch(new SendEmailJob($emails, $subject, $message));
                }
                if ($request->buyer) {
                    $emails = User::where('type', 'buyer')->pluck('email')->toArray();
                    dispatch(new SendEmailJob($emails, $subject, $message));
                }
                if ($request->seller) {
                    $emails = User::where('type', 'seller')->pluck('email')->toArray();
                    dispatch(new SendEmailJob($emails, $subject, $message));
                }
            } else {
                return redirect()->back()->with('error', 'Please Choose at Least One..');
            }
            return redirect()->back()->with('success', 'Emails Send Successfully!!!');
        } else {
            return redirect('login');
        }
    }
    //ck editor images upload
    public function CKUploads(Request $request)
    {

        if ($request->hasFile('upload')) {
            $originName = $request->file('upload')->getClientOriginalName();
            $fileName = pathinfo($originName, PATHINFO_FILENAME);
            $extension = $request->file('upload')->getClientOriginalExtension();
            $fileName = $fileName . '_' . time() . '.' . $extension;

            $request->file('upload')->move(public_path('uploads'), $fileName);

            $CKEditorFuncNum = $request->input('CKEditorFuncNum');
            $url = asset('uploads/' . $fileName);
            $msg = 'Image uploaded successfully';

            $response = [
                'uploaded' => true,
                'url' => $url,
                'message' => $msg,
            ];

            return response()->json($response);
        }

        return response()->json([
            'uploaded' => false,
            'message' => 'Image upload failed.',
        ]);
    }
}
