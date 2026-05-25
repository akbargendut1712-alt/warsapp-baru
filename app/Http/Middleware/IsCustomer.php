<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsCustomer
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            // Check role - support both string '2' and integer 2
            $userRole = auth()->user()->role;
            if ($userRole == 2 || $userRole === '2') {
                return $next($request);
            }
            
            // If user is logged in but not a customer, redirect to login
            return redirect()->route('beranda')->with('msgError', 'Anda harus login sebagai customer');
        }

        // If not logged in at all, redirect to Google login
        return redirect()->route('auth.redirect');
    }
}
