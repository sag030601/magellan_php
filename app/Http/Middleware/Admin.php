<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  $role
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            // If the user is not authenticated, redirect to login
            return redirect('/login');
        }

        // Get the currently authenticated user
        $user = Auth::user();
        if ($user->role <> 'admin') {
            return redirect('/login');
        }

        return $next($request);
    }
}
