<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Flat;
use Illuminate\Http\Request;

class FlatController extends Controller
{
    public function index(Request $request)
    {
        $query = Flat::query()->with('building')->orderBy('building_id')->orderBy('unit_code');

        if ($request->filled('buildingId')) {
            $query->where('building_id', (int) $request->query('buildingId'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        return $query->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'building_id' => ['required', 'integer', 'exists:buildings,id'],
            'unit_code' => ['required', 'string', 'max:64'],
            'status' => ['nullable', 'in:vacant,occupied'],
        ]);

        $data['status'] = $data['status'] ?? Flat::STATUS_VACANT;

        $flat = Flat::query()->create($data);

        return response()->json($flat->load('building'), 201);
    }

    public function show(Flat $flat)
    {
        return $flat->load(['building', 'tenant']);
    }

    public function update(Request $request, Flat $flat)
    {
        $data = $request->validate([
            'building_id' => ['sometimes', 'integer', 'exists:buildings,id'],
            'unit_code' => ['sometimes', 'string', 'max:64'],
            'status' => ['sometimes', 'in:vacant,occupied'],
        ]);

        $flat->update($data);

        return $flat->fresh()->load('building');
    }

    public function destroy(Flat $flat)
    {
        $flat->delete();

        return response()->json(null, 204);
    }
}
