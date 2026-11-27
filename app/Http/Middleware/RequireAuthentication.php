<?php

namespace App\Http\Middleware;

use App\Services\Auth\CurrentUserContext;
use App\Services\Auth\SessionAuthenticator;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RequireAuthentication
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $context = app(CurrentUserContext::class);

        if (Auth::check() && ! $context->isLoggedIn()) {
            app(SessionAuthenticator::class)->logout($request);

            return redirect()->route('auth.login', ['account_removed' => 1]);
        }

        if (! $context->isLoggedIn() || ! $context->canAccessWorship()) {
            return redirect()->route('auth.login');
        }

        return $next($request);
    }
}
