<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StoreSetting;
use Illuminate\Http\Request;

class StoreSettingController extends Controller
{
    public function index()
    {
        $setting = StoreSetting::current();
        $statusAntar = $setting->statusAntarSaatIni();

        return view('admin.settings.index', compact('setting', 'statusAntar'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_toko'                 => 'required|string|max:100',
            'whatsapp_toko'             => 'nullable|string|max:30',
            'pesan_tutup'               => 'nullable|string|max:500',
            'pesan_antar_nonaktif'      => 'nullable|string|max:255',
            'min_belanja_antar'         => 'required|integer|min:0',
            'area_antar_text'           => 'required|string|max:500',
            'jam_antar_weekday_mulai'   => 'required|date_format:H:i',
            'jam_antar_weekday_selesai' => 'required|date_format:H:i',
            'jam_antar_weekend_mulai'   => 'required|date_format:H:i',
            'jam_antar_weekend_selesai' => 'required|date_format:H:i',
        ]);

        // Pecah daftar area perumahan (boleh dipisah baris baru atau koma)
        $areas = collect(preg_split('/[\r\n,]+/', $validated['area_antar_text']))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();

        $setting = StoreSetting::current();
        $setting->update([
            'nama_toko'                 => $validated['nama_toko'],
            'whatsapp_toko'             => $validated['whatsapp_toko'],
            'is_toko_buka'              => $request->boolean('is_toko_buka'),
            'pesan_tutup'               => $validated['pesan_tutup'],
            'is_antar_aktif'            => $request->boolean('is_antar_aktif'),
            'pesan_antar_nonaktif'      => $validated['pesan_antar_nonaktif'],
            'min_belanja_antar'         => $validated['min_belanja_antar'],
            'area_antar'                => !empty($areas) ? $areas : StoreSetting::DEFAULT_AREAS,
            'jam_antar_weekday_mulai'   => $validated['jam_antar_weekday_mulai'],
            'jam_antar_weekday_selesai' => $validated['jam_antar_weekday_selesai'],
            'jam_antar_weekend_mulai'   => $validated['jam_antar_weekend_mulai'],
            'jam_antar_weekend_selesai' => $validated['jam_antar_weekend_selesai'],
        ]);

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Pengaturan toko berhasil disimpan!');
    }

    public function toggleToko()
    {
        $setting = StoreSetting::current();
        $setting->update(['is_toko_buka' => !$setting->is_toko_buka]);

        $label = $setting->is_toko_buka ? 'BUKA' : 'TUTUP sementara';

        return back()->with('success', "Status toko berhasil diubah menjadi {$label}.");
    }

    public function toggleAntar()
    {
        $setting = StoreSetting::current();
        $setting->update(['is_antar_aktif' => !$setting->is_antar_aktif]);

        $label = $setting->is_antar_aktif ? 'AKTIF' : 'NONAKTIF sementara';

        return back()->with('success', "Layanan antar barang berhasil diubah menjadi {$label}.");
    }
}
