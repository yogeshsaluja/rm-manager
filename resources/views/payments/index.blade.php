@extends('layouts.app')

@section('title', 'Payments')

@section('content')
    <h1 class="text-2xl font-semibold text-slate-900">Payments</h1>
    <p class="mt-1 text-sm text-slate-600">Latest 100 records</p>

    <div class="mt-6 overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold text-slate-700">Paid at</th>
                    <th class="px-4 py-3 text-left font-semibold text-slate-700">Tenant</th>
                    <th class="px-4 py-3 text-right font-semibold text-slate-700">Amount</th>
                    <th class="px-4 py-3 text-left font-semibold text-slate-700">Method</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($payments as $p)
                    <tr>
                        <td class="px-4 py-3 text-slate-900">{{ $p->paid_at->format('Y-m-d H:i') }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $p->bill->tenant->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-right font-medium text-slate-900">{{ number_format($p->amount, 2) }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $p->payment_method ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-slate-500">No payments yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
