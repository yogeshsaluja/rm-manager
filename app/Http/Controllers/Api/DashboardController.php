<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Building;
use App\Models\Flat;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $buildingsCount = Building::query()->count();
        $flatsTotal = Flat::query()->count();
        $occupied = Flat::query()->where('status', Flat::STATUS_OCCUPIED)->count();
        $vacant = $flatsTotal - $occupied;
        $occupancyRate = $flatsTotal > 0 ? round(($occupied / $flatsTotal) * 100, 2) : 0;

        $revenuePaid = (float) Bill::query()->where('status', Bill::STATUS_PAID)->sum('total_amount');
        $pendingDues = (float) Bill::query()->where('status', Bill::STATUS_UNPAID)->sum('total_amount');

        return response()->json([
            'buildings' => $buildingsCount,
            'flats_total' => $flatsTotal,
            'flats_occupied' => $occupied,
            'flats_vacant' => $vacant,
            'occupancy_rate_percent' => $occupancyRate,
            'revenue_paid_total' => $revenuePaid,
            'pending_dues_total' => $pendingDues,
        ]);
    }
}
