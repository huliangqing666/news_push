<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class QueueController extends Controller
{
    public function stats(Request $request)
    {
        $queue = (string) ($request->query('queue') ?: 'wecom');
        $driver = (string) config('queue.default');

        if ($driver !== 'database') {
            return response()->json([
                'ok' => false,
                'driver' => $driver,
                'message' => '当前未使用 database 队列，无法用该接口统计。',
            ], 400);
        }

        $now = Carbon::now()->timestamp;

        $base = DB::table('jobs')->where('queue', $queue);

        $ready = (clone $base)
            ->whereNull('reserved_at')
            ->where('available_at', '<=', $now)
            ->count();

        $delayed = (clone $base)
            ->whereNull('reserved_at')
            ->where('available_at', '>', $now)
            ->count();

        $reserved = (clone $base)
            ->whereNotNull('reserved_at')
            ->count();

        return response()->json([
            'ok' => true,
            'driver' => 'database',
            'queue' => $queue,
            'ready' => $ready,
            'delayed' => $delayed,
            'reserved' => $reserved,
            'total' => $ready + $delayed + $reserved,
        ]);
    }
}

