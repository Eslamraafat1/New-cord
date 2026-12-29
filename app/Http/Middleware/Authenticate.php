<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        if (! $request->expectsJson()) {

            if(request()->is('admin*') || request()->is('dashboard*') || request()->is('faqs*')){
                return route('admin.login');
            }

            //return route('front.home');
        }

        return null;
    }
}
