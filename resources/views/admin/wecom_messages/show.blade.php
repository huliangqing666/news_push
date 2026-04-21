@extends('admin.layout')

@section('title', '消息详情 #'.$message->id)
@section('subtitle', '查看发送状态、时间、响应与错误，便于排查。')

@section('content')
    @php
        $badge = match($message->status) {
            'sent' => 'badge-success',
            'failed' => 'badge-error',
            'sending' => 'badge-warning',
            default => 'badge-ghost',
        };
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div class="flex items-center gap-3">
            <div class="text-base font-semibold">#{{ $message->id }}</div>
            <span class="badge {{ $badge }}">{{ $message->status }}</span>
            @if($message->batch_total)
                <span class="badge badge-outline">{{ $message->batch_seq }}/{{ $message->batch_total }}</span>
            @endif
        </div>
        <div class="flex flex-col sm:flex-row gap-2">
            <a href="{{ route('admin.wecom-messages.index') }}" class="btn btn-ghost">返回列表</a>
            <a href="{{ route('admin.wecom-messages.create') }}" class="btn btn-primary">再投放一条</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 card bg-base-100 shadow-sm">
            <div class="card-body p-4 lg:p-6">
            <div class="flex items-center justify-between gap-2">
                <div class="text-lg font-semibold">消息内容</div>
                <button type="button"
                        onclick="navigator.clipboard && navigator.clipboard.writeText(@js($message->content))"
                        class="btn btn-ghost btn-sm">
                    复制内容
                </button>
            </div>
            <pre class="whitespace-pre-wrap text-sm leading-6 mt-3">{{ $message->content }}</pre>
            </div>
        </div>
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-4 lg:p-6">
            <div class="text-lg font-semibold">投放信息</div>
            <dl class="text-sm mt-3 space-y-2">
                <div class="flex items-start justify-between gap-3">
                    <dt class="opacity-60">队列</dt>
                    <dd class="font-medium">{{ $message->queue }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="opacity-60">计划发送</dt>
                    <dd>{{ optional($message->scheduled_at)->toDateTimeString() ?: '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="opacity-60">入队时间</dt>
                    <dd>{{ optional($message->queued_at)->toDateTimeString() ?: '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="opacity-60">发送时间</dt>
                    <dd>{{ optional($message->sent_at)->toDateTimeString() ?: '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="opacity-60">创建时间</dt>
                    <dd>{{ $message->created_at->toDateTimeString() }}</dd>
                </div>
            </dl>
            </div>
        </div>
    </div>

    <div class="mt-4 grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-4 lg:p-6">
            <div class="flex items-center justify-between gap-2">
                <div class="text-lg font-semibold">最近响应</div>
                <button type="button"
                        onclick="navigator.clipboard && navigator.clipboard.writeText(@js($message->last_response ?: ''))"
                        class="btn btn-ghost btn-sm">
                    复制
                </button>
            </div>
            <pre class="whitespace-pre-wrap text-xs leading-5 mt-3 overflow-x-auto">{{ $message->last_response ?: '-' }}</pre>
            </div>
        </div>
        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-4 lg:p-6">
            <div class="flex items-center justify-between gap-2">
                <div class="text-lg font-semibold">错误信息</div>
                <button type="button"
                        onclick="navigator.clipboard && navigator.clipboard.writeText(@js($message->last_error ?: ''))"
                        class="btn btn-ghost btn-sm">
                    复制
                </button>
            </div>
            <pre class="whitespace-pre-wrap text-xs leading-5 mt-3 overflow-x-auto text-error">{{ $message->last_error ?: '-' }}</pre>
            </div>
        </div>
    </div>
@endsection

