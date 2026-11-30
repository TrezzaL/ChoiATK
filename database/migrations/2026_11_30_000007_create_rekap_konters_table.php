<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekap_konters', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->enum('sumber', ['sagara_mobile', 'edc', 'lainnya'])->default('sagara_mobile');
            $table->integer('jumlah_transaksi')->nullable();
            $table->integer('total_laba_admin');
            $table->enum('metode_terima', ['cash', 'transfer'])->default('cash');
            $table->integer('saldo_akhir')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekap_konters');
    }
};
