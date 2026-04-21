<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\SendWecomTextJob;
use App\Models\WecomMessage;
use Carbon\Carbon;
use Illuminate\Http\Request;

class WecomMessageAdminController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $q = WecomMessage::query()->orderByDesc('id');
        if (is_string($status) && $status !== '') {
            $q->where('status', $status);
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
        ]);

        $record = WecomMessage::query()->create([
            'content' => $data['content'],
            'queue' => 'wecom',
            'status' => 'queued',
            'queued_at' => now(),
        ]);

        $job = new SendWecomTextJob($record->content, $record->id);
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

        return redirect()
            ->route('admin.wecom-messages.show', $record)
            ->with('status', '已入队');
    }

    public function show(WecomMessage $wecomMessage)
    {
        return view('admin.wecom_messages.show', [
            'message' => $wecomMessage,
        ]);
    }
}

