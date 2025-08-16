<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class Organizer
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response {
        //Check if user is exits or not
        $user = Auth::user(); 
        //Check user type
        if ($user->user_type == 'Organizer') {
            return $next($request);
        } else {
            return redirect('login');
        }
    }
}
