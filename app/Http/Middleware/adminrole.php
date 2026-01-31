<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class adminrole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
     if (Auth::check()) {

    $role = Auth::user()->role;

    if ($role == 'admin') {
        return $next($request);
    } 
    else if($role == "receptionist"){
return redirect()->route('recep');
    }
    else if($role == "stylish"){
return redirect()->route('stylish');
    }
    else {
        return redirect()->route('website');
    }

} else {
    return redirect()->route('login');
}


           

        
    }
}
