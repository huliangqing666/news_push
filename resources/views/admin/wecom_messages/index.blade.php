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

    <div class="card bg-base-100 shadow-sm mb-4">
        <div class="card-body p-4 lg:p-6">
        <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
            <div class="flex-1">
                <div class="text-base font-semibold">筛选与搜索</div>
                <div class="text-sm opacity-60 mt-1">按状态筛选，或按内容关键字搜索。</div>
            </div>
            <a href="{{ route('admin.wecom-messages.create') }}"
               class="btn btn-primary w-full sm:w-auto">
                投放新消息
            </a>
        </div>

        <form method="get" action="{{ route('admin.wecom-messages.index') }}" class="mt-5 grid grid-cols-1 lg:grid-cols-12 gap-3">
            <div class="lg:col-span-3">
                <label class="form-control w-full">
                    <div class="label py-0 mb-1">
                        <span class="label-text text-sm">状态</span>
                    </div>
                <select name="status" class="select select-bordered w-full">
                    @foreach ($tabs as $key => $label)
                        <option value="{{ $key }}" {{ (string)$status === (string)$key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                </label>
            </div>
            <div class="lg:col-span-7">
                <label class="form-control w-full">
                    <div class="label py-0 mb-1">
                        <span class="label-text text-sm">搜索内容</span>
                    </div>
                    <input name="q" value="{{ $q }}" placeholder="例如：快到期 / 订单 / 服务器"
                           class="input input-bordered w-full" />
                </label>
            </div>
            <div class="lg:col-span-2 flex items-end gap-2">
                <button class="btn btn-neutral w-full">查询</button>
            </div>
        </form>

        {{-- Desktop quick tabs --}}
        <div class="hidden sm:flex flex-wrap gap-2 mt-4">
            @foreach ($tabs as $key => $label)
                <a href="{{ route('admin.wecom-messages.index', array_filter(['status' => $key, 'q' => $q])) }}"
                   class="tab tab-bordered {{ (string)$status === (string)$key ? 'tab-active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
        </div>
    </div>

    {{-- Mobile cards --}}
    <div class="grid gap-3 sm:hidden">
        @forelse ($messages as $m)
            <a href="{{ route('admin.wecom-messages.show', $m) }}"
               class="card bg-base-100 shadow-sm active:opacity-90">
                <div class="card-body p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="text-sm font-semibold">#{{ $m->id }}</div>
                    @php
                        $badge = match($m->status) {
                            'sent' => 'badge-success',
                            'failed' => 'badge-error',
                            'sending' => 'badge-warning',
                            default => 'badge-ghost',
                        };
                    @endphp
                    <span class="badge {{ $badge }} badge-sm">
                        {{ $m->status }}
                    </span>
                </div>

                <div class="mt-2 text-sm leading-6 line-clamp-3">
                    {{ $m->content }}
                </div>

                <div class="mt-3 flex items-center justify-between gap-2 text-xs opacity-70">
                    <div class="flex items-center gap-2">
                        <div class="badge badge-ghost badge-sm">队列：{{ $m->queue }}</div>
                        @if($m->batch_total)
                            <div class="badge badge-outline badge-sm">{{ $m->batch_seq }}/{{ $m->batch_total }}</div>
                        @endif
                    </div>
                    <div class="font-medium opacity-90">#{{ $m->id }}</div>
                </div>

                <div class="mt-2 grid grid-cols-2 gap-2 text-xs opacity-70">
                    <div class="rounded-box bg-base-200 p-2.5">
                        <div>计划发送</div>
                        <div class="font-medium opacity-90 mt-0.5">{{ optional($m->scheduled_at)->format('m-d H:i') ?: '-' }}</div>
                    </div>
                    <div class="rounded-box bg-base-200 p-2.5">
                        <div>发送时间</div>
                        <div class="font-medium opacity-90 mt-0.5">{{ optional($m->sent_at)->format('m-d H:i') ?: '-' }}</div>
                    </div>
                </div>
                </div>
            </a>
        @empty
            <div class="card bg-base-100 shadow-sm">
                <div class="card-body p-6 text-center">
                    <div class="text-sm opacity-70">暂无数据</div>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Desktop table --}}
    <div class="hidden sm:block card bg-base-100 shadow-sm">
        <div class="overflow-x-auto">
        <table class="table table-zebra w-full">
            <thead>
                <tr>
                    <th class="w-20">ID</th>
                    <th>内容</th>
                    <th class="w-28">状态</th>
                    <th class="w-56">计划发送</th>
                    <th class="w-56">发送时间</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($messages as $m)
                <tr>
                    <td>
                        <a class="link link-hover font-medium" href="{{ route('admin.wecom-messages.show', $m) }}">{{ $m->id }}</a>
                    </td>
                    <td>
                        <div class="max-w-3xl truncate" title="{{ $m->content }}">{{ $m->content }}</div>
                    </td>
                    <td>
                        @php
                            $badge = match($m->status) {
                                'sent' => 'badge-success',
                                'failed' => 'badge-error',
                                'sending' => 'badge-warning',
                                default => 'badge-ghost',
                            };
                        @endphp
                        <span class="badge {{ $badge }} badge-sm">
                            {{ $m->status }}
                        </span>
                        @if($m->batch_total)
                            <span class="badge badge-outline badge-sm ml-2">{{ $m->batch_seq }}/{{ $m->batch_total }}</span>
                        @endif
                    </td>
                    <td>{{ optional($m->scheduled_at)->toDateTimeString() ?: '-' }}</td>
                    <td>{{ optional($m->sent_at)->toDateTimeString() ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td class="text-center opacity-70" colspan="5">暂无数据</td>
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

