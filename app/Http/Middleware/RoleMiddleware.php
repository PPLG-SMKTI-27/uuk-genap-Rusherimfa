<?php

namespace App\Http\Middleware;
use Illuminate\Support\Facades\Auth;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string
    $roles)
    
     {
    
     if (!Auth::check()) {
    
     return redirect('/login');
    
     }
    
    
     if (Auth::user()->role !== $roles) {
    
     abort(403); // atau redirect sesuai kebutuhan
    
     }
    
    
     return $next($request);
    
     }
    

}
