<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'category_id',
        'nama',
        'deskripsi',
        'harga',
        'harga_modal',
        'stok',
        'stok_minimum',
        'satuan',
        'tipe_produk',
        'foto',
        'is_aktif',
    ];

    protected $appends = ['foto_url'];

    public const SATUAN_OPTIONS = [
        'pcs'       => 'Pcs',
        'bungkus'   => 'Bungkus',
        'sachet'    => 'Sachet',
        'pack'      => 'Pack',
        'kotak'     => 'Kotak',
        'lusin'     => 'Lusin',
        'renteng'   => 'Renteng',
        'rim'       => 'Rim',
        'bal'       => 'Bal',
        'kg'        => 'Kg',
        'kartu'     => 'Kartu / Voucher',
        'transaksi' => 'Transaksi',
    ];

    // Accessor untuk URL foto (support Cloudinary URL & local storage)
    public function getFotoUrlAttribute(): ?string
    {
        if (!$this->foto) {
            return null;
        }

        if (str_starts_with($this->foto, 'http://') || str_starts_with($this->foto, 'https://')) {
            return $this->foto;
        }

        return asset('storage/' . $this->foto);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function isLayananKonter(): bool
    {
        return ($this->tipe_produk ?? 'fisik') === 'layanan_konter';
    }

    // Cek apakah stok menipis atau tidak (khusus barang fisik)
    public function stokMenipis(): bool
    {
        if ($this->isLayananKonter()) {
            return false;
        }

        return $this->stok <= $this->stok_minimum;
    }

    public function hargaFormatted(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    public function hargaModalFormatted(): string
    {
        return 'Rp ' . number_format($this->harga_modal ?? 0, 0, ',', '.');
    }

    public function labaSatuan(): int
    {
        return (int) $this->harga - (int) ($this->harga_modal ?? 0);
    }

    public function labaSatuanFormatted(): string
    {
        return 'Rp ' . number_format($this->labaSatuan(), 0, ',', '.');
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
