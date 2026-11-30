<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('titip_kerupuks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warung_mitra_id')->constrained('warung_mitras')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->date('tanggal_kunjungan');
            $table->integer('titip_sebelumnya')->default(0);
            $table->integer('sisa_stok')->default(0);
            $table->integer('rusak_retur')->default(0);
            $table->integer('jumlah_laku')->default(0);
            $table->integer('harga_satuan')->default(0);
            $table->integer('harga_modal_satuan')->default(0);
            $table->integer('total_tagihan')->default(0);
            $table->enum('metode_bayar', ['cash', 'transfer', 'hutang'])->default('cash');
            $table->enum('status_bayar', ['lunas', 'belum_lunas'])->default('lunas');
            $table->integer('titip_baru')->default(20);
            $table->boolean('stok_dipotong')->default(false);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('titip_kerupuks');
    }
};
