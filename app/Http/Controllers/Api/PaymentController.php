<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\Payment;
use App\Services\BillingService;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(
        private BillingService $billing
    ) {}

    public function index(Request $request)
    {
        $query = Payment::query()->with('bill.tenant');

        if ($request->filled('billId')) {
            $query->where('bill_id', (int) $request->query('billId'));
        }

        return $query->orderByDesc('paid_at')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'bill_id' => ['required', 'integer', 'exists:bills,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'paid_at' => ['required', 'date'],
            'payment_method' => ['nullable', 'string', 'max:64'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $payment = Payment::query()->create([
            'bill_id' => $data['bill_id'],
            'amount' => $data['amount'],
            'paid_at' => $data['paid_at'],
            'payment_method' => $data['payment_method'] ?? null,
            'notes' => $data['notes'] ?? null,
        ]);

        $this->billing->applyPaymentToBill($payment->load('bill'));

        return response()->json($payment->load('bill'), 201);
    }

    public function destroy(Payment $payment)
    {
        $bill = $payment->bill;
        $payment->delete();

        if ($bill) {
            $this->billing->recalculateBillPaymentStatus($bill->fresh());
        }

        return response()->json(null, 204);
    }
}
