<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = [
        'user_id',
        'recurring_donations_id',
        'amount',
        'type',
        'payment_method',
    ];
}