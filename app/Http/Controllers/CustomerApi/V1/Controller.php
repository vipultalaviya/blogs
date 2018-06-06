<?php

namespace App\Http\Controllers\CustomerApi\V1;

use App\Http\Controllers\CustomerApi\Controller as BaseController;

class Controller extends BaseController
{
    /**
     * @var \App\Models\User|null
     */
    protected $user;

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $this->user = \Auth::user();

            return $next($request);
        });
    }
}
