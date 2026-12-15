<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('recurring_donations', function (Blueprint $table) {
            $table->string('stripe_customer_id')->nullable()->index();
            $table->string('stripe_subscription_id')->nullable()->unique();
            $table->string('stripe_checkout_session_id')->nullable()->unique();
            $table->timestamp('paused_at')->nullable();
            $table->timestamp('last_resumed_at')->nullable();
            $table->string('last_failed_invoice_id')->nullable();
            $table->timestamp('canceled_at')->nullable();
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->string('stripe_invoice_payment_id')->nullable()->unique();
            $table->string('stripe_invoice_id')->nullable()->index();
        });

        Schema::table('pending_checkouts', function (Blueprint $table) {
            $table->string('frequency')->default('one_time');
            $table->foreignId('recurring_donation_id')->nullable()->constrained()->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pending_checkouts', function (Blueprint $table) {
            $table->dropConstrainedForeignId('recurring_donation_id');
            $table->dropColumn('frequency');
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->dropIndex(['stripe_invoice_id']);
            $table->dropUnique(['stripe_invoice_payment_id']);
            $table->dropColumn(['stripe_invoice_payment_id', 'stripe_invoice_id']);
        });

        Schema::table('recurring_donations', function (Blueprint $table) {
            $table->dropIndex(['stripe_customer_id']);
            $table->dropUnique(['stripe_subscription_id']);
            $table->dropUnique(['stripe_checkout_session_id']);
            $table->dropColumn([
                'stripe_customer_id', 'stripe_subscription_id', 'stripe_checkout_session_id', 'paused_at', 'last_resumed_at', 'last_failed_invoice_id', 'canceled_at',
            ]);
        });
    }
};
