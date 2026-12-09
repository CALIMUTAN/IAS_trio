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
            $table->string('file_name')->unique();
            $table->string('type')->default('manual');
            $table->unsignedBigInteger('size')->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->string('created_by_name')->nullable();
            $table->string('created_by_role')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('backup')->dropIfExists('backup_histories');
    }
};