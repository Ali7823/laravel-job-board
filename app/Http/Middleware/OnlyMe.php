<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class OnlyMe
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            if (Auth::user()->email == 'alia@a.com') {
                return $next($request);
            }

            return response([
                "message" => "Access is not permitted!"
            ], 403);
        }

        return redirect('/login');
    }
}
