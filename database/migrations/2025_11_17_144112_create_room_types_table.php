<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);         // Superior, Deluxe, dll
            $table->text('description')->nullable();
            $table->decimal('base_price', 12, 2)->default(0); // optional
            $table->integer('max_guest')->default(2);
            $table->string('size', 50)->nullable();           // '24 m²'
            $table->string('bed_type', 50)->nullable();       // 'Queen', 'Twin'
            $table->string('image_url', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps(); // created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_types');
    }
};
