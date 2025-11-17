<?php

namespace App\Http\Middleware;

use App\Providers\RouteServiceProvider;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$guards): Response
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                //write code for redirect both for admin or front in case login already done
                if ($request->is('admin') || $request->is('admin/*')) {
                    //redirect backend
                    return redirect(RouteServiceProvider::ADMIN);
                } else {
                    //redirect frontend
                    return redirect(RouteServiceProvider::HOME);
                    //return redirect(RouteServiceProvider::Admin);
                }
            }
        }
        return $next($request);

        // $guards = empty($guards) ? [null] : $guards;

        // foreach ($guards as $guard) {
        //     // if (Auth::guard($guard)->check()) {
        //     //     return redirect(RouteServiceProvider::HOME);
        //     // }
        //     switch ($guard) {
        //         case 'admin':
        //             if (Auth::guard($guard)->check()) {
        //                 return redirect('/admin/dashboard');
        //             }
        //             break;
        //         default:
        //             if (Auth::guard($guard)->check()) {
        //                 return redirect('/dashboard');
        //             }
        //             break;
        //     }
        // }

        // return $next($request);
    }
}
