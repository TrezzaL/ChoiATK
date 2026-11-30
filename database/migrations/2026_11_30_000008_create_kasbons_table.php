<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kasbons', function (Blueprint $table) {
            $table->id();
            $table->string('nama_orang', 100);
            $table->string('no_wa', 30)->nullable();
            $table->enum('divisi', ['konter', 'atk', 'kerupuk', 'lainnya'])->default('konter');
            $table->string('keterangan', 255);
            $table->integer('nominal');
            $table->enum('status', ['belum_lunas', 'lunas'])->default('belum_lunas');
            $table->enum('metode_pelunasan', ['cash', 'transfer'])->nullable();
            $table->timestamp('tanggal_lunas')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kasbons');
    }
};
