<?php

namespace App\Http\Controllers\CustomerApi\V1\Auth;

use App\Models\Customer;
use Illuminate\Http\Request;
use App\Http\Controllers\CustomerApi\Controller;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $this->validate($request, [
            'email' => 'required|email|exists:oc_customer,email',
            'password' => 'required',
        ]);

        if ($user = Customer::whereEmail($request->get('email'))->first()) {
            if (\Hash::check($request->get('password'), $user->password)) {

                return [
                    'status' => true,
                    'token' => $user->generateApiToken($user),
                ];
            } else {
                return response()->json([
                    'message' => '422 Unprocessable Entity',
                    'errors' => [
                        'password' => ['Invalid Password'],
                    ]
                ], 422);
            }
        } else {
            return response()->json([
                'message' => '422 Unprocessable Entity',
                'errors' => [
                    'password' => ['Your Account is De-Active.'],
                ]
            ], 422);
        }


    }

}
