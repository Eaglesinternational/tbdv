<?php

namespace App\Jobs;

use App\Models\AppNotification;
use App\Models\Payout;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProcessPayout implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $backoff = 60;

    public function __construct(public Payout $payout) {}

    public function handle(): void
    {
        $payout = $this->payout->load('teacher', 'payment');

        // Mark as processing
        $payout->update(['status' => 'processing']);

        try {
            // TODO: integrate actual payout gateway (Stripe Connect / Paystack Transfer)
            // For now, log and mark completed — replace with real API call
            Log::info('ProcessPayout: processing payout', ['payout_id' => $payout->id, 'method' => $payout->method]);

            $payout->update([
                'status'       => 'completed',
                'processed_at' => now(),
            ]);

            AppNotification::create([
                'user_id' => $payout->teacher_id,
                'type'    => 'payout',
                'title'   => 'Payout Processed 💸',
                'body'    => 'Your payout of ' . number_format($payout->amount, 2) . ' has been processed.',
                'data'    => ['payout_id' => $payout->id],
            ]);
        } catch (\Throwable $e) {
            $payout->update(['status' => 'failed']);
            Log::error('ProcessPayout failed', ['payout_id' => $payout->id, 'error' => $e->getMessage()]);
            throw $e;
        }
    }
}
