<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'sqlite';

    public function up(): void
    {
        Schema::connection('sqlite')->table('users', function (Blueprint $table) {
            $table->boolean('is_suspended')->default(false);
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::connection('sqlite')->table('users', function (Blueprint $table) {
            $table->dropColumn('is_suspended');
            $table->dropSoftDeletes();
        });
    }
};