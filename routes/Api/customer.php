<?php

DingoRoute::version('v1', function () {
	DingoRoute::group(['prefix' => 'customer', 'namespace' => 'App\Http\Controllers\CustomerApi\V1'], function () {
		DingoRoute::group(['prefix' => 'auth', 'namespace' => 'Auth'], function () {
			 DingoRoute::post('login', 'LoginController@login');
		});
		
		DingoRoute::get('countries', 'CountryController@index');
		// DingoRoute::group(['middleware' => 'userAuth'], function() {

		// });
	});
});