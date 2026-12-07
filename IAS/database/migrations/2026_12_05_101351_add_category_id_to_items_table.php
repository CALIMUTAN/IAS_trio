
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->foreignId('category_id')
                ->nullable()
                ->constrained('categories')
                ->restrictOnDelete();
        });

        // Find or create the default category
        $other = DB::table('categories')
            ->where('name', 'Other')
            ->first();

        if (!$other) {
            $otherId = DB::table('categories')->insertGetId([
                'name' => 'Other',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $otherId = $other->id;
        }

        // Assign existing items to the default category
        DB::table('items')
            ->whereNull('category_id')
            ->update(['category_id' => $otherId]);

        // Remove the old category column
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
            $table->string('category')->default('Other');
        });
    }
};
