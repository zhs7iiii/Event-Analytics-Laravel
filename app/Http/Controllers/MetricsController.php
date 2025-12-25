<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MetricsController extends Controller
{
    public function dau(Request $request)
    {
        $from = $request->query('from', now()->subDays(30)->toDateString());
        $to = $request->query('to', now()->toDateString());

        $cacheKey = "metrics:dau:{$from}:{$to}";
        $data = cache()->remember($cacheKey,60,function() use($from, $to){
            return DB::table('daily_active_users')
                ->select('date',DB::raw('COUNT(*) as dau'))
                ->whereBetween('date',[$from,$to])
                ->groupBy('date')
                ->orderBy('date')
                ->get();
        });
        return response()->json([
            'metric' => 'DAU',
            'from' => $from,
            'to' => $to,
            'data' => $data
        ]);
    }

    public function wau(){
        $from = now()->subDays(6)->toDateString();
        $wau = DB::table('daily_active_users')
            ->where('date','>=',$from)
            ->distinct('user_id')
            ->count('user_id');
        return response()->json([
            'metrics' => 'WAU',
            'value' => $wau,
            'window_days' => 7,
        ]);
    }

    public function mau(){
        $from = now()->subDays(29)->toDateString();
        $wau = DB::table('daily_active_users')
            ->where('date','>=',$from)
            ->distinct('user_id')
            ->count('user_id');
        return response()->json([
            'metrics' => 'MAU',
            'value' => $wau,
            'window_days' => 30,
        ]);
    }

    public function funnels(string $name){
        $data = DB::table('funnels_result')
            ->where('funnel', $name)
            ->orderBy('step')
            ->get(['step','users']);

        return response()->json([
            'funnel' => $name,
            'steps' => $data
        ]);
    }
}
