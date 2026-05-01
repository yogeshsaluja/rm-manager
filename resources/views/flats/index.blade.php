@extends('layouts.app')

@section('title', 'Flats')

@section('content')
    <h1 class="text-2xl font-semibold text-slate-900">Flats</h1>

    <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold text-slate-700">Building</th>
                    <th class="px-4 py-3 text-left font-semibold text-slate-700">Unit</th>
                    <th class="px-4 py-3 text-left font-semibold text-slate-700">Status</th>
                    <th class="px-4 py-3 text-left font-semibold text-slate-700">Tenant</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($flats as $f)
                    <tr>
                        <td class="px-4 py-3 text-slate-900">{{ $f->building->name ?? '—' }}</td>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $f->unit_code }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-0.5 text-xs font-medium {{ $f->status === 'occupied' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-700' }}">
                                {{ $f->status }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $f->tenant->name ?? '—' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-8 text-center text-slate-500">No flats yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
