<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\SendWecomTextJob;
use App\Models\WecomMessage;
use Carbon\Carbon;
use Illuminate\Http\Request;

class WecomQueueController extends Controller
{
    public function queueText(Request $request)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'delay_seconds' => ['nullable', 'integer', 'min:0'],
            'delay_at' => ['nullable', 'date'],
            'repeat_times' => ['nullable', 'integer', 'min:1', 'max:20'],
            'repeat_interval_minutes' => ['nullable', 'integer', 'min:1', 'max:1440'],
        ]);

        $repeatTimes = (int) ($data['repeat_times'] ?? 1);
        $repeatTimes = max(1, min(20, $repeatTimes));

        $intervalMinutes = (int) ($data['repeat_interval_minutes'] ?? 10);
        $intervalMinutes = max(1, min(1440, $intervalMinutes));
        $intervalSeconds = $repeatTimes > 1 ? $intervalMinutes * 60 : null;

        if (!empty($data['delay_at'])) {
            $startAt = Carbon::parse($data['delay_at']);
        } elseif (array_key_exists('delay_seconds', $data) && $data['delay_seconds'] !== null) {
            $startAt = now()->addSeconds((int) $data['delay_seconds']);
        } else {
            $startAt = null;
        }

        $batchKey = $repeatTimes > 1 ? \Illuminate\Support\Str::uuid()->toString() : null;
        $firstId = null;

        for ($i = 0; $i < $repeatTimes; $i++) {
            $scheduledAt = $startAt
                ? (clone $startAt)->addSeconds(($intervalSeconds ?? 0) * $i)
                : ($i === 0 ? null : now()->addSeconds(($intervalSeconds ?? 0) * $i));

            $record = WecomMessage::query()->create([
                'batch_key' => $batchKey,
                'batch_seq' => $repeatTimes > 1 ? ($i + 1) : null,
                'batch_total' => $repeatTimes > 1 ? $repeatTimes : null,
                'repeat_interval_seconds' => $intervalSeconds,
                'content' => $data['message'],
                'scheduled_at' => $scheduledAt,
                'queue' => 'wecom',
                'status' => 'queued',
                'queued_at' => now(),
            ]);

            $job = new SendWecomTextJob($data['message'], $record->id);
            $pendingDispatch = dispatch($job);
            if ($scheduledAt) {
                $pendingDispatch->delay($scheduledAt);
            }

            $firstId ??= $record->id;
        }

        return response()->json([
            'ok' => true,
            'id' => $firstId,
            'queue' => 'wecom',
            'message' => $data['message'],
            'delay_seconds' => $data['delay_seconds'] ?? null,
            'delay_at' => $data['delay_at'] ?? null,
            'repeat_times' => $repeatTimes,
            'repeat_interval_minutes' => $repeatTimes > 1 ? $intervalMinutes : null,
        ]);
    }
}

