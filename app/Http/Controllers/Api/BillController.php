<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Tenant;
use App\Services\BillingService;
use Illuminate\Http\Request;

class BillController extends Controller
{
    public function __construct(
        private BillingService $billing
    ) {}

    public function index(Request $request)
    {
        $query = Bill::query()->with(['tenant.flat.building', 'flat', 'building']);

        if ($request->filled('buildingId')) {
            $query->where('building_id', (int) $request->query('buildingId'));
        }

        if ($request->filled('tenantId')) {
            $query->where('tenant_id', (int) $request->query('tenantId'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        return $query->orderByDesc('period_month')->orderByDesc('id')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tenant_id' => ['required', 'integer', 'exists:tenants,id'],
            'period_month' => ['required', 'date'],
            'rent_amount' => ['required', 'numeric', 'min:0'],
            'electricity_amount' => ['nullable', 'numeric', 'min:0'],
            'maintenance_amount' => ['nullable', 'numeric', 'min:0'],
            'late_fee_amount' => ['nullable', 'numeric', 'min:0'],
            'due_date' => ['required', 'date'],
            'status' => ['nullable', 'in:unpaid,paid'],
            'notes' => ['nullable', 'string'],
        ]);

        $tenant = Tenant::query()->with('flat')->findOrFail($data['tenant_id']);
        $flat = $tenant->flat;
        if (! $flat) {
            abort(422, 'Tenant has no flat.');
        }

        $period = \Carbon\Carbon::parse($data['period_month'])->startOfMonth();

        $bill = new Bill([
            'tenant_id' => $tenant->id,
            'building_id' => $flat->building_id,
            'flat_id' => $flat->id,
            'period_month' => $period,
            'rent_amount' => $data['rent_amount'],
            'electricity_amount' => $data['electricity_amount'] ?? 0,
            'maintenance_amount' => $data['maintenance_amount'] ?? 0,
            'late_fee_amount' => $data['late_fee_amount'] ?? 0,
            'due_date' => $data['due_date'],
            'status' => $data['status'] ?? Bill::STATUS_UNPAID,
            'notes' => $data['notes'] ?? null,
        ]);

        $bill->total_amount = $this->billing->computeTotal(
            $bill->rent_amount,
            $bill->electricity_amount,
            $bill->maintenance_amount,
            $bill->late_fee_amount
        );

        if ($bill->status === Bill::STATUS_PAID && ! $bill->paid_at) {
            $bill->paid_at = now();
        }

        $bill->save();

        return response()->json($bill->load(['tenant', 'building', 'flat']), 201);
    }

    public function generateMonthly(Request $request)
    {
        $data = $request->validate([
            'year' => ['required', 'integer', 'min:2000', 'max:2100'],
            'month' => ['required', 'integer', 'min:1', 'max:12'],
            'due_day' => ['nullable', 'integer', 'min:1', 'max:28'],
            'electricity' => ['nullable', 'numeric', 'min:0'],
            'maintenance' => ['nullable', 'numeric', 'min:0'],
            'late_fee' => ['nullable', 'numeric', 'min:0'],
        ]);

        $defaults = array_filter([
            'electricity' => $data['electricity'] ?? null,
            'maintenance' => $data['maintenance'] ?? null,
            'late_fee' => $data['late_fee'] ?? null,
        ], fn ($v) => $v !== null);

        $result = $this->billing->generateMonthlyBills(
            $data['year'],
            $data['month'],
            $data['due_day'] ?? 5,
            $defaults
        );

        return response()->json($result);
    }

    public function show(Bill $bill)
    {
        return $bill->load(['tenant.flat.building', 'payments']);
    }

    public function update(Request $request, Bill $bill)
    {
        $data = $request->validate([
            'rent_amount' => ['sometimes', 'numeric', 'min:0'],
            'electricity_amount' => ['nullable', 'numeric', 'min:0'],
            'maintenance_amount' => ['nullable', 'numeric', 'min:0'],
            'late_fee_amount' => ['nullable', 'numeric', 'min:0'],
            'due_date' => ['sometimes', 'date'],
            'status' => ['sometimes', 'in:unpaid,paid'],
            'paid_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $bill->fill($data);

        if (isset($data['status']) && $data['status'] === Bill::STATUS_PAID && ! $bill->paid_at) {
            $bill->paid_at = now();
        }

        if (isset($data['status']) && $data['status'] === Bill::STATUS_UNPAID) {
            $bill->paid_at = null;
        }

        $bill->save();

        $this->billing->syncBillTotal($bill);

        return $bill->fresh()->load(['tenant', 'building', 'flat']);
    }

    public function destroy(Bill $bill)
    {
        $bill->delete();

        return response()->json(null, 204);
    }
}
