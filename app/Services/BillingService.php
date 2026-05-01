<?php

namespace App\Services;

use App\Models\Bill;
use App\Models\Payment;
use App\Models\Tenant;
use Carbon\Carbon;

class BillingService
{
    public function computeTotal(
        string|float $rent,
        string|float $electricity,
        string|float $maintenance,
        string|float $lateFee
    ): string {
        $sum = (float) $rent + (float) $electricity + (float) $maintenance + (float) $lateFee;

        return number_format($sum, 2, '.', '');
    }

    public function syncBillTotal(Bill $bill): void
    {
        $bill->total_amount = $this->computeTotal(
            $bill->rent_amount,
            $bill->electricity_amount,
            $bill->maintenance_amount,
            $bill->late_fee_amount
        );
        $bill->saveQuietly();
    }

    /**
     * @param  array{electricity?: float|int|string, maintenance?: float|int|string, late_fee?: float|int|string}  $defaults
     * @return array{created: int, skipped: int}
     */
    public function generateMonthlyBills(int $year, int $month, int $dueDay = 5, array $defaults = []): array
    {
        $period = Carbon::create($year, $month, 1)->startOfDay();
        $dueDate = Carbon::create($year, $month, min($dueDay, $period->daysInMonth))->startOfDay();

        $electricity = $defaults['electricity'] ?? 0;
        $maintenance = $defaults['maintenance'] ?? 0;
        $lateFee = $defaults['late_fee'] ?? 0;

        $created = 0;
        $skipped = 0;

        Tenant::query()->with(['flat.building'])->chunk(50, function ($tenants) use ($period, $dueDate, $electricity, $maintenance, $lateFee, &$created, &$skipped) {
            foreach ($tenants as $tenant) {
                $flat = $tenant->flat;
                if (! $flat || ! $flat->building) {
                    $skipped++;

                    continue;
                }

                $exists = Bill::query()
                    ->where('tenant_id', $tenant->id)
                    ->whereDate('period_month', $period)
                    ->exists();

                if ($exists) {
                    $skipped++;

                    continue;
                }

                $rent = $tenant->monthly_rent;
                $total = $this->computeTotal($rent, $electricity, $maintenance, $lateFee);

                Bill::query()->create([
                    'tenant_id' => $tenant->id,
                    'building_id' => $flat->building_id,
                    'flat_id' => $flat->id,
                    'period_month' => $period,
                    'rent_amount' => $rent,
                    'electricity_amount' => $electricity,
                    'maintenance_amount' => $maintenance,
                    'late_fee_amount' => $lateFee,
                    'total_amount' => $total,
                    'status' => Bill::STATUS_UNPAID,
                    'due_date' => $dueDate,
                ]);

                $created++;
            }
        });

        return ['created' => $created, 'skipped' => $skipped];
    }

    public function applyPaymentToBill(Payment $payment): void
    {
        $bill = $payment->bill;
        if (! $bill) {
            return;
        }

        $paid = (float) $bill->payments()->sum('amount');

        if ($paid >= (float) $bill->total_amount) {
            $bill->status = Bill::STATUS_PAID;
            $bill->paid_at = $payment->paid_at;
            $bill->save();
        } else {
            if ($bill->status === Bill::STATUS_PAID) {
                $bill->status = Bill::STATUS_UNPAID;
                $bill->paid_at = null;
                $bill->save();
            }
        }
    }

    public function recalculateBillPaymentStatus(Bill $bill): void
    {
        $paid = (float) $bill->payments()->sum('amount');
        if ($paid >= (float) $bill->total_amount) {
            $latest = $bill->payments()->orderByDesc('paid_at')->first();
            $bill->status = Bill::STATUS_PAID;
            $bill->paid_at = $latest?->paid_at;
            $bill->save();
        } else {
            $bill->status = Bill::STATUS_UNPAID;
            $bill->paid_at = null;
            $bill->save();
        }
    }
}
