<?php

namespace App\Http\Controllers;

use App\Models\ChildSubCategory;
use Illuminate\Http\Request;
use \App\Models\SubCategory;
use \App\Models\City;
use App\Models\Extension;
use Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class CommonController extends Controller
{
    public function getcities(Request $request)
    {
        $countryId = $request->input('countryid');
        $search = $request->input('search');

        // Fetch cities based on the country ID and the search term (if provided)
        $getcontactcities = City::where('country_id', $countryId)
            ->where('name', 'like', '%' . $search . '%')
            ->orderBy('name', 'asc')
            ->get(['id', 'name']);

        // Return the cities in a JSON format suitable for Select2
        return response()->json(['getcontactcities' => $getcontactcities]);
    }

    //getsubcategories
    public function getsubcategories(Request $request)
    {
        if (Auth::check() && (Auth::user()->type == 'admin' || Auth::user()->type == 'seller')) {
            if ($request->sub_category_id) {
                $subcategories = ChildSubCategory::where('sub_category', $request->sub_category_id)->get();
                $sen['subcategories'] = $subcategories->toArray();
                return Response::json($sen);
            } else {
                $subcategories = SubCategory::where('parent_category', $request->category_id)->get();
                $sen['subcategories'] = $subcategories->toArray();
                return Response::json($sen);
            }
        } else {
            return Redirect::to('login');
        }
    }
    //getsubcategorydata
    public function getsubcategorydata(Request $request)
    {
        if (Auth::check() && (Auth::user()->type == 'admin' || Auth::user()->type == 'seller')) {
            if ($request->type == 'child') {
                $subcategorydata = Extension::where('child_sub_category', $request->subcategory_id)->get();
                if ($subcategorydata->isEmpty()) {
                    $subc = ChildSubCategory::where('id', $request->subcategory_id)->first();
                    $subcategorydata = Extension::where('parent_sub_category', $subc->sub_category)->whereNull('child_sub_category')->get();
                } else {
                    $subcategorydata = Extension::where('child_sub_category', $request->subcategory_id)->get();
                }
            } else {
                $subcategorydata = Extension::where('parent_sub_category', $request->subcategory_id)->whereNull('child_sub_category')->get();
            }
            $sen['subcategorydata'] = $subcategorydata->toArray();
            return Response::json($sen);
        } else {
            return Redirect::to('login');
        }
    }
}
