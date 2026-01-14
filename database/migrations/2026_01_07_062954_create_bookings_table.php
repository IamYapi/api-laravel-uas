<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
       Schema::create('bookings', function (Blueprint $table) {
        $table->id();

        $table->string('booking_code')->unique();
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('room_id')->constrained()->cascadeOnDelete();

        $table->date('checkin');
        $table->date('checkout');
        $table->integer('total_price');
        $table->string('status')->default('pending'); // pending | paid | cancel

        $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
