<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo($request)
    {
        if (! $request->expectsJson()) {
            $result['code'] = 401;
            $result['error'] = true;
            $result['message'] = 'Unauthenticated';
            return response()->json($result);
        }

        /* if (! $request->expectsJson()) {
            return redirect('/login');
        } */
    }
}
