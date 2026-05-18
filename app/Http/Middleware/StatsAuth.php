<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class StatsAuth
{
    public function handle(Request $request, Closure $next)
    {
        $flag = Session::get('stats_authenticated');

        if (!$flag) {
            return redirect()->route('stats.login');
        }

        return $next($request);
    }
}
