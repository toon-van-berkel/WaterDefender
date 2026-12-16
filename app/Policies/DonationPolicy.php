<?php

namespace App\Policies;

use App\Models\Donation;
use App\Models\User;

class DonationPolicy
{
    public function view(User $user, Donation $donation): bool
    {
        return $donation->user_id !== null && (int) $donation->user_id === (int) $user->id;
    }
}
