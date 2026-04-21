<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendWecomTextJob;
use App\Models\WecomMessage;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WecomMessageAdminController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $keyword = (string) $request->query('q', '');

        $q = WecomMessage::query()->orderByDesc('id');
        if (is_string($status) && $status !== '') {
            $q->where('status', $status);
        }
        if ($keyword !== '') {
            $q->where('content', 'like', '%'.$keyword.'%');
        }

        $messages = $q->paginate(20)->withQueryString();

        return view('admin.wecom_messages.index', [
            'messages' => $messages,
            'status' => $status,
        ]);
    }

    public function create()
    {
        return view('admin.wecom_messages.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'content' => ['required', 'string', 'max:2000'],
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

        $batchKey = $repeatTimes > 1 ? Str::uuid()->toString() : null;
        $firstRecord = null;

        for ($i = 0; $i < $repeatTimes; $i++) {
            $scheduledAt = $startAt
                ? (clone $startAt)->addSeconds(($intervalSeconds ?? 0) * $i)
                : ($i === 0 ? null : now()->addSeconds(($intervalSeconds ?? 0) * $i));

            $record = WecomMessage::query()->create([
                'batch_key' => $batchKey,
                'batch_seq' => $repeatTimes > 1 ? ($i + 1) : null,
                'batch_total' => $repeatTimes > 1 ? $repeatTimes : null,
                'repeat_interval_seconds' => $intervalSeconds,
                'content' => $data['content'],
                'scheduled_at' => $scheduledAt,
                'queue' => 'wecom',
                'status' => 'queued',
                'queued_at' => now(),
            ]);

            $job = new SendWecomTextJob($record->content, $record->id);
            $pendingDispatch = dispatch($job);
            if ($scheduledAt) {
                $pendingDispatch->delay($scheduledAt);
            }

            $firstRecord ??= $record;
        }

        return redirect()
            ->route('admin.wecom-messages.show', $firstRecord)
            ->with('status', $repeatTimes > 1 ? "已入队：共 {$repeatTimes} 次通知" : '已入队');
    }

    public function show(WecomMessage $wecomMessage)
    {
        return view('admin.wecom_messages.show', [
            'message' => $wecomMessage,
        ]);
    }
}

