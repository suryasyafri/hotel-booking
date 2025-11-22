<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('gallery_category_id');
            $table->unsignedBigInteger('room_type_id')->nullable();

            // type: image / video
            $table->string('type', 20); // 'image' atau 'video'

            $table->string('title', 150)->nullable();
            $table->text('caption')->nullable();

            // untuk image
            $table->string('image_path', 255)->nullable();

            // untuk video (YouTube embed/link)
            $table->string('video_url', 255)->nullable();

            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('display_order')->default(0);

            $table->timestamps();

            $table->foreign('gallery_category_id')
                ->references('id')
                ->on('gallery_categories')
                ->onDelete('cascade');

            $table->foreign('room_type_id')
                ->references('id')
                ->on('room_types')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_items');
    }
};
