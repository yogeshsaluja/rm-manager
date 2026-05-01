@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1 class="text-2xl font-semibold text-slate-900">Dashboard</h1>
    <p class="mt-1 text-slate-600">Overview of your portfolio</p>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Buildings</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $buildingsCount }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Occupancy</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $occupied }} / {{ $flatsTotal }}</p>
            <p class="mt-1 text-sm text-slate-500">{{ $occupancyRate }}% occupied</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Revenue (paid bills)</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ number_format($revenuePaid, 2) }}</p>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:col-span-2 lg:col-span-1">
            <p class="text-sm font-medium text-slate-500">Pending dues</p>
            <p class="mt-2 text-3xl font-semibold text-amber-700">{{ number_format($pendingDues, 2) }}</p>
        </div>
    </div>

    <p class="mt-10 text-sm text-slate-600">
        Use the <strong>REST API</strong> under <code class="rounded bg-slate-100 px-1 py-0.5 text-xs">/api</code> for integrations.
        Authenticate with Sanctum: <code class="rounded bg-slate-100 px-1 py-0.5 text-xs">POST /api/auth/login</code> then send
        <code class="rounded bg-slate-100 px-1 py-0.5 text-xs">Authorization: Bearer &lt;token&gt;</code>.
    </p>
@endsection
