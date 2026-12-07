<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class recurring_donations extends Model
{
    protected $fillable = [
        'user_id',
        'amount',
        'status',
    ];
}