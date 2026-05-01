@extends('layouts.app')

@section('title', 'Bills')

@section('content')
    <h1 class="text-2xl font-semibold text-slate-900">Bills</h1>
    <p class="mt-1 text-sm text-slate-600">Latest 100 records</p>

    <div class="mt-6 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold text-slate-700">Period</th>
                    <th class="px-4 py-3 text-left font-semibold text-slate-700">Tenant</th>
                    <th class="px-4 py-3 text-right font-semibold text-slate-700">Total</th>
                    <th class="px-4 py-3 text-left font-semibold text-slate-700">Status</th>
                    <th class="px-4 py-3 text-left font-semibold text-slate-700">Due</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($bills as $bill)
                    <tr>
                        <td class="px-4 py-3 text-slate-900">{{ $bill->period_month->format('Y-m') }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $bill->tenant->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-right font-medium text-slate-900">{{ number_format($bill->total_amount, 2) }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $bill->status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-900' }}">
                                {{ $bill->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $bill->due_date->format('Y-m-d') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-slate-500">No bills yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
