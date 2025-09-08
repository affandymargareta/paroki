<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    protected function redirectTo($request): ?string
    {
        if (! $request->expectsJson()) {
            $middleware = $request->route()?->middleware() ?? [];

            if (in_array('auth:admin', $middleware)) {
                return route('admin.login');
            }

            return route('user.login');
        }

        return null;
    }
}
