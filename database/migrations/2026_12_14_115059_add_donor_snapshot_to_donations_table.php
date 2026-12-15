<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('donor_first_name', 100)->nullable();
            $table->string('donor_last_name', 100)->nullable();
            $table->string('donor_email')->nullable();
            $table->string('donor_place_of_residence', 150)->nullable();
            $table->string('donor_country', 2)->nullable();
            $table->string('donor_type', 20)->nullable();
            $table->string('donor_company_name', 150)->nullable();

            $table->string('billing_address')->nullable();
            $table->string('billing_postal_code', 20)->nullable();
            $table->string('billing_city', 150)->nullable();

            $table->text('message')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn([
                'donor_first_name',
                'donor_last_name',
                'donor_email',
                'donor_place_of_residence',
                'donor_country',
                'donor_type',
                'donor_company_name',
                'billing_address',
                'billing_postal_code',
                'billing_city',
                'message',
            ]);
        });
    }
};
