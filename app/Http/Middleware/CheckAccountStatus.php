<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PhpParser\Builder\Use_;
use Symfony\Component\HttpFoundation\Response;

class CheckAccountStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->user() && !auth()->user()->is_active) {
            return redirect()->route('login')->withErrors(['account' => 'Votre compte est désactivé. Veuillez contacter l\'administrateur.']);
        }
        return $next($request);
    }
}
