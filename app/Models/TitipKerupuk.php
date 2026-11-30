<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TitipKerupuk extends Model
{
    protected $table = 'titip_kerupuks';

    protected $fillable = [
        'warung_mitra_id',
        'product_id',
        'tanggal_kunjungan',
        'titip_sebelumnya',
        'sisa_stok',
        'rusak_retur',
        'jumlah_laku',
        'harga_satuan',
        'harga_modal_satuan',
        'total_tagihan',
        'metode_bayar',
        'status_bayar',
        'titip_baru',
        'stok_dipotong',
        'catatan',
    ];

    protected $casts = [
        'tanggal_kunjungan'  => 'date',
        'titip_sebelumnya'   => 'integer',
        'sisa_stok'          => 'integer',
        'rusak_retur'        => 'integer',
        'jumlah_laku'        => 'integer',
        'harga_satuan'       => 'integer',
        'harga_modal_satuan' => 'integer',
        'total_tagihan'      => 'integer',
        'titip_baru'         => 'integer',
        'stok_dipotong'      => 'boolean',
    ];

    public function warungMitra()
    {
        return $this->belongsTo(WarungMitra::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function totalModal(): int
    {
        return $this->jumlah_laku * (int) ($this->harga_modal_satuan ?? 0);
    }

    public function labaBersih(): int
    {
        return $this->total_tagihan - $this->totalModal();
    }

    public function metodeBayarLabel(): string
    {
        return match ($this->metode_bayar) {
            'transfer' => 'Transfer',
            'hutang'   => 'Belum Bayar (Hutang)',
            default    => 'Cash',
        };
    }

    public function statusBayarBadgeClass(): string
    {
        if ($this->status_bayar === 'belum_lunas') {
            return 'bg-amber-50 text-amber-700 border-amber-200';
        }

        return $this->metode_bayar === 'transfer'
            ? 'bg-sky-50 text-sky-700 border-sky-200'
            : 'bg-emerald-50 text-emerald-700 border-emerald-200';
    }

    public function notaWhatsappLink(): ?string
    {
        $warung = $this->warungMitra;
        if (!$warung || !$warung->no_wa) {
            return null;
        }

        $namaToko = StoreSetting::current()->nama_toko ?? 'Rizal Cell';
        $tgl = $this->tanggal_kunjungan ? $this->tanggal_kunjungan->format('d/m/Y') : now()->format('d/m/Y');
        $statusText = $this->status_bayar === 'lunas'
            ? 'LUNAS (' . strtoupper($this->metode_bayar) . ')'
            : 'BELUM BAYAR (HUTANG)';

        $lines = [
            "*Nota Titip Kerupuk — {$namaToko}*",
            "Warung: *{$warung->nama_warung}* ({$warung->area})",
            "Tanggal: {$tgl}",
            '',
            "• Titipan lalu: {$this->titip_sebelumnya} pcs",
            "• Sisa hari ini: {$this->sisa_stok} pcs",
            "• Rusak/Retur: {$this->rusak_retur} pcs",
            "• Terjual: *{$this->jumlah_laku} pcs* × Rp " . number_format($this->harga_satuan, 0, ',', '.'),
            '• Total Tagihan: *Rp ' . number_format($this->total_tagihan, 0, ',', '.') . '*',
            "• Pembayaran: *{$statusText}*",
            "• Titip baru hari ini: *{$this->titip_baru} pcs*",
        ];

        if ($this->catatan) {
            $lines[] = "Catatan: {$this->catatan}";
        }

        $lines[] = '';
        $lines[] = 'Terima kasih banyak atas kerja samanya!';

        return $warung->whatsappLink(implode("\n", $lines));
    }
}
