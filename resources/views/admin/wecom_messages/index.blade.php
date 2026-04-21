@extends('admin.layout')

@section('title', '企业微信消息')
@section('subtitle', '查看投放记录、搜索内容、快速定位失败原因。')

@section('content')
    @php
        $tabs = [
            '' => '全部',
            'queued' => '已入队',
            'sending' => '发送中',
            'sent' => '已发送',
            'failed' => '失败',
        ];
        $q = (string) request()->query('q', '');
    @endphp

    <div class="rounded-2xl border bg-white p-4 sm:p-5 mb-4 shadow-sm">
        <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
            <div class="flex-1">
                <div class="text-sm font-medium text-slate-900">筛选与搜索</div>
                <div class="text-xs text-slate-500 mt-0.5">支持按状态筛选，或按内容关键字搜索。</div>
            </div>
            <a href="{{ route('admin.wecom-messages.create') }}"
               class="inline-flex justify-center items-center rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800 w-full sm:w-auto">
                投放新消息
            </a>
        </div>

        <form method="get" action="{{ route('admin.wecom-messages.index') }}" class="mt-4 grid grid-cols-1 sm:grid-cols-12 gap-3">
            <div class="sm:col-span-4">
                <label class="block text-xs font-medium text-slate-700 mb-1">状态</label>
                <select name="status" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-300">
                    @foreach ($tabs as $key => $label)
                        <option value="{{ $key }}" {{ (string)$status === (string)$key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-6">
                <label class="block text-xs font-medium text-slate-700 mb-1">搜索内容</label>
                <input name="q" value="{{ $q }}" placeholder="例如：快到期 / 订单 / 服务器"
                       class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-slate-300" />
            </div>
            <div class="sm:col-span-2 flex items-end gap-2">
                <button class="w-full rounded-xl bg-slate-900 px-4 py-2 text-sm font-medium text-white hover:bg-slate-800">
                    查询
                </button>
            </div>
        </form>

        {{-- Desktop quick tabs --}}
        <div class="hidden sm:flex flex-wrap gap-2 mt-4 text-sm">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('admin.wecom-messages.index', array_filter(['status' => $key, 'q' => $q])) }}"
                   class="rounded-xl border px-3 py-1.5 transition
                   {{ (string)$status === (string)$key ? 'bg-slate-900 border-slate-900 text-white' : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </div>

    {{-- Mobile cards --}}
    <div class="grid gap-3 sm:hidden">
        @forelse ($messages as $m)
            <a href="{{ route('admin.wecom-messages.show', $m) }}"
               class="block rounded-2xl border bg-white p-4 shadow-sm active:bg-slate-50">
                <div class="flex items-start justify-between gap-3">
                    <div class="text-sm font-semibold text-slate-900">#{{ $m->id }}</div>
                    <span class="shrink-0 rounded-full px-2.5 py-1 border text-xs font-medium
                        @if($m->status==='sent') border-emerald-200 bg-emerald-50 text-emerald-900
                        @elseif($m->status==='failed') border-rose-200 bg-rose-50 text-rose-900
                        @elseif($m->status==='sending') border-amber-200 bg-amber-50 text-amber-900
                        @else border-slate-200 bg-slate-50 text-slate-800 @endif">
                        {{ $m->status }}
                    </span>
                </div>

                <div class="mt-2 text-sm text-slate-900 leading-6 line-clamp-3">
                    {{ $m->content }}
                </div>

                <div class="mt-2 grid grid-cols-2 gap-2 text-xs text-slate-600">
                    <div class="rounded-xl bg-slate-50 p-2.5">
                        <div class="text-slate-500">计划发送</div>
                        <div class="text-slate-700 mt-0.5">{{ optional($m->scheduled_at)->format('m-d H:i') ?: '-' }}</div>
                    </div>
                    <div class="rounded-xl bg-slate-50 p-2.5">
                        <div class="text-slate-500">发送时间</div>
                        <div class="text-slate-700 mt-0.5">{{ optional($m->sent_at)->format('m-d H:i') ?: '-' }}</div>
                    </div>
                </div>
            </a>
        @empty
            <div class="rounded-2xl border bg-white p-6 text-center text-slate-600 text-sm shadow-sm">暂无数据</div>
        @endforelse
    </div>

    {{-- Desktop table --}}
    <div class="hidden sm:block overflow-hidden rounded-2xl border bg-white shadow-sm">
        <div class="overflow-x-auto">
        <table class="min-w-[860px] w-full text-sm">
            <thead class="bg-slate-50 text-slate-700 sticky top-0">
                <tr>
                    <th class="px-3 py-2 text-left w-16">ID</th>
                    <th class="px-3 py-2 text-left">内容</th>
                    <th class="px-3 py-2 text-left w-28">状态</th>
                    <th class="px-3 py-2 text-left w-48">计划发送</th>
                    <th class="px-3 py-2 text-left w-48">发送时间</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($messages as $m)
                <tr class="border-t hover:bg-slate-50">
                    <td class="px-3 py-2">
                        <a class="text-slate-900 underline underline-offset-2"
                           href="{{ route('admin.wecom-messages.show', $m) }}">{{ $m->id }}</a>
                    </td>
                    <td class="px-3 py-2">
                        <div class="max-w-3xl truncate" title="{{ $m->content }}">{{ $m->content }}</div>
                    </td>
                    <td class="px-3 py-2">
                        <span class="rounded-full px-2.5 py-1 border text-xs font-medium
                            @if($m->status==='sent') border-emerald-200 bg-emerald-50 text-emerald-900
                            @elseif($m->status==='failed') border-rose-200 bg-rose-50 text-rose-900
                            @elseif($m->status==='sending') border-amber-200 bg-amber-50 text-amber-900
                            @else border-slate-200 bg-slate-50 text-slate-800 @endif">
                            {{ $m->status }}
                        </span>
                    </td>
                    <td class="px-3 py-2 text-slate-700">{{ optional($m->scheduled_at)->toDateTimeString() ?: '-' }}</td>
                    <td class="px-3 py-2 text-slate-700">{{ optional($m->sent_at)->toDateTimeString() ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td class="px-3 py-6 text-center text-slate-600" colspan="5">暂无数据</td>
                </tr>
            @endforelse
            </tbody>
        </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $messages->links() }}
    </div>
@endsection

