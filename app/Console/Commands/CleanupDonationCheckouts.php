<?php

namespace App\Console\Commands;

use App\Models\PendingCheckout;
use App\Services\Donations\ExpiredCheckoutCleanup;
use Illuminate\Console\Command;
use Throwable;

class CleanupDonationCheckouts extends Command
{
    protected $signature = 'donations:cleanup-checkouts {--dry-run : Verify eligible checkouts without changing data}';

    protected $description = 'Purge donor snapshots from verified abandoned Stripe checkouts';

    public function handle(ExpiredCheckoutCleanup $cleanup): int
    {
        $purged = 0;
        $failed = 0;
        $dryRun = (bool) $this->option('dry-run');

        PendingCheckout::query()
            ->whereNull('completed_at')
            ->whereNull('snapshot_purged_at')
            ->whereNotNull('stripe_checkout_session_id')
            ->where('status', '!=', 'paid')
            ->where('created_at', '<=', now()->subDays(7))
            ->chunkById(100, function ($checkouts) use ($cleanup, $dryRun, &$purged, &$failed): void {
                foreach ($checkouts as $checkout) {
                    try {
                        if ($cleanup->purge($checkout, $dryRun)) {
                            $purged++;
                        }
                    } catch (Throwable $exception) {
                        report($exception);
                        $failed++;
                    }
                }
            });

        $this->info(($dryRun ? 'Eligible: ' : 'Purged: ').$purged.'; verification errors: '.$failed);

        return $failed === 0 ? self::SUCCESS : self::FAILURE;
    }
}
