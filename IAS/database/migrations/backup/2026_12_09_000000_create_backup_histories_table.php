<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'backup';

    public function up(): void
    {
        Schema::connection('backup')->create('backup_histories', function (Blueprint $table) {
            $table->id();
            $table->string('filename')->unique();
            $table->string('type')->default('manual');
            $table->string('status')->default('pending');
            $table->unsignedBigInteger('file_size')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->string('created_by_name')->nullable();
            $table->string('created_by_role')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamp('scheduled_for')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('deleted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('backup')->dropIfExists('backup_histories');
    }
};