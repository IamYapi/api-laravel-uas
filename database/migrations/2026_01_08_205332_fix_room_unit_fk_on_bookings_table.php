<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // 1) pastikan kolom ada
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'room_unit_id')) {
                $table->unsignedBigInteger('room_unit_id')->nullable()->after('room_id');
            }
        });

        // 2) drop FK jika sudah ada (pakai nama default laravel)
        // kalau FK kamu terlanjur namanya default: bookings_room_unit_id_foreign
        try {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropForeign(['room_unit_id']);
            });
        } catch (\Throwable $e) {
            // ignore jika belum ada
        }

        // 3) tambahkan FK yang benar
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreign('room_unit_id')
                ->references('id')
                ->on('room_units')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        try {
            Schema::table('bookings', function (Blueprint $table) {
                $table->dropForeign(['room_unit_id']);
            });
        } catch (\Throwable $e) {}

        // kolom jangan di-drop kalau sudah dipakai data production
        // tapi kalau kamu mau strict:
        // Schema::table('bookings', function (Blueprint $table) {
        //     $table->dropColumn('room_unit_id');
        // });
    }
};
