<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_type_allotments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('room_type_id')
                  ->constrained('room_types')
                  ->cascadeOnDelete();

            $table->date('date');                     // tanggal menginap
            $table->integer('allotment_total')->default(0); // kuota untuk web
            $table->integer('allotment_sold')->default(0);  // berapa yang sudah terpakai

            $table->timestamps();

            $table->unique(['room_type_id', 'date']); // 1 baris per room_type + tanggal
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_type_allotments');
    }
};
