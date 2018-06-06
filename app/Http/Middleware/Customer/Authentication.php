<?php
namespace App\Http\Middleware\Customer;

use App\Models\Customer;
use Closure;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class Authentication
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        \Auth::shouldUse('user');
        if ($request->hasHeader('Authorization')) {
            try {
                /** @var array $token */
                $token = decrypt($request->header('Authorization'));
            } catch (\Exception $e) {
                throw New UnauthorizedHttpException(null, 'Authorization token is invalid', null, 401);
            }

            if (
                isset($token['user_id']) &&
                isset($token['user_type']) &&
                $token['user_type'] == Customer::class &&
                $user = Customer::find($token['user_id'])
            ) {
                \Auth::login($user);
            } else {
                throw new UnauthorizedHttpException(null, 'Authorization token is invalid', null, 401);
            }
        } else {
            throw new UnauthorizedHttpException(null, 'Authorization token is mandatory', null, 401);
        }

        return $next($request);
    }
}
