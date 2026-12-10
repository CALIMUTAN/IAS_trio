<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('activity_logs', 'category')) {
            Schema::table('activity_logs', function (Blueprint $table) {
                $table->string('category')->default('activity');
            });
        }

        if (!Schema::hasColumn('activity_logs', 'description')) {
            Schema::table('activity_logs', function (Blueprint $table) {
                $table->text('description')->nullable();
            });
        }

        if (!Schema::hasColumn('activity_logs', 'ip_address')) {
            Schema::table('activity_logs', function (Blueprint $table) {
                $table->string('ip_address', 45)->nullable();
            });
        }

        if (!Schema::hasColumn('activity_logs', 'user_agent')) {
            Schema::table('activity_logs', function (Blueprint $table) {
                $table->string('user_agent', 255)->nullable();
            });
        }
    }

    public function down(): void
    {
        // Intentionally preserve activity log columns.
    }
};