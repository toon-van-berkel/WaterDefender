<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pending_checkouts', function (Blueprint $table) {
            // A browser/account may have at most one active checkout.
            $table->string('checkout_scope', 64)->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('pending_checkouts', function (Blueprint $table) {
            $table->dropUnique(['checkout_scope']);
            $table->dropColumn('checkout_scope');
        });
    }
};
