<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('room_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->string('room_number'); // 101, 201, 251 dst
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['room_id', 'room_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_units');
    }
};
