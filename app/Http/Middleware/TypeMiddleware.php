<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TypeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $type): Response
    {
        if ($request->user() && $request->user()->type !== $type) {
            if ($request->user()->type === 'admin') {
                return redirect('/home');
            } elseif ($request->user()->type === 'user') {
                return redirect('/');
                // return redirect('/user/home');
            } else {
                return redirect('/guest/home');
            }
        }
        return $next($request);
    }
}
