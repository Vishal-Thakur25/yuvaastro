<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AddToken
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    public function handle(Request $request, Closure $next)
    {
        if (!$request->bearerToken()) {
            $token = $request->query('token')
                ?: $request->input('token')
                ?: $request->cookie('jwt_token')
                ?: $request->cookie('token');

            if (!empty($token)) {
                $request->headers->set('Authorization', 'Bearer ' . $token);
            }
        }

        return $next($request);
    }
}
