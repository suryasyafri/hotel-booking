<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            // Kode reservasi & bahasa
            $table->string('reservation_code', 50)->unique();
            $table->string('locale', 5)->default('id'); // 'id' atau 'en'

            // Relasi user (member) dan guest
            $table->foreignId('user_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete(); // kalau user dihapus, set null

            $table->foreignId('guest_id')
                  ->constrained('guests');

            $table->foreignId('room_type_id')
                  ->constrained('room_types');

            $table->foreignId('room_type_package_id')
                  ->nullable()
                  ->constrained('room_type_packages')
                  ->nullOnDelete();

            // Snapshot nama paket & harga per malam saat booking
            $table->string('package_name_snapshot', 150)->nullable();

            $table->decimal('publish_price_per_night', 12, 2)->default(0);
            $table->decimal('base_price_per_night',    12, 2)->default(0);
            $table->decimal('final_price_per_night',   12, 2)->default(0);

            // Tanggal menginap & tamu
            $table->date('check_in_date');
            $table->date('check_out_date');
            $table->integer('nights');

            $table->integer('adult_count')->default(1);
            $table->integer('child_count')->default(0);

            // Pricing keseluruhan
            $table->decimal('subtotal',              12, 2)->default(0); // base tanpa pajak & service
            $table->decimal('discount_amount',       12, 2)->default(0);
            $table->decimal('tax_amount',            12, 2)->default(0);
            $table->decimal('service_charge_amount', 12, 2)->default(0);
            $table->decimal('final_price',           12, 2)->default(0); // total nett

            // Status reservasi & sumber
            $table->enum('status_reservation', [
                'pending',
                'confirmed',
                'checked_in',
                'checked_out',
                'canceled',
                'no_show',
            ])->default('confirmed');

            $table->enum('booking_source', [
                'website',
                'phone',
                'walk_in',
                'whatsapp',
                'other',
            ])->default('website');

            // Info kedatangan & catatan
            $table->string('arrival_time', 20)->nullable(); // misal '16:00–18:00'
            $table->text('special_request')->nullable();
            $table->text('internal_note')->nullable();      // untuk catatan FO internal

            // Pembayaran
            $table->enum('payment_method', [
                'pay_at_hotel',
                'payment_gateway',
            ])->default('pay_at_hotel');

            $table->enum('payment_status', [
                'unpaid',
                'pending',
                'paid',
                'failed',
                'refunded',
            ])->default('unpaid');

            // Lain-lain
            $table->dateTime('hold_until')->nullable();    // indikator internal, bukan auto-cancel
            $table->string('proof_file', 255)->nullable(); // path PDF bukti reservasi

            $table->string('client_ip', 45)->nullable();
            $table->string('user_agent', 255)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
