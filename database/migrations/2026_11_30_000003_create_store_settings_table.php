<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_toko')->default('Rizal Cell');
            $table->string('whatsapp_toko', 30)->nullable();
            $table->boolean('is_toko_buka')->default(true);
            $table->text('pesan_tutup')->nullable();
            $table->boolean('is_antar_aktif')->default(true);
            $table->string('pesan_antar_nonaktif')->nullable();
            $table->integer('min_belanja_antar')->default(10000);
            $table->json('area_antar')->nullable();
            $table->string('jam_antar_weekday_mulai', 5)->default('16:00');
            $table->string('jam_antar_weekday_selesai', 5)->default('20:00');
            $table->string('jam_antar_weekend_mulai', 5)->default('19:00');
            $table->string('jam_antar_weekend_selesai', 5)->default('20:00');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_settings');
    }
};
