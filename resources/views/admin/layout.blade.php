<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', '后台管理') - {{ config('app.name') }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="bg-slate-50 text-slate-900 antialiased">
    @php
        $nav = [
            [
                'label' => '消息列表',
                'route' => 'admin.wecom-messages.index',
                'active' => request()->routeIs('admin.wecom-messages.index') || request()->routeIs('admin.wecom-messages.show'),
            ],
            [
                'label' => '投放消息',
                'route' => 'admin.wecom-messages.create',
                'active' => request()->routeIs('admin.wecom-messages.create'),
            ],
        ];
    @endphp

    <div class="min-h-screen md:flex">
        {{-- Desktop sidebar --}}
        <aside class="hidden md:flex md:w-64 md:flex-col md:fixed md:inset-y-0 md:bg-white md:border-r">
            <div class="px-5 py-5">
                <div class="text-sm font-semibold text-slate-900">{{ config('app.name') }}</div>
                <div class="text-xs text-slate-500 mt-0.5">通知管理面板</div>
            </div>
            <nav class="px-3 pb-5 space-y-1">
                @foreach ($nav as $item)
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm transition
                       {{ $item['active'] ? 'bg-slate-900 text-white' : 'text-slate-700 hover:bg-slate-50 hover:text-slate-900' }}">
                        <span class="font-medium">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>
            <div class="mt-auto px-5 py-4 border-t text-xs text-slate-500">
                <div>队列：<span class="font-medium text-slate-700">{{ env('QUEUE_CONNECTION', 'database') }}</span></div>
            </div>
        </aside>

        {{-- Content --}}
        <div class="flex-1 md:pl-64">
            {{-- Mobile top bar --}}
            <header class="md:hidden sticky top-0 z-10 border-b bg-white/90 backdrop-blur">
                <div class="px-4 py-3 flex items-center justify-between">
                    <div class="min-w-0">
                        <div class="text-sm font-semibold truncate">{{ config('app.name') }}</div>
                        <div class="text-xs text-slate-500 truncate">@yield('title', '后台管理')</div>
                    </div>
                    <a href="{{ route('admin.wecom-messages.create') }}"
                       class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-3 py-2 text-xs font-medium text-white">
                        新建
                    </a>
                </div>
            </header>

            <main class="mx-auto max-w-6xl px-4 py-4 sm:py-6 pb-20 md:pb-8">
                <div class="hidden md:block mb-5">
                    <div class="text-2xl font-semibold text-slate-900">@yield('title', '后台管理')</div>
                    <div class="text-sm text-slate-600 mt-1">@yield('subtitle')</div>
                </div>

            @if (session('status'))
                <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-emerald-900 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-rose-900 text-sm">
                    <div class="font-medium mb-1">表单有错误：</div>
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
            </main>

            {{-- Mobile bottom nav --}}
            <nav class="md:hidden fixed bottom-0 inset-x-0 border-t bg-white">
                <div class="grid grid-cols-2">
                    @foreach ($nav as $item)
                        <a href="{{ route($item['route']) }}"
                           class="px-3 py-3 text-center text-sm font-medium
                           {{ $item['active'] ? 'text-slate-900' : 'text-slate-600' }}">
                            <div class="mx-auto w-fit px-3 py-1 rounded-full {{ $item['active'] ? 'bg-slate-900 text-white' : 'bg-slate-50' }}">
                                {{ $item['label'] }}
                            </div>
                        </a>
                    @endforeach
                </div>
            </nav>
        </div>
    </div>
</body>
</html>

