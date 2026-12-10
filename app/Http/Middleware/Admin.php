<?php

namespace App\Http\Middleware;

use Closure;

class Admin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if ($request->user() && $request->user()->role === 'admin') {
            return $next($request);
        }

        request()->session()->flash('error', 'You do not have permission to access this page.');

        if ($request->user() && $request->user()->role === 'user') {
            return redirect()->route('user');
        }

        return redirect()->route('login.form');
    }
}
