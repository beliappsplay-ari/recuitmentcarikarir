<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DisableCompanyRegistration
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if this is a POST request to register route with company role
        if ($request->isMethod('post') && $request->is('register')) {
            $role = $request->input('role');
            
            // If someone tries to register as company, redirect with error
            if ($role === 'company') {
                return redirect()->back()
                    ->withErrors(['role' => __('Company registration is currently disabled. Only candidate registration is allowed.')])
                    ->withInput();
            }
        }

        return $next($request);
    }
}
