<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('room_units', function (Blueprint $table) {
            if (!Schema::hasColumn('room_units', 'status')) {
                $table->enum('status', ['available', 'renovation'])
                      ->default('available')
                      ->after('room_number');
            }

            if (!Schema::hasColumn('room_units', 'note')) {
                $table->string('note')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('room_units', function (Blueprint $table) {
            if (Schema::hasColumn('room_units', 'note')) {
                $table->dropColumn('note');
            }
            if (Schema::hasColumn('room_units', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
