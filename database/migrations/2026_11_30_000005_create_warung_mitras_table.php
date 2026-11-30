<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warung_mitras', function (Blueprint $table) {
            $table->id();
            $table->string('nama_warung', 120);
            $table->string('nama_pemilik', 100)->nullable();
            $table->string('area', 60)->default('Batujajar');
            $table->text('alamat')->nullable();
            $table->string('no_wa', 30)->nullable();
            $table->integer('jatah_default')->default(20);
            $table->integer('harga_titip')->default(0);
            $table->text('catatan')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warung_mitras');
    }
};
