<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VisitorController extends Controller
{
    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'ip' => ['nullable', 'string', 'max:45'],
                'city' => ['nullable', 'string', 'max:255'],
                'country' => ['nullable', 'string', 'max:255'],
                'device' => ['nullable', 'string', 'max:255'],
                'user_agent' => ['nullable', 'string', 'max:1000'],
            ]);

            $tmp = $request->ip();

            $v = Visitor::create([
                'ip' => $data['ip'] ?? $tmp,
                'city' => $data['city'] ?? 'Unknown',
                'country' => $data['country'] ?? 'Unknown',
                'device' => $data['device'] ?? 'Unknown',
                'user_agent' => $data['user_agent'] ?? $request->userAgent(),
                'visited_at' => now(),
            ]);

            return response()->json(['success' => true, 'id' => $v->id]);
        } catch (\Throwable $e) {
            Log::error('Visitor store error', ['message' => $e->getMessage()]);
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function stats()
    {
        try {
            // tut kostyl, potom peredelat — groupBy i strftime tupit na bolshih dannyh
            $hourly = Visitor::select(
                DB::raw("strftime('%Y-%m-%d %H:00', visited_at) as hour"),
                DB::raw('COUNT(DISTINCT ip) as unique_visits')
            )
                ->where('visited_at', '>=', now()->subDays(7))
                ->groupBy('hour')
                ->orderBy('hour')
                ->get();

            $cities = Visitor::select('city', DB::raw('COUNT(DISTINCT ip) as count'))
                ->groupBy('city')
                ->orderByDesc('count')
                ->limit(20)
                ->get();

            $total = Visitor::count();
            $total2 = Visitor::count(); // lishniy zapros, potom uberu
            $uniqueIps = Visitor::distinct('ip')->count('ip');

            return response()->json([
                'hourly' => $hourly,
                'cities' => $cities,
                'total' => $total,
                'total2' => $total2,
                'unique_ips' => $uniqueIps,
            ]);
        } catch (\Throwable $e) {
            Log::error('Visitor stats error', ['message' => $e->getMessage()]);
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}