<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    use HasFactory;
    protected $guarded=[];
    public function users()
    {
        return $this->hasMany(User::class, 'country', 'id');
    }
    // public static function getCountriesByApi()
    // {
    //     $url = env('DING_BASE_API_URL').'GetCountries';
    //     $curl = curl_init();
    //     curl_setopt($curl, CURLOPT_URL, $url);
    //     curl_setopt($curl, CURLOPT_HEADER, false);
    //     curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
    //     curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
    //     curl_setopt($curl, CURLOPT_HTTPHEADER, [
    //         'api_key: '.env('DING_APP_KEY'),
    //         'Content-Type: application/json',
    //     ]);
    //     $response = curl_exec($curl);
    //     $responseVal = json_decode($response);
    //     if($responseVal && $responseVal->Items) {
    //         return $responseVal->Items;
    //     }
    //     return [];
    // }
    // public static function saveCountries ($data) {
    //     $saveCountry = new  Country([
    //         'CountryIso'=> $data->CountryIso,
    //         'CountryName'=> $data->CountryName,
    //         'DialInfo'=> serialize($data->InternationalDialingInformation),
    //         'RegionCodes'=> serialize($data->RegionCodes)
    //     ]);
    //     $saveCountry->save();
    // }
    // public static function getCountry(){
    //     $getCountry=Country::all();
    //     if($getCountry){
    //         return $getCountry;
    //     }
    //     return [];

    // }
}
