<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Flat;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $query = Tenant::query()->with(['flat.building']);

        if ($request->filled('q')) {
            $q = '%'.$request->query('q').'%';
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', $q)
                    ->orWhere('phone', 'like', $q)
                    ->orWhere('email', 'like', $q);
            });
        }

        if ($request->filled('buildingId')) {
            $query->whereHas('flat', fn ($f) => $f->where('building_id', (int) $request->query('buildingId')));
        }

        return $query->orderBy('name')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'flat_id' => ['required', 'integer', 'exists:flats,id'],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:64'],
            'email' => ['nullable', 'email', 'max:255'],
            'move_in_date' => ['required', 'date'],
            'monthly_rent' => ['required', 'numeric', 'min:0'],
            'deposit' => ['nullable', 'numeric', 'min:0'],
            'id_proof_url' => ['nullable', 'string', 'max:2048'],
        ]);

        return DB::transaction(function () use ($data) {
            $flat = Flat::query()->lockForUpdate()->findOrFail($data['flat_id']);
            if ($flat->tenant()->exists()) {
                abort(422, 'Flat already has a tenant.');
            }

            $tenant = Tenant::query()->create($data);
            $flat->update(['status' => Flat::STATUS_OCCUPIED]);

            return response()->json($tenant->load(['flat.building']), 201);
        });
    }

    public function show(Tenant $tenant)
    {
        return $tenant->load(['flat.building']);
    }

    public function update(Request $request, Tenant $tenant)
    {
        $data = $request->validate([
            'flat_id' => ['sometimes', 'integer', 'exists:flats,id'],
            'name' => ['sometimes', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:64'],
            'email' => ['nullable', 'email', 'max:255'],
            'move_in_date' => ['sometimes', 'date'],
            'monthly_rent' => ['sometimes', 'numeric', 'min:0'],
            'deposit' => ['nullable', 'numeric', 'min:0'],
            'id_proof_url' => ['nullable', 'string', 'max:2048'],
        ]);

        return DB::transaction(function () use ($data, $tenant) {
            if (isset($data['flat_id']) && (int) $data['flat_id'] !== (int) $tenant->flat_id) {
                $newFlat = Flat::query()->lockForUpdate()->findOrFail($data['flat_id']);
                if ($newFlat->tenant()->where('id', '!=', $tenant->id)->exists()) {
                    abort(422, 'Target flat already has a tenant.');
                }
                Flat::query()->where('id', $tenant->flat_id)->update(['status' => Flat::STATUS_VACANT]);
                $tenant->flat_id = $data['flat_id'];
                $newFlat->update(['status' => Flat::STATUS_OCCUPIED]);
            }

            $tenant->fill($data);
            $tenant->save();

            return $tenant->fresh()->load(['flat.building']);
        });
    }

    public function destroy(Tenant $tenant)
    {
        DB::transaction(function () use ($tenant) {
            $flatId = $tenant->flat_id;
            $tenant->delete();
            Flat::query()->where('id', $flatId)->update(['status' => Flat::STATUS_VACANT]);
        });

        return response()->json(null, 204);
    }
}
