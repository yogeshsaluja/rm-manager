@extends('layouts.app')

@section('title', 'Tenants')

@section('content')
    <h1 class="text-2xl font-semibold text-slate-900">Tenants</h1>

    <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold text-slate-700">Name</th>
                    <th class="px-4 py-3 text-left font-semibold text-slate-700">Flat</th>
                    <th class="px-4 py-3 text-left font-semibold text-slate-700">Phone</th>
                    <th class="px-4 py-3 text-right font-semibold text-slate-700">Rent</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($tenants as $t)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $t->name }}</td>
                        <td class="px-4 py-3 text-slate-600">
                            {{ $t->flat->building->name ?? '' }} — {{ $t->flat->unit_code ?? '' }}
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $t->phone ?? '—' }}</td>
                        <td class="px-4 py-3 text-right text-slate-900">{{ number_format($t->monthly_rent, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-slate-500">No tenants yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
