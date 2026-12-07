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
        if (!Schema::hasColumn('items', 'quantity')) {
            Schema::table('items', function (Blueprint $table) {
                $table->unsignedInteger('quantity')->default(0);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('items', 'quantity')) {
            Schema::table('items', function (Blueprint $table) {
                $table->dropColumn('quantity');
            });
        }
    }
};
