<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'backup';

    public function up(): void
    {
        Schema::connection('backup')->create('backup_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('enabled')->default(false);
            $table->string('frequency')->default('daily');
            $table->time('backup_time')->default('22:00:00');
            $table->unsignedTinyInteger('day_of_week')->nullable();
            $table->unsignedTinyInteger('day_of_month')->nullable();
            $table->unsignedInteger('retention_days')->nullable()->default(30);
            $table->string('timezone')->default('Asia/Manila');
            $table->timestamp('last_backup_at')->nullable();
            $table->timestamp('next_backup_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('backup')->dropIfExists('backup_settings');
    }
};
