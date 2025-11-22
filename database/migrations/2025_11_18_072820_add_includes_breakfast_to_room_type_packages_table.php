<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('room_type_packages', function (Blueprint $table) {
            // Sesuaikan posisi "after" dengan kolom yang sudah ada
            $table->boolean('includes_breakfast')
                  ->default(false)
                  ->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('room_type_packages', function (Blueprint $table) {
            $table->dropColumn('includes_breakfast');
        });
    }
};
