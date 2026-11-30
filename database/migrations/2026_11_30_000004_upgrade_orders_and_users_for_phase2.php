<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('area_perumahan', 100)->nullable()->after('phone');
            $table->string('alamat', 255)->nullable()->after('area_perumahan');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->change();
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();

            $table->string('kode_transaksi', 32)->nullable()->index()->after('id');
            $table->enum('sumber_order', ['web_pelanggan', 'wa_publik', 'kasir_offline'])
                ->default('web_pelanggan')
                ->after('kode_transaksi');
            $table->string('nama_pembeli', 100)->nullable()->after('user_id');
            $table->string('no_hp_pembeli', 30)->nullable()->after('nama_pembeli');
            $table->integer('harga_modal_satuan')->default(0)->after('total_harga');
            $table->string('area_perumahan', 100)->nullable()->after('tipe_penyerahan');
            $table->string('alamat_antar', 255)->nullable()->after('area_perumahan');
        });

        // Tambahkan 'transfer' ke enum metode_bayar
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE orders MODIFY COLUMN metode_bayar ENUM('cash', 'transfer', 'hutang') NOT NULL DEFAULT 'cash'");
        }

        // Isi nomor WA default Rizal Cell jika masih kosong di store_settings
        if (Schema::hasTable('store_settings')) {
            DB::table('store_settings')
                ->whereNull('whatsapp_toko')
                ->update(['whatsapp_toko' => '0812-1319-2110']);
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::table('orders')->where('metode_bayar', 'transfer')->update(['metode_bayar' => 'cash']);
            DB::statement("ALTER TABLE orders MODIFY COLUMN metode_bayar ENUM('cash', 'hutang') NOT NULL DEFAULT 'cash'");
        }

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'kode_transaksi',
                'sumber_order',
                'nama_pembeli',
                'no_hp_pembeli',
                'harga_modal_satuan',
                'area_perumahan',
                'alamat_antar',
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['area_perumahan', 'alamat']);
        });
    }
};
