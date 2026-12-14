<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('recurring_donation', 'recurring_donations');
    }

    public function down(): void
    {
        Schema::rename('recurring_donations', 'recurring_donation');
    }
};
