@extends('admin.layout')

@section('title', '消息详情 #'.$message->id)
@section('subtitle', '查看发送状态、时间、响应与错误，便于排查。')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <div class="flex items-center gap-3">
            <div class="text-sm font-semibold text-slate-900">#{{ $message->id }}</div>
            <span class="rounded-full px-2.5 py-1 border text-xs font-medium
                @if($message->status==='sent') border-emerald-200 bg-emerald-50 text-emerald-900
                @elseif($message->status==='failed') border-rose-200 bg-rose-50 text-rose-900
                @elseif($message->status==='sending') border-amber-200 bg-amber-50 text-amber-900
                @else border-slate-200 bg-slate-50 text-slate-800 @endif">
                {{ $message->status }}
            </span>
        </div>
        <div class="flex flex-col sm:flex-row gap-2">
            <a href="{{ route('admin.wecom-messages.index') }}"
               class="inline-flex justify-center items-center rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                返回列表
            </a>
            <a href="{{ route('admin.wecom-messages.create') }}"
               class="inline-flex justify-center items-center rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">
                再投放一条
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="lg:col-span-2 rounded-2xl border bg-white p-4 sm:p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2 mb-3">
                <div class="text-sm font-semibold text-slate-900">消息内容</div>
                <button type="button"
                        onclick="navigator.clipboard && navigator.clipboard.writeText(@js($message->content))"
                        class="text-xs font-medium text-slate-700 hover:text-slate-900 underline underline-offset-2">
                    复制内容
                </button>
            </div>
            <pre class="whitespace-pre-wrap text-sm leading-6 text-slate-900">{{ $message->content }}</pre>
        </div>
        <div class="rounded-2xl border bg-white p-4 sm:p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-900 mb-3">投放信息</div>
            <dl class="text-sm space-y-2">
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-slate-500">队列</dt>
                    <dd class="text-slate-900 font-medium">{{ $message->queue }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-slate-500">计划发送</dt>
                    <dd class="text-slate-900">{{ optional($message->scheduled_at)->toDateTimeString() ?: '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-slate-500">入队时间</dt>
                    <dd class="text-slate-900">{{ optional($message->queued_at)->toDateTimeString() ?: '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-slate-500">发送时间</dt>
                    <dd class="text-slate-900">{{ optional($message->sent_at)->toDateTimeString() ?: '-' }}</dd>
                </div>
                <div class="flex items-start justify-between gap-3">
                    <dt class="text-slate-500">创建时间</dt>
                    <dd class="text-slate-900">{{ $message->created_at->toDateTimeString() }}</dd>
                </div>
            </dl>
        </div>
    </div>

    <div class="mt-4 grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="rounded-2xl border bg-white p-4 sm:p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2 mb-3">
                <div class="text-sm font-semibold text-slate-900">最近响应</div>
                <button type="button"
                        onclick="navigator.clipboard && navigator.clipboard.writeText(@js($message->last_response ?: ''))"
                        class="text-xs font-medium text-slate-700 hover:text-slate-900 underline underline-offset-2">
                    复制
                </button>
            </div>
            <pre class="whitespace-pre-wrap text-xs leading-5 text-slate-800 overflow-x-auto">{{ $message->last_response ?: '-' }}</pre>
        </div>
        <div class="rounded-2xl border bg-white p-4 sm:p-5 shadow-sm">
            <div class="flex items-center justify-between gap-2 mb-3">
                <div class="text-sm font-semibold text-slate-900">错误信息</div>
                <button type="button"
                        onclick="navigator.clipboard && navigator.clipboard.writeText(@js($message->last_error ?: ''))"
                        class="text-xs font-medium text-slate-700 hover:text-slate-900 underline underline-offset-2">
                    复制
                </button>
            </div>
            <pre class="whitespace-pre-wrap text-xs leading-5 text-rose-800 overflow-x-auto">{{ $message->last_error ?: '-' }}</pre>
        </div>
    </div>
@endsection

