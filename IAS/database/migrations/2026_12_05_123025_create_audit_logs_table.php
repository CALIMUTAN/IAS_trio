<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            // 'auth' = login / logout / failed login, 'activity' = everything else (items, categories...)
            if (! Schema::hasColumn('activity_logs', 'category')) {
                $table->string('category', 20)->default('activity')->index();
            }
            if (! Schema::hasColumn('activity_logs', 'description')) {
                $table->text('description')->nullable();
            }
            if (! Schema::hasColumn('activity_logs', 'ip_address')) {
                $table->string('ip_address', 45)->nullable();
            }
            if (! Schema::hasColumn('activity_logs', 'user_agent')) {
                $table->string('user_agent', 255)->nullable();
            }
        });

        // Failed logins with an unknown email have no user, so user_id must allow null
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropColumn(['category', 'description', 'ip_address', 'user_agent']);
        });
    }
};