<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekapKonter extends Model
{
    protected $table = 'rekap_konters';

    protected $fillable = [
        'tanggal',
        'sumber',
        'jumlah_transaksi',
        'total_laba_admin',
        'metode_terima',
        'saldo_akhir',
        'catatan',
    ];

    protected $casts = [
        'tanggal'          => 'date',
        'jumlah_transaksi' => 'integer',
        'total_laba_admin' => 'integer',
        'saldo_akhir'      => 'integer',
    ];

    public const SUMBER_OPTIONS = [
        'sagara_mobile' => 'Sagara Mobile',
        'edc'           => 'Mesin EDC',
        'lainnya'       => 'Lainnya',
    ];

    public function sumberLabel(): string
    {
        return self::SUMBER_OPTIONS[$this->sumber] ?? ucfirst($this->sumber);
    }

    public function sumberBadgeClass(): string
    {
        return match ($this->sumber) {
            'edc'     => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'lainnya' => 'bg-slate-100 text-slate-700 border-slate-200',
            default   => 'bg-purple-50 text-purple-700 border-purple-200',
        };
    }
}
