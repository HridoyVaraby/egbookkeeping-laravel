<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectWwwToApex
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->environment('local') || ! filter_var(env('FORCE_APEX_REDIRECT', true), FILTER_VALIDATE_BOOLEAN)) {
            return $next($request);
        }

        $host = $request->getHost();

        if (str_starts_with(strtolower($host), 'www.')) {
            $apexHost = substr($host, 4);
            $scheme = $request->getScheme();
            $uri = $request->getRequestUri();

            return redirect()->away("{$scheme}://{$apexHost}{$uri}", 301);
        }

        return $next($request);
    }
}
