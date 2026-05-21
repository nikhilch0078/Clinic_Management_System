<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
class RoleManager
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
{
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    if (Auth::user()->role === $role) {
        return $next($request);
    }

    $userRole = Auth::user()->role;
    return redirect()->route($userRole . '.dashboard')->with('error', 'Aapko is page ka access nahi hai.');
}
}
