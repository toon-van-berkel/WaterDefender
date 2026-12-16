<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Services\DonationReceiptService;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class DonationReceiptController extends Controller
{
    public function __invoke(
        Donation $donation,
        DonationReceiptService $receipts,
    ): Response {
        abort_unless(Gate::allows('view', $donation), 404);

        abort_unless(
            $receipts->canGenerate($donation),
            404
        );

        return $receipts
            ->generate($donation)
            ->download($receipts->filename($donation))
            ->header('Cache-Control', 'private, no-store');
    }
}
