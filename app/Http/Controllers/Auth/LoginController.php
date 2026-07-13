<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Auth;
use Redirect;
use Session;
use Laravel\Socialite\Facades\Socialite;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->setScopes(['openid', 'email'])->redirect();
    }
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->stateless()->user();
        } catch (\Exception $e) {
            return redirect('/login')->withErrors(['msg' => 'Google authentication failed. Please try again.']);
        }

        // Check if user exists with this email
        $existingUser = User::where('email', $googleUser->email)->first();

        if ($existingUser) {
            // If user exists, log them in
            Auth::login($existingUser);
        } else {
            // If user doesn't exist, create a new user
            return redirect('/register')->with('error', 'Please First Register Than You Can Log In');
            $newUser = new User();
            $newUser->name = $googleUser->name;
            $newUser->type = 'buyer';
            $newUser->email = $googleUser->email;
            $username = explode('@', $googleUser->email)[0];
            $newUser->status = 1;
            $newUser->username = $username;
            // Add any additional fields if needed
            $newUser->save();

            // Log in the newly created user
            Auth::login($newUser);
        }

        // Redirect authenticated user to desired location
        return redirect('/dashboard');
    }

    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')->redirect();
    }

    public function handleFacebookCallback()
    {
        try {
            $facebookUser = Socialite::driver('facebook')->user();
        } catch (\Exception $e) {
            return redirect('/login')->withErrors(['msg' => 'Facebook authentication failed. Please try again.']);
        }

        // Check if user exists with this email
        $existingUser = User::where('email', $facebookUser->email)->first();

        if ($existingUser) {
            // If user exists, log them in
            Auth::login($existingUser);
        } else {
            return redirect('/register')->with('error', 'Please First Register Than You Can Log In');
            // If user doesn't exist, create a new user
            $newUser = new User();
            $newUser->name = $facebookUser->name;
            $newUser->email = $facebookUser->email;
            $username = explode('@', $facebookUser->email)[0];
            $newUser->username = $username;
            $newUser->type = 'buyer';
            $newUser->status = 1;
            $newUser->save();

            // Log in the newly created user
            Auth::login($newUser);
        }

        // Redirect authenticated user to desired location
        return redirect('/dashboard');
    }

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    /**
     * Override the attemptLogin method to check user status.
     */
    protected function attemptLogin(Request $request)
    {
        // Get the credentials from the request
        $credentials = $request->only($this->username(), 'password');

        // Add the status check to the credentials array
        $credentials['status'] = 1;

        // Attempt to log the user in with the modified credentials
        return $this->guard()->attempt(
            $credentials,
            $request->filled('remember')
        );
    }
    /**
     * Override the sendFailedLoginResponse method to handle status 0.
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        $user = User::where($this->username(), $request->{$this->username()})->first();

        if ($user && $user->status == 0) {
            // Custom error message for users with status 0
            return redirect()->back()->withErrors([
                $this->username() => 'You can login when the admin approves your account.',
            ]);
        }

        // Default error message for other cases
        return redirect()->back()->withErrors([
            $this->username() => trans('auth.failed'),
        ]);
    }
    public function logout(Request $request)
    {
        Auth::logout();
        return Redirect::to('login');
        Session::flush();
    }
}
