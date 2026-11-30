<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class StoreSetting extends Model
{
    public const CACHE_KEY = 'rizal_cell_store_setting_v1';

    protected static function booted(): void
    {
        static::saved(function () {
            Cache::forget(self::CACHE_KEY);
        });
    }
    protected $table = 'store_settings';

    protected $fillable = [
        'nama_toko',
        'whatsapp_toko',
        'is_toko_buka',
        'pesan_tutup',
        'is_antar_aktif',
        'pesan_antar_nonaktif',
        'min_belanja_antar',
        'area_antar',
        'jam_antar_weekday_mulai',
        'jam_antar_weekday_selesai',
        'jam_antar_weekend_mulai',
        'jam_antar_weekend_selesai',
    ];

    protected $casts = [
        'is_toko_buka'      => 'boolean',
        'is_antar_aktif'    => 'boolean',
        'min_belanja_antar' => 'integer',
        'area_antar'        => 'array',
    ];

    public const DEFAULT_AREAS = [
        'Pangauban Silih Asih',
        'Griya Asih Pangauban',
    ];

    /**
     * Ambil pengaturan toko aktif (di-cache 5 menit agar hemat roundtrip ke TiDB Cloud).
     */
    public static function current(): self
    {
        return Cache::remember(self::CACHE_KEY, 300, function () {
            $setting = static::first();

            if (!$setting) {
                $setting = static::create([
                    'nama_toko'                 => 'Rizal Cell',
                    'whatsapp_toko'             => '0812-1319-2110',
                    'is_toko_buka'              => true,
                    'pesan_tutup'               => 'Mohon maaf, toko sedang tutup sementara karena ada keperluan keluarga. Silakan kembali lagi nanti.',
                    'is_antar_aktif'            => true,
                    'pesan_antar_nonaktif'      => 'Layanan antar sedang tidak tersedia sementara. Silakan pilih Ambil di Toko.',
                    'min_belanja_antar'         => 10000,
                    'area_antar'                => self::DEFAULT_AREAS,
                    'jam_antar_weekday_mulai'   => '16:00',
                    'jam_antar_weekday_selesai' => '20:00',
                    'jam_antar_weekend_mulai'   => '19:00',
                    'jam_antar_weekend_selesai' => '20:00',
                ]);
            }

            return $setting;
        });
    }

    public function areaAntarList(): array
    {
        $areas = $this->area_antar;

        if (!is_array($areas) || empty($areas)) {
            return self::DEFAULT_AREAS;
        }

        return array_values(array_filter(array_map('trim', $areas)));
    }

    public function whatsappClean(): ?string
    {
        if (!$this->whatsapp_toko) {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', $this->whatsapp_toko);
        if (!$digits) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return $digits;
    }

    public function minBelanjaFormatted(): string
    {
        return 'Rp ' . number_format($this->min_belanja_antar, 0, ',', '.');
    }

    public function jadwalAntarHariIni(?Carbon $now = null): array
    {
        $now = ($now ?? Carbon::now('Asia/Jakarta'))->copy()->setTimezone('Asia/Jakarta');
        $isWeekend = $now->isWeekend();

        $mulai   = $isWeekend ? $this->jam_antar_weekend_mulai : $this->jam_antar_weekday_mulai;
        $selesai = $isWeekend ? $this->jam_antar_weekend_selesai : $this->jam_antar_weekday_selesai;

        return [
            'is_weekend' => $isWeekend,
            'hari_label' => $isWeekend ? 'Sabtu–Minggu' : 'Senin–Jumat',
            'mulai'      => $mulai,
            'selesai'    => $selesai,
            'label'      => str_replace(':', '.', $mulai) . ' – ' . str_replace(':', '.', $selesai) . ' WIB',
        ];
    }

    /**
     * Status layanan antar saat ini (tetap mendukung antrian/pre-order di luar jam antar).
     */
    public function statusAntarSaatIni(?Carbon $now = null): array
    {
        $now = ($now ?? Carbon::now('Asia/Jakarta'))->copy()->setTimezone('Asia/Jakarta');
        $jadwal = $this->jadwalAntarHariIni($now);

        if (!$this->is_toko_buka) {
            return [
                'bisa_antar' => false,
                'dalam_jam'  => false,
                'tipe'       => 'tutup',
                'badge'      => 'Toko Tutup',
                'pesan'      => $this->pesan_tutup ?: 'Toko sedang tutup sementara.',
            ];
        }

        if (!$this->is_antar_aktif) {
            return [
                'bisa_antar' => false,
                'dalam_jam'  => false,
                'tipe'       => 'antar_nonaktif',
                'badge'      => 'Antar Nonaktif',
                'pesan'      => $this->pesan_antar_nonaktif ?: 'Layanan antar sedang dinonaktifkan sementara.',
            ];
        }

        $jamSekarang = $now->format('H:i');

        if ($jamSekarang < $jadwal['mulai']) {
            return [
                'bisa_antar' => true,
                'dalam_jam'  => false,
                'tipe'       => 'antrian_hari_ini',
                'badge'      => 'Antrian Antar ' . str_replace(':', '.', $jadwal['mulai']),
                'pesan'      => 'Jadwal antar hari ini ' . $jadwal['label'] . '. Pesanan yang masuk sekarang akan masuk antrian pengantaran mulai pukul ' . str_replace(':', '.', $jadwal['mulai']) . ' WIB.',
            ];
        }

        if ($jamSekarang <= $jadwal['selesai']) {
            return [
                'bisa_antar' => true,
                'dalam_jam'  => true,
                'tipe'       => 'tersedia',
                'badge'      => 'Antar Aktif (' . $jadwal['label'] . ')',
                'pesan'      => 'Pengantaran tersedia sekarang (' . $jadwal['label'] . ') khusus area ' . implode(' & ', $this->areaAntarList()) . '.',
            ];
        }

        $besok = $now->copy()->addDay();
        $jadwalBesok = $this->jadwalAntarHariIni($besok);

        return [
            'bisa_antar' => true,
            'dalam_jam'  => false,
            'tipe'       => 'antrian_besok',
            'badge'      => 'Antrian Antar Besok',
            'pesan'      => 'Jadwal antar hari ini sudah selesai (maks. ' . str_replace(':', '.', $jadwal['selesai']) . ' WIB). Pesanan antar akan dikirim pada jadwal besok (' . $jadwalBesok['label'] . '), atau pilih Ambil di Toko.',
        ];
    }
}
