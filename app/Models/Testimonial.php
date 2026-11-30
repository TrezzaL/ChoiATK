<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $table = 'testimonials';

    protected $fillable = [
        'nama',
        'keterangan',
        'rating',
        'pesan',
        'is_tampil',
    ];

    protected $casts = [
        'rating'    => 'integer',
        'is_tampil' => 'boolean',
    ];
}
