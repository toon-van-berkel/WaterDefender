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
        if (! Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('event');
                $table->nullableMorphs('subject');
                $table->string('idempotency_key')->nullable()->unique();
                $table->timestamp('created_at')->useCurrent();
            });

            return;
        }

        Schema::table('activity_logs', function (Blueprint $table): void {
            if (! Schema::hasColumn('activity_logs', 'user_id')) {
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('activity_logs', 'event')) {
                $table->string('event')->default('legacy.activity');
            }
            if (! Schema::hasColumn('activity_logs', 'subject_type')) {
                $table->string('subject_type')->nullable();
            }
            if (! Schema::hasColumn('activity_logs', 'subject_id')) {
                $table->unsignedBigInteger('subject_id')->nullable();
            }
            if (! Schema::hasColumn('activity_logs', 'idempotency_key')) {
                $table->string('idempotency_key')->nullable()->unique();
            }
            if (! Schema::hasColumn('activity_logs', 'created_at')) {
                $table->timestamp('created_at')->nullable();
            }
        });

        if (Schema::hasColumn('activity_logs', 'properties')) {
            Schema::table('activity_logs', fn (Blueprint $table) => $table->dropColumn('properties'));
        }

        if (Schema::hasColumn('activity_logs', 'updated_at')) {
            Schema::table('activity_logs', fn (Blueprint $table) => $table->dropColumn('updated_at'));
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Activity history is retained when rolling back feature code.
    }
};
