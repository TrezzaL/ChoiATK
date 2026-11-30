<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class WarungMitra extends Model
{
    protected $table = 'warung_mitras';

    protected $fillable = [
        'nama_warung',
        'nama_pemilik',
        'area',
        'alamat',
        'no_wa',
        'jatah_default',
        'harga_titip',
        'catatan',
        'is_aktif',
    ];

    protected $casts = [
        'jatah_default' => 'integer',
        'harga_titip'   => 'integer',
        'is_aktif'      => 'boolean',
    ];

    public const AREA_OPTIONS = [
        'Batujajar',
        'Cimahi',
        'Pangauban',
        'Lainnya',
    ];

    public function kunjungans()
    {
        return $this->hasMany(TitipKerupuk::class)->orderByDesc('tanggal_kunjungan')->orderByDesc('id');
    }

    public function kunjunganTerakhir(): ?TitipKerupuk
    {
        if ($this->relationLoaded('kunjungans')) {
            return $this->kunjungans->first();
        }

        return $this->kunjungans()->first();
    }

    /**
     * Jumlah kerupuk yang saat ini sedang dititipkan di warung (berdasarkan titip_baru kunjungan terakhir).
     */
    public function stokSedangDititip(): int
    {
        return (int) ($this->kunjunganTerakhir()?->titip_baru ?? 0);
    }

    /**
     * Berapa hari sejak kunjungan terakhir. Null jika belum pernah dikunjungi.
     */
    public function hariSejakKunjungan(): ?int
    {
        $terakhir = $this->kunjunganTerakhir();
        if (!$terakhir || !$terakhir->tanggal_kunjungan) {
            return null;
        }

        $tgl = Carbon::parse($terakhir->tanggal_kunjungan)->startOfDay();
        $today = Carbon::now('Asia/Jakarta')->startOfDay();

        return (int) $tgl->diffInDays($today, false);
    }

    public function perluDikunjungi(): bool
    {
        if (!$this->is_aktif) {
            return false;
        }

        $hari = $this->hariSejakKunjungan();

        return $hari === null || $hari >= 7;
    }

    public function totalPiutang(): int
    {
        if ($this->relationLoaded('kunjungans')) {
            return (int) $this->kunjungans
                ->where('status_bayar', 'belum_lunas')
                ->sum('total_tagihan');
        }

        return (int) $this->kunjungans()
            ->where('status_bayar', 'belum_lunas')
            ->sum('total_tagihan');
    }

    public function whatsappLink(?string $pesan = null): ?string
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

        $url = 'https://wa.me/' . $digits;
        if ($pesan) {
            $url .= '?text=' . urlencode($pesan);
        }

        return $url;
    }
}
