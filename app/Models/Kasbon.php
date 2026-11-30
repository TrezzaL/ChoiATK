<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kasbon extends Model
{
    protected $table = 'kasbons';

    protected $fillable = [
        'nama_orang',
        'no_wa',
        'divisi',
        'keterangan',
        'nominal',
        'status',
        'metode_pelunasan',
        'tanggal_lunas',
    ];

    protected $casts = [
        'nominal'       => 'integer',
        'tanggal_lunas' => 'datetime',
    ];

    public const DIVISI_OPTIONS = [
        'konter'  => 'Konter (Pulsa/Token/EDC)',
        'atk'     => 'ATK',
        'kerupuk' => 'Kerupuk',
        'lainnya' => 'Lainnya',
    ];

    public function divisiLabel(): string
    {
        return self::DIVISI_OPTIONS[$this->divisi] ?? 'Konter';
    }

    public function divisiBadgeClass(): string
    {
        return match ($this->divisi) {
            'atk'     => 'bg-blue-50 text-blue-700 border-blue-200',
            'kerupuk' => 'bg-amber-50 text-amber-700 border-amber-200',
            'lainnya' => 'bg-slate-100 text-slate-700 border-slate-200',
            default   => 'bg-purple-50 text-purple-700 border-purple-200',
        };
    }

    public function whatsappTagihLink(): ?string
    {
        if (!$this->no_wa) {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', $this->no_wa);
        if (!$digits) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        $namaToko = StoreSetting::current()->nama_toko ?? 'Rizal Cell';
        $nominalFmt = number_format($this->nominal, 0, ',', '.');
        $tgl = $this->created_at ? $this->created_at->format('d/m/Y') : now()->format('d/m/Y');

        $pesan = "Halo {$this->nama_orang}, salam dari *{$namaToko}*. "
            . "Sekadar mengingatkan catatan kasbon tanggal {$tgl} ({$this->keterangan}) sebesar *Rp {$nominalFmt}*. "
            . "Pembayaran bisa Cash di toko atau Transfer ya. Terima kasih banyak!";

        return 'https://wa.me/' . $digits . '?text=' . urlencode($pesan);
    }
}
