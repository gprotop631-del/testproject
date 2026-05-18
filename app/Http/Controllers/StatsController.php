<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class StatsController extends Controller
{
    public function loginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $expectedLogin = env('STATS_LOGIN', 'admin');
        $expectedPassword = env('STATS_PASSWORD', 'secret');

        //echo $credentials['login']; die;

        if ($credentials['login'] === $expectedLogin && $credentials['password'] === $expectedPassword)
            Session::put('stats_authenticated', true);
        else
            return back()->withErrors(['login' => 'Invalid credentials.']);

        return redirect()->route('stats.index');
    }

    public function logout()
    {
        Session::forget('stats_authenticated');
        return redirect()->route('stats.login');
    }

    public function index()
    {
        if (!Session::get('stats_authenticated'))
            return redirect()->route('stats.login');

        return view('stats');
    }
}
