<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function __construct(
        private WhatsAppService $whatsapp
    ) {}

    public function billReminder(Request $request)
    {
        $data = $request->validate([
            'bill_id' => ['required', 'integer', 'exists:bills,id'],
        ]);

        $bill = Bill::query()->findOrFail($data['bill_id']);
        $ok = $this->whatsapp->sendBillReminder($bill);

        return response()->json([
            'sent' => $ok,
            'bill_id' => $bill->id,
        ]);
    }
}
