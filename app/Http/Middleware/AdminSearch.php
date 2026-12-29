<?php

namespace App\Http\Middleware;

use App\Support\AdminSearch as Lists;
use Closure;
use Illuminate\Http\Request;

/** Narrows a dashboard list to what was typed in its search box, so controllers stay as they are. */
class AdminSearch
{
    public function handle(Request $request, Closure $next)
    {
        $list = Lists::current();
        if ($list && $request->isMethod('GET') && Lists::text() !== '') {
            // The signed-in account has to be read before the users list is narrowed.
            $request->user();
            $list[0]::addGlobalScope('admin-search', function ($query) use ($list) {
                if (Lists::current() === $list && ($text = Lists::text()) !== '') {
                    Lists::apply($query, $list, $text);
                }
            });
        }

        return $next($request);
    }
}
