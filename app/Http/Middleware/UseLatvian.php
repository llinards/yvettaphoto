<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The admin and its login speak Latvian, the public site stays English.
 */
class UseLatvian
{
    public function handle(Request $request, Closure $next): Response
    {
        app()->setLocale('lv');

        return $next($request);
    }
}
