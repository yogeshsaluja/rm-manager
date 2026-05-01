<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Building;
use App\Models\Flat;
use App\Models\Payment;
use App\Models\Tenant;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $buildingsCount = Building::query()->count();
        $flatsTotal = Flat::query()->count();
        $occupied = Flat::query()->where('status', Flat::STATUS_OCCUPIED)->count();
        $occupancyRate = $flatsTotal > 0 ? round(($occupied / $flatsTotal) * 100, 1) : 0;
        $revenuePaid = (float) Bill::query()->where('status', Bill::STATUS_PAID)->sum('total_amount');
        $pendingDues = (float) Bill::query()->where('status', Bill::STATUS_UNPAID)->sum('total_amount');

        return view('dashboard', compact(
            'buildingsCount',
            'flatsTotal',
            'occupied',
            'occupancyRate',
            'revenuePaid',
            'pendingDues'
        ));
    }

    public function buildings(): View
    {
        $buildings = Building::query()->withCount('flats')->orderBy('name')->get();

        return view('buildings.index', compact('buildings'));
    }

    public function flats(): View
    {
        $flats = Flat::query()->with(['building', 'tenant'])->orderBy('building_id')->orderBy('unit_code')->get();

        return view('flats.index', compact('flats'));
    }

    public function tenants(): View
    {
        $tenants = Tenant::query()->with(['flat.building'])->orderBy('name')->get();

        return view('tenants.index', compact('tenants'));
    }

    public function bills(): View
    {
        $bills = Bill::query()->with(['tenant', 'building', 'flat'])->orderByDesc('period_month')->limit(100)->get();

        return view('bills.index', compact('bills'));
    }

    public function payments(): View
    {
        $payments = Payment::query()->with('bill.tenant')->orderByDesc('paid_at')->limit(100)->get();

        return view('payments.index', compact('payments'));
    }
}
