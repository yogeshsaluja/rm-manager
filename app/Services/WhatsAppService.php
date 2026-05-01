<?php

namespace App\Services;

use App\Models\Bill;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public function sendBillReminder(Bill $bill): bool
    {
        $bill->loadMissing(['tenant.flat.building']);
        $tenant = $bill->tenant;
        if (! $tenant || ! $tenant->phone) {
            Log::warning('WhatsApp bill reminder skipped: no phone', ['bill_id' => $bill->id]);

            return false;
        }

        $provider = strtolower((string) config('services.whatsapp.provider', env('WHATSAPP_PROVIDER', 'mock')));
        $body = sprintf(
            'Reminder: Rent bill for %s (%s) — period %s. Total %s. Due %s. Status: %s.',
            $tenant->name,
            $tenant->flat?->unit_code ?? 'unit',
            $bill->period_month->format('Y-m'),
            $bill->total_amount,
            $bill->due_date->format('Y-m-d'),
            $bill->status
        );

        if ($provider === 'twilio') {
            return $this->sendViaTwilio($tenant->phone, $body);
        }

        Log::info('[WhatsApp mock] '.$body, ['to' => $tenant->phone]);

        return true;
    }

    private function sendViaTwilio(string $to, string $body): bool
    {
        $sid = config('services.twilio.account_sid');
        $token = config('services.twilio.auth_token');
        $from = config('services.twilio.whatsapp_from');

        if (! $sid || ! $token || ! $from) {
            Log::error('Twilio WhatsApp not configured');

            return false;
        }

        $normalizedTo = str_starts_with($to, 'whatsapp:') ? $to : 'whatsapp:'.$to;
        $normalizedFrom = str_starts_with($from, 'whatsapp:') ? $from : 'whatsapp:'.$from;

        $response = Http::withBasicAuth($sid, $token)
            ->asForm()
            ->post('https://api.twilio.com/2010-04-01/Accounts/'.$sid.'/Messages.json', [
                'From' => $normalizedFrom,
                'To' => $normalizedTo,
                'Body' => $body,
            ]);

        if (! $response->successful()) {
            Log::error('Twilio WhatsApp failed', ['response' => $response->body()]);

            return false;
        }

        return true;
    }
}
