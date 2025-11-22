<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            // Preferensi tempat tidur yang dipilih tamu
            $table->enum('bed_preference', [
                'no_preference',
                'single_or_double',
                'twin',
            ])->default('no_preference')->after('child_count');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn('bed_preference');
        });
    }
};
