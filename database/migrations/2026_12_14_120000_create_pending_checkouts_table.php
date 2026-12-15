<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pending_checkouts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger('amount_in_cents');
            $table->string('currency', 3);
            $table->boolean('create_account')->default(false);
            $table->text('snapshot');
            $table->string('stripe_checkout_session_id')->nullable()->unique();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['completed_at', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pending_checkouts');
    }
};
