<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_guest')->default(false);
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Prevent rollback from invalidating existing guest accounts.
        if (DB::table('users')->whereNull('password')->exists()) {
            throw new RuntimeException(
                'Cannot roll back guest support while users without passwords exist.'
            );
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('password')->nullable(false)->change();
            $table->dropColumn('is_guest');
        });
    }
};
