<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('promo_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email')->unique();
            $table->string('phone', 30)->nullable();

            // Channel promo pilihan
            $table->enum('preferred_channel', ['email', 'whatsapp', 'both'])
                  ->default('email');

            // Apakah masih aktif & setuju menerima promo
            $table->boolean('is_active')->default(true);
            $table->boolean('accepts_promo')->default(true);

            // Info sumber (optional, bisa 'website_form', 'frontdesk', dll)
            $table->string('source', 50)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_subscribers');
    }
};
