<?php

namespace App\Exceptions;

use RuntimeException;

class DonationCheckoutBlocked extends RuntimeException
{
    public function __construct(string $message, public readonly ?string $sessionId = null)
    {
        parent::__construct($message);
    }
}
