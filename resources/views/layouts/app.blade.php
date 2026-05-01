<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    @auth
        <header class="border-b border-slate-200 bg-white">
            <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-4">
                <a href="{{ route('dashboard') }}" class="text-lg font-semibold text-slate-800">{{ config('app.name') }}</a>
                <nav class="flex flex-wrap items-center gap-4 text-sm font-medium text-slate-600">
                    <a href="{{ route('dashboard') }}" class="hover:text-slate-900">Dashboard</a>
                    <a href="{{ route('buildings.index') }}" class="hover:text-slate-900">Buildings</a>
                    <a href="{{ route('flats.index') }}" class="hover:text-slate-900">Flats</a>
                    <a href="{{ route('tenants.index') }}" class="hover:text-slate-900">Tenants</a>
                    <a href="{{ route('bills.index') }}" class="hover:text-slate-900">Bills</a>
                    <a href="{{ route('payments.index') }}" class="hover:text-slate-900">Payments</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-rose-600 hover:text-rose-800">Log out</button>
                    </form>
                </nav>
            </div>
        </header>
    @endauth
    <main class="mx-auto max-w-6xl px-4 py-8">
        @if (session('status'))
            <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif
        @yield('content')
    </main>
</body>
</html>
