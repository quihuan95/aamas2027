<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RegistrationPortal
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(config('aamas.registration_open') || $request->routeIs('onepay.ipn', 'visa.verify'), 404);

        return $next($request);
    }
}
