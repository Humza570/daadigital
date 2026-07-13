<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class ProfileController extends Controller
{
    public function index()
    {
        if (Auth::check() && (Auth::user()->type == 'seller' || Auth::user()->type == 'admin' || Auth::user()->type == 'buyer')) {
            $profile = User::where('id', Auth::user()->id)->first();
            return view('seller.profile', compact('profile'));
        } else {
            return redirect('login');
        }
    }
    public function storeupdate(Request $request)
    {
        if (Auth::check() && (Auth::user()->type == 'seller' || Auth::user()->type == 'admin' || Auth::user()->type == 'buyer')) {

            $checkRecord = User::find($request->id);
            $profileImage = $request->file('profileImage');
            $homeImage = $request->file('homepage');
            $homepage = $checkRecord->homepage_image;
            $avatar = $checkRecord->avatar;
            // Existing avatar or default avatar
            if ($profileImage) {
                $destinationPath = public_path('Profile/'); // upload path

                if ($checkRecord && $checkRecord->avatar) {
                    // Delete the previous profile image
                    File::delete($destinationPath . $checkRecord->avatar);
                }

                $profileImageName = date('YmdHis') . "." . $profileImage->getClientOriginalExtension();
                $profileImage->move($destinationPath, $profileImageName);
                // Get the full path of the uploaded image
                $imagePath = $destinationPath . $profileImageName;

                // Update avatar field with the new profile image name
                $avatar = $profileImageName;
            }
            if ($homeImage) {
                $destinationPath = public_path('HomePage/'); // upload path

                if ($checkRecord && $checkRecord->homepage_image) {
                    // Delete the previous profile image
                    File::delete($destinationPath . $checkRecord->homepage_image);
                }

                $profileImageName = date('YmdHis') . "." . $homeImage->getClientOriginalExtension();
                $homeImage->move($destinationPath, $profileImageName);
                // Get the full path of the uploaded image
                $imagePath = $destinationPath . $profileImageName;
                // Update avatar field with the new profile image name
                $homepage = $profileImageName;
            }
            $checkRecord->profile_heading = $request->profile_heading;
            $checkRecord->profile_text = $request->profile_text;
            $checkRecord->avatar = $avatar;
            $checkRecord->homepage_image = $homepage;
            $checkRecord->save();
            return redirect()->back()->with('success', 'Profile Successfully Updated');
        } else {
            return redirect('login');
        }
    }
   
}
