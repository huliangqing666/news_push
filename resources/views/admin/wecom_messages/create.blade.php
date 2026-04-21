@extends('admin.layout')

@section('title', '投放消息')
@section('subtitle', '支持立即发送、延迟秒数或指定时间。建议优先用“指定时间”。')

@section('content')
    <form method="post" action="{{ route('admin.wecom-messages.store') }}" class="max-w-2xl">
        @csrf

        <div class="card bg-base-100 shadow-sm">
            <div class="card-body p-4 lg:p-6">
                <div class="text-lg font-semibold">消息内容</div>
                <div class="text-sm opacity-60 mt-1">以企业微信机器人“文本消息”推送。</div>

                <label class="form-control mt-4">
                    <div class="label py-0 mb-1">
                        <span class="label-text">内容</span>
                    </div>
                    <textarea name="content" rows="7" class="textarea textarea-bordered w-full leading-6"
                              placeholder="例如：订单 #12345 将在 30 分钟后到期，请尽快处理…">{{ old('content') }}</textarea>
                    <div class="label py-0 mt-1">
                        <span class="label-text-alt opacity-60">最多 2000 字。</span>
                    </div>
                </label>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm mt-4">
            <div class="card-body p-4 lg:p-6">
                <div class="text-lg font-semibold">发送时间</div>
                <div class="text-sm opacity-60 mt-1">立即 / 延迟秒数 / 指定时间（优先）。</div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <label class="form-control">
                        <div class="label py-0 mb-1">
                            <span class="label-text">延迟秒数（可选）</span>
                        </div>
                        <input type="number" min="0" name="delay_seconds" value="{{ old('delay_seconds') }}"
                               class="input input-bordered w-full" placeholder="例如：30" />
                        <div class="label py-0 mt-1">
                            <span class="label-text-alt opacity-60">不填则视为“立即发送”。</span>
                        </div>
                    </label>

                    <label class="form-control">
                        <div class="label py-0 mb-1">
                            <span class="label-text">指定时间（可选）</span>
                        </div>
                        @php
                            $oldDelayAt = (string) old('delay_at', '');
                            $oldDelayAt = str_replace(' ', 'T', $oldDelayAt);
                        @endphp
                        <input type="datetime-local" name="delay_at" value="{{ $oldDelayAt }}"
                               class="input input-bordered w-full" />
                        <div class="label py-0 mt-1">
                            <span class="label-text-alt opacity-60">填写后会优先按该时间发送。</span>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <div class="card bg-base-100 shadow-sm mt-4">
            <div class="card-body p-4 lg:p-6">
                <div class="text-lg font-semibold">重复通知</div>
                <div class="text-sm opacity-60 mt-1">用于“快到期提醒”这类场景：未处理时重复推送。</div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <label class="form-control">
                        <div class="label py-0 mb-1">
                            <span class="label-text">通知次数（含第一次）</span>
                        </div>
                        <input type="number" min="1" max="20" name="repeat_times" value="{{ old('repeat_times', 1) }}"
                               class="input input-bordered w-full" placeholder="例如：3" />
                        <div class="label py-0 mt-1">
                            <span class="label-text-alt opacity-60">默认 1 次（只通知一次）。</span>
                        </div>
                    </label>

                    <label class="form-control">
                        <div class="label py-0 mb-1">
                            <span class="label-text">间隔（分钟）</span>
                        </div>
                        <input type="number" min="1" max="1440" name="repeat_interval_minutes" value="{{ old('repeat_interval_minutes', 10) }}"
                               class="input input-bordered w-full" placeholder="例如：10" />
                        <div class="label py-0 mt-1">
                            <span class="label-text-alt opacity-60">当通知次数 &gt; 1 时生效。</span>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 mt-4">
            <button type="submit" class="btn btn-primary w-full sm:w-auto">入队投放</button>
            <a href="{{ route('admin.wecom-messages.index') }}" class="btn btn-ghost w-full sm:w-auto">返回列表</a>
        </div>
    </form>
@endsection

