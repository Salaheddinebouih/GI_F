<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;

class DebugController extends Controller
{
    public function homeQueryCount()
    {
        $queryCount = 0;
        $totalTime = 0;

        DB::listen(function (QueryExecuted $query) use (&$queryCount, &$totalTime) {
            $queryCount++;
            $totalTime += $query->time;
        });

        $startTime = microtime(true);
        $page = Page::where('category', 'home')->first();
        $duration = (microtime(true) - $startTime) * 1000;

        return response()->json([
            'query_count' => $queryCount,
            'total_query_time_ms' => round($totalTime, 2),
            'total_request_time_ms' => round($duration, 2),
            'page_id' => $page?->id,
            'settings_keys' => count($page?->settings ?? []),
        ]);
    }

    public function homeRaw()
    {
        $startTime = microtime(true);
        $page = Page::where('category', 'home')->first();
        $duration = (microtime(true) - $startTime) * 1000;

        return response()->json([
            'request_time_ms' => round($duration, 2),
            'data' => $page,
        ]);
    }

}
