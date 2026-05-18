<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Joke;

class JokeController extends Controller
{
    public function index()
    {
        $q = Joke::orderByDesc('created_at')->get();

        //echo '<pre>'; print_r($q->toArray()); die;

        return response()->json($q);
    }
}
