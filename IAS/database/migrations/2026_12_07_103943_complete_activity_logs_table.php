
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $existingColumns = Schema::getColumnListing('activity_logs');

        Schema::table('activity_logs', function (Blueprint $table) use ($existingColumns) {

            if (!in_array('category', $existingColumns)) {
                $table->string('category')->default('activity');
            }

            if (!in_array('description', $existingColumns)) {
                $table->text('description')->nullable();
            }

            if (!in_array('ip_address', $existingColumns)) {
                $table->string('ip_address', 45)->nullable();
            }

            if (!in_array('user_agent', $existingColumns)) {
                $table->string('user_agent', 255)->nullable();
            }

        });
    }

    public function down(): void
    {
        // Intentionally preserve activity log columns and existing records.
    }
};
