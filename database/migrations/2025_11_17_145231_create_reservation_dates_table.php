<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservation_dates', function (Blueprint $table) {
            $table->id();

            $table->foreignId('reservation_id')
                  ->constrained('reservations')
                  ->cascadeOnDelete();

            $table->foreignId('room_type_id')
                  ->constrained('room_types')
                  ->cascadeOnDelete();

            $table->date('date'); // tanggal menginap dalam range reservasi

            $table->timestamps();

            $table->index(['room_type_id', 'date']); // untuk query ketersediaan
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservation_dates');
    }
};
