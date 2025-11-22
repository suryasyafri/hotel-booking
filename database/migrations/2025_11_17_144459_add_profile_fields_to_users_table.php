<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambahan field untuk user/member

            $table->string('phone', 30)
                  ->nullable()
                  ->after('email');

            $table->boolean('promo_opt_in')
                  ->default(true)
                  ->after('remember_token');

            $table->enum('member_level', ['regular', 'silver', 'gold', 'vip'])
                  ->default('regular')
                  ->after('promo_opt_in');

            $table->timestamp('last_login_at')
                  ->nullable()
                  ->after('updated_at'); // kalau error soal posisi, boleh tanpa ->after()
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'promo_opt_in',
                'member_level',
                'last_login_at',
            ]);
        });
    }
};
