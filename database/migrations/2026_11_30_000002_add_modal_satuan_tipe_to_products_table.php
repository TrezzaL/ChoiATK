<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->integer('harga_modal')->default(0)->after('harga');
            $table->string('satuan', 30)->default('pcs')->after('stok_minimum');
            $table->enum('tipe_produk', ['fisik', 'layanan_konter'])
                ->default('fisik')
                ->after('satuan');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['harga_modal', 'satuan', 'tipe_produk']);
        });
    }
};
