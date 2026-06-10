<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Middleware\RequirePassword;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ConfirmPassword extends RequirePassword
{
    /**
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next, ...$parameters): Response
    {
        if (shouldSkipPasswordConfirmation()) {
            return $next($request);
        }

        return parent::handle($request, $next, ...$parameters);
    }
}
