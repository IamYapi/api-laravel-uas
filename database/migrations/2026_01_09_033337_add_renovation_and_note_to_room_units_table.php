<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('room_units', function (Blueprint $table) {

            if (!Schema::hasColumn('room_units', 'is_renovation')) {
                $table->boolean('is_renovation')
                    ->default(false)
                    ->after('is_active');
            }

            if (!Schema::hasColumn('room_units', 'note')) {
                $table->string('note')
                    ->nullable()
                    ->after('is_renovation');
            }

        });
    }

    public function down(): void
    {
        Schema::table('room_units', function (Blueprint $table) {

            if (Schema::hasColumn('room_units', 'note')) {
                $table->dropColumn('note');
            }

            if (Schema::hasColumn('room_units', 'is_renovation')) {
                $table->dropColumn('is_renovation');
            }

        });
    }
};
