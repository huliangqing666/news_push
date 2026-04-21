@extends('admin.layout')

@section('title', '投放消息')
@section('subtitle', '支持立即发送、延迟秒数或指定时间。建议优先用“指定时间”。')

@section('content')
    <form method="post" action="{{ route('admin.wecom-messages.store') }}" class="max-w-2xl">
        @csrf

        <div class="rounded-2xl border bg-white p-4 sm:p-5 shadow-sm">
            <div class="text-sm font-semibold text-slate-900">消息内容</div>
            <div class="text-xs text-slate-500 mt-0.5">将以企业微信机器人“文本消息”方式推送。</div>

            <div class="mt-4">
                <label class="block text-xs font-medium text-slate-700 mb-1">内容</label>
                <textarea name="content" rows="7"
                          class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm leading-6 focus:outline-none focus:ring-2 focus:ring-slate-300"
                          placeholder="例如：订单 #12345 将在 30 分钟后到期，请尽快处理…">{{ old('content') }}</textarea>
                <div class="text-xs text-slate-500 mt-1">最多 2000 字。</div>
            </div>
        </div>

        <div class="rounded-2xl border bg-white p-4 sm:p-5 shadow-sm mt-4">
            <div class="text-sm font-semibold text-slate-900">发送时间</div>
            <div class="text-xs text-slate-500 mt-0.5">三选一：立即发送 / 延迟秒数 / 指定时间（优先）。</div>

            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">延迟秒数（可选）</label>
                    <input type="number" min="0" name="delay_seconds" value="{{ old('delay_seconds') }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-slate-300"
                           placeholder="例如：30">
                    <div class="text-xs text-slate-500 mt-1">不填则视为“立即发送”。</div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-700 mb-1">指定时间（可选）</label>
                    <input type="text" name="delay_at" value="{{ old('delay_at') }}"
                           class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-slate-300"
                           placeholder="例如：2026-04-21 18:30:00">
                    <div class="text-xs text-slate-500 mt-1">填写后会优先按该时间发送。</div>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center gap-3 mt-4">
            <button type="submit"
                    class="inline-flex justify-center items-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-medium text-white hover:bg-slate-800 w-full sm:w-auto">
                入队投放
            </button>
            <a href="{{ route('admin.wecom-messages.index') }}"
               class="inline-flex justify-center items-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50 w-full sm:w-auto">
                返回列表
            </a>
        </div>
    </form>
@endsection

