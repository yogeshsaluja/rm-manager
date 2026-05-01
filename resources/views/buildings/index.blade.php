@extends('layouts.app')

@section('title', 'Buildings')

@section('content')
    <h1 class="text-2xl font-semibold text-slate-900">Buildings</h1>
    <p class="mt-1 text-slate-600">Manage properties via API or add UI later.</p>

    <div class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold text-slate-700">Name</th>
                    <th class="px-4 py-3 text-left font-semibold text-slate-700">Address</th>
                    <th class="px-4 py-3 text-right font-semibold text-slate-700">Flats</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($buildings as $b)
                    <tr>
                        <td class="px-4 py-3 font-medium text-slate-900">{{ $b->name }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $b->address ?? '—' }}</td>
                        <td class="px-4 py-3 text-right text-slate-600">{{ $b->flats_count }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-4 py-8 text-center text-slate-500">No buildings yet. Create via API.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
