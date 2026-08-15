<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckLevel
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next,$level): Response
    {
        if(!Auth::check()){
            return redirect()->route('login');
        }
        $allowLevel=explode(',',$level);
        if(!in_array(Auth::user()->level,$allowLevel)){
            abort(403,"Bạn ko có quyền truy cập");
        }
        return $next($request);
    }
}
