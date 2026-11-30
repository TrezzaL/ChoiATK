<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $table = 'categories';

    protected $fillable = ['nama', 'divisi', 'deskripsi'];

    public const DIVISI_OPTIONS = [
        'atk'     => 'ATK',
        'kerupuk' => 'Kerupuk',
        'konter'  => 'Konter & Pulsa',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function divisiLabel(): string
    {
        return self::DIVISI_OPTIONS[$this->divisi ?? 'atk'] ?? 'ATK';
    }

    public function divisiBadgeClass(): string
    {
        return match ($this->divisi ?? 'atk') {
            'kerupuk' => 'bg-amber-50 text-amber-700 border-amber-200',
            'konter'  => 'bg-purple-50 text-purple-700 border-purple-200',
            default   => 'bg-blue-50 text-blue-700 border-blue-200',
        };
    }
}
