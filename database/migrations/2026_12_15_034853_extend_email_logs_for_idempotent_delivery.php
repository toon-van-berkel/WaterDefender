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
        if (! Schema::hasTable('email_logs')) {
            Schema::create('email_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('donation_id')->nullable()->constrained()->nullOnDelete();
                $table->string('recipient');
                $table->string('subject');
                $table->string('type');
                $table->string('status')->default('pending');
                $table->text('failure_reason')->nullable();
                $table->timestamp('sent_at')->nullable();
                $table->timestamps();
                $table->index(['status', 'created_at']);
                $table->index(['type', 'created_at']);
                $table->index(['user_id', 'created_at']);
            });
        }

        Schema::table('email_logs', function (Blueprint $table) {
            if (! Schema::hasColumn('email_logs', 'recurring_donation_id')) {
                $table->foreignId('recurring_donation_id')->nullable()->constrained()->nullOnDelete();
            }
            if (! Schema::hasColumn('email_logs', 'idempotency_key')) {
                $table->string('idempotency_key')->nullable()->unique();
            }
            if (! Schema::hasColumn('email_logs', 'attempts')) {
                $table->unsignedSmallInteger('attempts')->default(0);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('email_logs', function (Blueprint $table) {
            if (Schema::hasColumn('email_logs', 'recurring_donation_id')) {
                $table->dropConstrainedForeignId('recurring_donation_id');
            }
            if (Schema::hasColumn('email_logs', 'idempotency_key')) {
                $table->dropUnique(['idempotency_key']);
                $table->dropColumn('idempotency_key');
            }
            if (Schema::hasColumn('email_logs', 'attempts')) {
                $table->dropColumn('attempts');
            }
        });
    }
};
