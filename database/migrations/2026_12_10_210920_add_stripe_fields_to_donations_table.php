<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('stripe_checkout_session_id')
                ->nullable()
                ->unique();

            $table->string('stripe_payment_intent_id')
                ->nullable()
                ->unique();

            $table->timestamp('confirmation_sent_at')
                ->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropUnique(['stripe_checkout_session_id']);

            $table->dropUnique(['stripe_payment_intent_id']);

            $table->dropColumn([
                'stripe_checkout_session_id',
                'stripe_payment_intent_id',
                'confirmation_sent_at',
            ]);
        });
    }
};
