<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'products';
    protected $fillable = ['category_id', 'nama', 'deskripsi', 'harga', 'stok', 'stok_minimum', 'foto', 'is_aktif'];
    protected $appends = ['foto_url'];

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

    // Relasi dengan Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Cek apakah stok menipis atau tidak
    public function stokMenipis()
    {
        return $this->stok <= $this->stok_minimum;
    }

    // Format harga untuk tampilan
    public function hargaFormatted()
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    // Relasi dengan Order
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
