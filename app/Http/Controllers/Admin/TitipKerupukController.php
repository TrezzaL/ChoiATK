<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\TitipKerupuk;
use App\Models\WarungMitra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TitipKerupukController extends Controller
{
    public function index(Request $request)
    {
        $query = WarungMitra::with('kunjungans');

        if ($request->filled('area')) {
            $query->where('area', $request->area);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_warung', 'like', "%{$search}%")
                    ->orWhere('nama_pemilik', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        // Urutkan warung aktif yang perlu dikunjungi (>= 7 hari) di paling atas
        $warungs = $query->get()->sortByDesc(function (WarungMitra $w) {
            if (!$w->is_aktif) {
                return -1000;
            }
            $hari = $w->hariSejakKunjungan();
            return $hari === null ? 999 : $hari;
        })->values();

        // Statistik keseluruhan (tidak terpengaruh filter pencarian)
        $semuaWarung = WarungMitra::with('kunjungans')->get();
        $perluDikunjungiCount = $semuaWarung->filter(fn (WarungMitra $w) => $w->perluDikunjungi())->count();
        $totalStokDiWarung = $semuaWarung->where('is_aktif', true)->sum(fn (WarungMitra $w) => $w->stokSedangDititip());
        $omzet30Hari = (int) TitipKerupuk::where('tanggal_kunjungan', '>=', now()->subDays(30)->toDateString())->sum('total_tagihan');
        $totalPiutangWarung = (int) TitipKerupuk::where('status_bayar', 'belum_lunas')->sum('total_tagihan');

        // Performa warung (30 hari terakhir) untuk membantu Ayah atur jatah mingguan
        $performaWarung = TitipKerupuk::with('warungMitra')
            ->where('tanggal_kunjungan', '>=', now()->subDays(30)->toDateString())
            ->get()
            ->groupBy('warung_mitra_id')
            ->map(function ($rows) {
                $warung = $rows->first()->warungMitra;
                $totalTitipLalu = (int) $rows->sum('titip_sebelumnya');
                $totalLaku = (int) $rows->sum('jumlah_laku');
                $totalOmzet = (int) $rows->sum('total_tagihan');
                $persenLaku = $totalTitipLalu > 0 ? round(($totalLaku / $totalTitipLalu) * 100) : 0;

                return [
                    'warung'        => $warung,
                    'kunjungan'     => $rows->count(),
                    'total_laku'    => $totalLaku,
                    'total_titip'   => $totalTitipLalu,
                    'persen_laku'   => $persenLaku,
                    'total_omzet'   => $totalOmzet,
                ];
            })
            ->sortByDesc('total_laku')
            ->values();

        // Riwayat kunjungan terbaru
        $riwayatKunjungan = TitipKerupuk::with(['warungMitra', 'product'])
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id')
            ->take(25)
            ->get();

        return view('admin.titip-kerupuk.index', compact(
            'warungs',
            'perluDikunjungiCount',
            'totalStokDiWarung',
            'omzet30Hari',
            'totalPiutangWarung',
            'performaWarung',
            'riwayatKunjungan'
        ));
    }

    public function storeWarung(Request $request)
    {
        $validated = $request->validate([
            'nama_warung'   => 'required|string|max:120',
            'nama_pemilik'  => 'nullable|string|max:100',
            'area'          => 'required|string|max:60',
            'alamat'        => 'nullable|string|max:500',
            'no_wa'         => 'nullable|string|max:30',
            'jatah_default' => 'required|integer|min:1|max:5000',
            'harga_titip'   => 'required|integer|min:0',
            'catatan'       => 'nullable|string|max:500',
        ]);

        WarungMitra::create($validated + ['is_aktif' => true]);

        return redirect()
            ->route('admin.titip_kerupuk.index')
            ->with('success', 'Warung mitra "' . $validated['nama_warung'] . '" berhasil ditambahkan!');
    }

    public function updateWarung(Request $request, WarungMitra $warung)
    {
        $validated = $request->validate([
            'nama_warung'   => 'required|string|max:120',
            'nama_pemilik'  => 'nullable|string|max:100',
            'area'          => 'required|string|max:60',
            'alamat'        => 'nullable|string|max:500',
            'no_wa'         => 'nullable|string|max:30',
            'jatah_default' => 'required|integer|min:1|max:5000',
            'harga_titip'   => 'required|integer|min:0',
            'catatan'       => 'nullable|string|max:500',
        ]);

        $warung->update($validated + [
            'is_aktif' => $request->has('is_aktif'),
        ]);

        return redirect()
            ->route('admin.titip_kerupuk.index')
            ->with('success', 'Data warung "' . $warung->nama_warung . '" berhasil diperbarui!');
    }

    public function destroyWarung(WarungMitra $warung)
    {
        $nama = $warung->nama_warung;
        $warung->delete();

        return redirect()
            ->route('admin.titip_kerupuk.index')
            ->with('success', 'Warung mitra "' . $nama . '" berhasil dihapus.');
    }

    public function createKunjungan(WarungMitra $warung)
    {
        $warung->load('kunjungans');
        $titipSebelumnya = $warung->stokSedangDititip();
        $riwayatWarung = $warung->kunjungans->take(6);

        // Hanya tampilkan produk dari divisi Kerupuk saja
        $produkKerupuk = Product::with('category')
            ->where('tipe_produk', 'fisik')
            ->whereHas('category', function ($q) {
                $q->where('divisi', 'kerupuk');
            })
            ->orderBy('nama')
            ->get();

        return view('admin.titip-kerupuk.kunjungan', compact(
            'warung',
            'titipSebelumnya',
            'riwayatWarung',
            'produkKerupuk'
        ));
    }

    public function storeKunjungan(Request $request, WarungMitra $warung)
    {
        $validated = $request->validate([
            'tanggal_kunjungan'  => 'required|date',
            'product_id'         => 'nullable|exists:products,id',
            'titip_sebelumnya'   => 'required|integer|min:0',
            'sisa_stok'          => 'required|integer|min:0',
            'rusak_retur'        => 'nullable|integer|min:0',
            'harga_satuan'       => 'required|integer|min:0',
            'harga_modal_satuan' => 'nullable|integer|min:0',
            'metode_bayar'       => 'required|in:cash,transfer,hutang',
            'titip_baru'         => 'required|integer|min:0',
            'catatan'            => 'nullable|string|max:500',
        ]);

        $titipLalu = (int) $validated['titip_sebelumnya'];
        $sisaStok = (int) $validated['sisa_stok'];
        $rusakRetur = (int) ($validated['rusak_retur'] ?? 0);

        if (($sisaStok + $rusakRetur) > $titipLalu) {
            return back()
                ->withInput()
                ->with('error', 'Jumlah sisa + rusak/retur (' . ($sisaStok + $rusakRetur) . ' pcs) tidak boleh melebihi titipan sebelumnya (' . $titipLalu . ' pcs).');
        }

        $jumlahLaku = $titipLalu - $sisaStok - $rusakRetur;
        $hargaSatuan = (int) $validated['harga_satuan'];
        $totalTagihan = $jumlahLaku * $hargaSatuan;
        $titipBaru = (int) $validated['titip_baru'];
        $potongStok = $request->boolean('potong_stok') && !empty($validated['product_id']) && $titipBaru > 0;

        try {
            $kunjungan = DB::transaction(function () use (
                $warung,
                $validated,
                $titipLalu,
                $sisaStok,
                $rusakRetur,
                $jumlahLaku,
                $hargaSatuan,
                $totalTagihan,
                $titipBaru,
                $potongStok
            ) {
                $hargaModal = (int) ($validated['harga_modal_satuan'] ?? 0);
                $stokDipotong = false;

                if (!empty($validated['product_id'])) {
                    $product = Product::lockForUpdate()->findOrFail($validated['product_id']);
                    if ($hargaModal === 0) {
                        $hargaModal = (int) ($product->harga_modal ?? 0);
                    }

                    if ($potongStok) {
                        if ($product->stok < $titipBaru) {
                            throw new \RuntimeException(
                                "Stok {$product->nama} di rumah hanya {$product->stok} {$product->satuan}, kurang untuk titip baru {$titipBaru} pcs. Uncheck 'Potong Stok' atau tambah stok produk dulu."
                            );
                        }
                        $product->decrement('stok', $titipBaru);
                        $stokDipotong = true;
                    }
                }

                $statusBayar = ($validated['metode_bayar'] === 'hutang' && $totalTagihan > 0)
                    ? 'belum_lunas'
                    : 'lunas';

                return TitipKerupuk::create([
                    'warung_mitra_id'    => $warung->id,
                    'product_id'         => $validated['product_id'] ?? null,
                    'tanggal_kunjungan'  => $validated['tanggal_kunjungan'],
                    'titip_sebelumnya'   => $titipLalu,
                    'sisa_stok'          => $sisaStok,
                    'rusak_retur'        => $rusakRetur,
                    'jumlah_laku'        => $jumlahLaku,
                    'harga_satuan'       => $hargaSatuan,
                    'harga_modal_satuan' => $hargaModal,
                    'total_tagihan'      => $totalTagihan,
                    'metode_bayar'       => $validated['metode_bayar'],
                    'status_bayar'       => $statusBayar,
                    'titip_baru'         => $titipBaru,
                    'stok_dipotong'      => $stokDipotong,
                    'catatan'            => $validated['catatan'] ?? null,
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $kunjungan->load('warungMitra');
        $notaUrl = $kunjungan->notaWhatsappLink();

        return redirect()
            ->route('admin.titip_kerupuk.index')
            ->with('success', "Kunjungan ke {$warung->nama_warung} tersimpan! Terjual {$jumlahLaku} pcs (Rp " . number_format($totalTagihan, 0, ',', '.') . "), titip baru {$titipBaru} pcs.")
            ->with('nota_wa_url', $notaUrl);
    }

    public function lunaskanKunjungan(Request $request, TitipKerupuk $titip)
    {
        $metode = in_array($request->input('metode_bayar'), ['cash', 'transfer'])
            ? $request->input('metode_bayar')
            : 'cash';

        $titip->update([
            'metode_bayar' => $metode,
            'status_bayar' => 'lunas',
        ]);

        return back()->with('success', 'Tagihan titip kerupuk ' . ($titip->warungMitra->nama_warung ?? 'warung') . ' berhasil dilunaskan (' . strtoupper($metode) . ')!');
    }

    public function destroyKunjungan(TitipKerupuk $titip)
    {
        DB::transaction(function () use ($titip) {
            if ($titip->stok_dipotong && $titip->product_id && $titip->titip_baru > 0) {
                Product::where('id', $titip->product_id)->increment('stok', $titip->titip_baru);
            }
            $titip->delete();
        });

        return back()->with('success', 'Catatan kunjungan berhasil dihapus.');
    }
}
