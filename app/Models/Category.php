<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';
    protected $fillable = ['nama', 'deskripsi'];
    public function products()
    {
        return $this->hasMany(Product::class); //relasi antara Category dan Product, menunjukkan bahwa setiap kategori dapat memiliki banyak produk terkait. Dengan menggunakan hasMany, kita dapat mengakses semua produk yang terkait dengan kategori tertentu.
    }
}
