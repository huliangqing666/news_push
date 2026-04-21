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
        ]);

        $record = WecomMessage::query()->create([
            'content' => $data['message'],
            'queue' => 'wecom',
            'status' => 'queued',
            'queued_at' => now(),
        ]);

        $job = new SendWecomTextJob($data['message'], $record->id);
        $pendingDispatch = dispatch($job);

        if (!empty($data['delay_at'])) {
            $at = Carbon::parse($data['delay_at']);
            $record->update(['scheduled_at' => $at]);
            $pendingDispatch->delay($at);
        } elseif (array_key_exists('delay_seconds', $data) && $data['delay_seconds'] !== null) {
            $at = now()->addSeconds((int) $data['delay_seconds']);
            $record->update(['scheduled_at' => $at]);
            $pendingDispatch->delay($at);
        }

        return response()->json([
            'ok' => true,
            'id' => $record->id,
            'queue' => 'wecom',
            'message' => $data['message'],
            'delay_seconds' => $data['delay_seconds'] ?? null,
            'delay_at' => $data['delay_at'] ?? null,
        ]);
    }
}

