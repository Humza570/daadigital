<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        if (Auth::check() && (Auth::user()->type == 'admin' || Auth::user()->type == 'seller' || Auth::user()->type == 'buyer')) {
            $user = User::where('id', Auth::user()->id)->first();
            if ($user) {
                $user->last_login = now();
                $user->save();
            }
            return redirect()->intended($request->query('redirect', 'dashboard'));
        } elseif (Auth::check() && (Auth::user()->type == 'author')) {
            $user = User::where('id', Auth::user()->id)->first();
            if ($user) {
                $user->last_login = now();
                $user->save();
            }
            return redirect()->route('posts.all.post');
        } else {
            return redirect('login');
        }
    }
}
