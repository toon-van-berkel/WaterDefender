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
        Schema::create('donation_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donation_id')->nullable()->constrained()->nullOnDelete();
            $table->string('stripe_object_id')->unique();
            $table->string('type');
            $table->string('status');
            $table->unsignedBigInteger('amount')->default(0);
            $table->string('currency', 3)->default('eur');
            $table->string('reason')->nullable();
            $table->timestamps();
            $table->index(['donation_id', 'type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donation_adjustments');
    }
};
