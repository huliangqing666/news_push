<!DOCTYPE html>
<html lang="zh-CN" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', '后台管理') - {{ config('app.name') }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-screen bg-base-200 text-base-content antialiased">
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

    <div class="drawer lg:drawer-open">
        <input id="admin-drawer" type="checkbox" class="drawer-toggle" />

        <div class="drawer-content">
            {{-- Top navbar --}}
            <div class="navbar bg-base-100 border-b sticky top-0 z-20">
                <div class="flex-none lg:hidden">
                    <label for="admin-drawer" class="btn btn-ghost btn-square" aria-label="打开菜单">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </label>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex flex-col min-w-0">
                        <span class="font-semibold truncate">{{ config('app.name') }}</span>
                        <span class="text-xs opacity-60 truncate">@yield('title', '后台管理')</span>
                    </div>
                </div>
                <div class="flex-none">
                    <a href="{{ route('admin.wecom-messages.create') }}" class="btn btn-primary btn-sm">
                        投放消息
                    </a>
                </div>
            </div>

            <main class="max-w-6xl mx-auto p-4 lg:p-6">
                <div class="hidden lg:block mb-5">
                    <div class="text-2xl font-semibold">@yield('title', '后台管理')</div>
                    <div class="text-sm opacity-70 mt-1">@yield('subtitle')</div>
                </div>

                @if (session('status'))
                    <div class="alert alert-success mb-4">
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error mb-4">
                        <div>
                            <div class="font-medium">表单有错误</div>
                            <ul class="list-disc pl-5 text-sm mt-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>

        <div class="drawer-side z-30">
            <label for="admin-drawer" aria-label="关闭菜单" class="drawer-overlay"></label>
            <aside class="bg-base-100 w-72 min-h-full border-r">
                <div class="p-5 border-b">
                    <div class="text-lg font-semibold">{{ config('app.name') }}</div>
                    <div class="text-sm opacity-60 mt-1">通知管理</div>
                </div>

                <ul class="menu p-4 gap-1">
                    @foreach ($nav as $item)
                        <li>
                            <a href="{{ route($item['route']) }}" class="{{ $item['active'] ? 'active' : '' }}">
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <div class="p-5 border-t text-sm opacity-70">
                    <div>队列：<span class="font-medium opacity-90">{{ env('QUEUE_CONNECTION', 'database') }}</span></div>
                </div>
            </aside>
        </div>
    </div>
</body>
</html>

