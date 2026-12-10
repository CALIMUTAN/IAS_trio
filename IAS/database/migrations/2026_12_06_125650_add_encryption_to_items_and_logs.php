<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->string('serial_number_index', 64)->nullable()->index();
        });

        // Encrypt existing plaintext rows
        DB::table('items')->orderBy('id')->each(function ($row) {
            if ($row->serial_number === null || $row->serial_number === '') {
                return;
            }
            DB::table('items')->where('id', $row->id)->update([
                'serial_number'       => Crypt::encryptString($row->serial_number),
                'serial_number_index' => hash_hmac('sha256', mb_strtolower($row->serial_number), config('app.key')),
            ]);
        });

        DB::table('activity_logs')->orderBy('id')->each(function ($row) {
            DB::table('activity_logs')->where('id', $row->id)->update([
                'action' => Crypt::encryptString($row->action),
            ]);
        });
    }

    public function down(): void
    {
        DB::table('items')->orderBy('id')->each(function ($row) {
            if ($row->serial_number) {
                DB::table('items')->where('id', $row->id)->update([
                    'serial_number' => Crypt::decryptString($row->serial_number),
                ]);
            }
        });

        DB::table('activity_logs')->orderBy('id')->each(function ($row) {
            DB::table('activity_logs')->where('id', $row->id)->update([
                'action' => Crypt::decryptString($row->action),
            ]);
        });

        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn('serial_number_index');
        });
    }
};