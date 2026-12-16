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
        Schema::table('pending_checkouts', function (Blueprint $table) {
            $table->timestamp('monthly_consented_at')->nullable();
            $table->string('monthly_consent_version')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pending_checkouts', function (Blueprint $table) {
            $table->dropColumn(['monthly_consented_at', 'monthly_consent_version']);
        });
    }
};
