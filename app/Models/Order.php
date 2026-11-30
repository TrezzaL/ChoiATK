<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $table = 'orders';

    protected $fillable = [
        'kode_transaksi',
        'sumber_order',
        'user_id',
        'nama_pembeli',
        'no_hp_pembeli',
        'product_id',
        'jumlah',
        'total_harga',
        'harga_modal_satuan',
        'catatan',
        'status',
        'alasan_tolak',
        'metode_bayar',
        'tipe_penyerahan',
        'area_perumahan',
        'alamat_antar',
    ];

    public static function generateKodeTransaksi(): string
    {
        return 'RC-' . now()->format('ymdHis') . '-' . strtoupper(Str::random(4));
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function namaPembeli(): string
    {
        return $this->nama_pembeli ?: ($this->user?->name ?? 'Pelanggan');
    }

    public function noHpPembeli(): ?string
    {
        return $this->no_hp_pembeli ?: $this->user?->phone;
    }

    public function alamatLengkapAntar(): ?string
    {
        $parts = array_filter([
            $this->area_perumahan,
            $this->alamat_antar,
        ]);

        if (!empty($parts)) {
            return implode(' — ', $parts);
        }

        return $this->catatan;
    }

    public function whatsappPembeliLink(?string $pesan = null): ?string
    {
        $raw = $this->noHpPembeli();
        if (!$raw) {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', $raw);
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

    /**
     * Kunci pengelompokan 1 transaksi checkout (mendukung kode_transaksi baru maupun format lama).
     */
    public function groupKey(): string
    {
        if ($this->kode_transaksi) {
            return $this->kode_transaksi;
        }

        return ($this->user_id ?? 'guest') . '_' . $this->created_at->format('Y-m-d H:i');
    }

    /**
     * Ambil seluruh item dalam 1 transaksi yang sama.
     */
    public function groupedItems(): Collection
    {
        if ($this->kode_transaksi) {
            return static::where('kode_transaksi', $this->kode_transaksi)
                ->with('product.category')
                ->get();
        }

        return static::where('user_id', $this->user_id)
            ->where('created_at', 'LIKE', $this->created_at->format('Y-m-d H:i') . '%')
            ->with('product.category')
            ->get();
    }

    public function totalhargaFormatted(): string
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    public function metodeBayarLabel(): string
    {
        return match ($this->metode_bayar) {
            'transfer' => 'Transfer',
            'hutang'   => 'Hutang / Bon',
            default    => 'Cash',
        };
    }

    public function metodeBayarBadgeClass(): string
    {
        return match ($this->metode_bayar) {
            'transfer' => 'bg-sky-50 text-sky-700 border-sky-200',
            'hutang'   => 'bg-amber-50 text-amber-700 border-amber-200',
            default    => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        };
    }

    public function sumberOrderLabel(): string
    {
        return match ($this->sumber_order ?? 'web_pelanggan') {
            'wa_publik'     => 'Order WA',
            'kasir_offline' => 'Kasir Toko',
            default         => 'Web Akun',
        };
    }

    public function sumberOrderBadgeClass(): string
    {
        return match ($this->sumber_order ?? 'web_pelanggan') {
            'wa_publik'     => 'bg-emerald-50 text-emerald-700 border-emerald-200',
            'kasir_offline' => 'bg-slate-100 text-slate-700 border-slate-200',
            default         => 'bg-blue-50 text-blue-700 border-blue-200',
        };
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'menunggu konfirmasi' => 'bg-yellow-100 text-yellow-800',
            'diproses'            => 'bg-blue-100 text-blue-800',
            'selesai'             => 'bg-green-100 text-green-800',
            'ditolak'             => 'bg-red-100 text-red-800',
            default               => 'bg-slate-100 text-slate-700',
        };
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'menunggu konfirmasi' => 'Menunggu Konfirmasi',
            'diproses'            => 'Sedang Diproses',
            'selesai'             => 'Selesai',
            'ditolak'             => 'Ditolak',
            default               => ucfirst((string) $this->status),
        };
    }
}
