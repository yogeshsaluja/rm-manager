<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Building;
use Illuminate\Http\Request;

class BuildingController extends Controller
{
    public function index()
    {
        return Building::query()->orderBy('name')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $building = Building::query()->create($data);

        return response()->json($building, 201);
    }

    public function show(Building $building)
    {
        return $building;
    }

    public function update(Request $request, Building $building)
    {
        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $building->update($data);

        return $building->fresh();
    }

    public function destroy(Building $building)
    {
        $building->delete();

        return response()->json(null, 204);
    }
}
