<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('country', 2)->nullable();
            $table->string('residential_address', 255)->nullable();
            $table->string('residential_postal_code', 20)->nullable();
            $table->string('billing_address', 255)->nullable();
            $table->string('billing_postal_code', 20)->nullable();
            $table->string('billing_city', 150)->nullable();
        });

        Schema::table('donations', function (Blueprint $table) {
            $table->string('donor_address', 255)->nullable();
            $table->string('donor_postal_code', 20)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn(['donor_address', 'donor_postal_code']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['country', 'residential_address', 'residential_postal_code', 'billing_address', 'billing_postal_code', 'billing_city']);
        });
    }
};
