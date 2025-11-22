<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('room_type_packages', function (Blueprint $table) {
            $table->id();

            $table->foreignId('room_type_id')
                  ->constrained('room_types')
                  ->onDelete('cascade');

            $table->string('code', 50);                 // 'SUP_RO', 'SUP_BF', dll
            $table->string('name', 150);                // 'Superior - Include Breakfast'
            $table->text('description')->nullable();

            // Harga per malam
            $table->decimal('publish_price_total', 12, 2)->default(0); // rack rate nett
            $table->decimal('selling_price_total', 12, 2)->default(0); // harga nett input resepsionis
            $table->decimal('base_price_total', 12, 2)->default(0);    // harga sebelum pajak & service

            $table->boolean('include_breakfast')->default(false);
            $table->boolean('include_extra_bed')->default(false);

            $table->boolean('is_promo_package')->default(false);
            $table->string('promo_label', 100)->nullable();
            $table->integer('min_available_allotment')->nullable();

            $table->boolean('is_refundable')->default(true);
            $table->integer('min_nights')->nullable();
            $table->integer('max_nights')->nullable();

            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();

            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);

            $table->timestamps();

            $table->unique(['room_type_id', 'code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('room_type_packages');
    }
};
