<?php

namespace App\Http\Middleware;

use Closure;
use Tymon\JWTAuth\Middleware\GetUserFromToken;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Auth;

class TokenExpiryMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {

        $response['status'] = false;
        $response['data'] = (object)[];

        if (!$token = JWTAuth::getToken()) {
            $response['message'] = 'Token is required!';
            return response()->json($response);
        }

        try {
            $user = JWTAuth::authenticate($token);
        } catch (TokenExpiredException $e) {
            $response['message'] = 'Token Expired! Please Login Again.';
            return response()->json($response);

        } catch (JWTException $e) {

            $response['message'] = 'Invalid Token! Please Provide the correct token.';
            return response()->json($response);
        }

        if (!$user) {
            $response['message'] = 'User not found!';
            return response()->json($response, 401);
        }

        return $next($request);
    }
}
