<?php

namespace App\Http\Controllers\CustomerApi\V1;

use App\Models\Country;
use Illuminate\Http\Request;
use App\Http\Controllers\CustomerApi\Controller;

class CountryController extends Controller
{
    public function index()
    {
    	// $counries = Counrty::active()->get()->map(function (Counrty $country) {
    	// 	return [
    	// 		'id' => $country->country_id,
    	// 	];
    	// });

    	return [
    		'status' => true,
    		'countries' => Country::all()
    	];
    }
}
