<?php

namespace App\Services;

use App\Models\Donation;
use App\Models\EmailLog;
use App\Models\RecurringDonation;
use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EmailDeliveryService
{
    public function send(
        string $key,
        string $type,
        string $email,
        string $subject,
        Mailable $mail,
        ?User $user = null,
        ?Donation $donation = null,
        ?RecurringDonation $recurringDonation = null,
    ): bool {
        return (bool) Cache::lock('email-log:'.hash('sha256', $key), 120)->get(function () use ($key, $type, $email, $subject, $mail, $user, $donation, $recurringDonation): bool {
            $log = EmailLog::query()->firstOrCreate(['idempotency_key' => $key], [
                'user_id' => $user?->id,
                'donation_id' => $donation?->id,
                'recurring_donation_id' => $recurringDonation?->id,
                'recipient' => $email,
                'subject' => $subject,
                'type' => $type,
                'status' => 'pending',
            ]);

            if ($log->status === 'sent') {
                return true;
            }

            if (! $log->wasRecentlyCreated && $log->status === 'pending'
                && $log->updated_at?->gt(now()->subMinutes(5))) {
                return false;
            }

            $log->update([
                'status' => 'pending',
                'failure_reason' => null,
                'attempts' => $log->attempts + 1,
            ]);

            try {
                Mail::to($email)->send($mail);
                $log->update(['status' => 'sent', 'sent_at' => now()]);

                return true;
            } catch (Throwable $exception) {
                $log->update([
                    'status' => 'failed',
                    'failure_reason' => $exception::class,
                ]);
                report($exception);

                return false;
            }
        });
    }
}
