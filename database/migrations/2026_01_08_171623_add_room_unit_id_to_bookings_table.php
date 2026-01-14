<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
    Schema::table('bookings', function (Blueprint $table) {
        if (!Schema::hasColumn('bookings', 'room_unit_id')) {
            $table->unsignedBigInteger('room_unit_id')->nullable()->after('room_id');
        }
    });

    // tambah foreign key hanya kalau belum ada
    Schema::table('bookings', function (Blueprint $table) {
        // nama constraint default: bookings_room_unit_id_foreign
        // kalau sudah ada, ini akan error, jadi kita cek manual via try/catch
        try {
            $table->foreign('room_unit_id')
                ->references('id')
                ->on('room_units')
                ->nullOnDelete();
        } catch (\Throwable $e) {
            // ignore kalau FK sudah ada
        }
    });
}


    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['room_unit_id']);
            $table->dropColumn('room_unit_id');
        });
    }
};
