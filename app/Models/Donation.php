<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['user_id', 'recurring_donations_id', 'amount', 'type', 'payment_method'])]
class Donation extends Model
{
    use SoftDeletes;
}
