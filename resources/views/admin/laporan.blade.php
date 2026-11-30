<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan — {{ $namaToko }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen text-slate-800 antialiased">
    <div class="flex h-screen overflow-hidden">
        <x-sidebar-admin/>
        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
            <x-navbar-admin/>

            <main class="p-6 md:p-8 space-y-6 animate-page-load">

                {{-- Page Header --}}
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Laporan Keuangan Gabungan</h2>
                        <p class="text-sm text-slate-500 mt-1">
                            Omzet, modal, laba bersih per divisi & arus kas {{ $namaToko }} — Periode <strong class="text-slate-800">{{ $periodeLabel }}</strong>.
                        </p>
                    </div>

                    <a href="{{ route('admin.laporan.pdf', request()->query()) }}"
                       class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-gradient-to-r from-red-600 to-red-700 text-white text-sm font-bold shadow-lg shadow-red-500/20 hover:shadow-xl transition self-start md:self-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v4.125c0 .621-.504 1.125-1.125 1.125H5.625A1.125 1.125 0 014.5 18.375V5.625C4.5 5.004 5.004 4.5 5.625 4.5H12m0 0l3 3m-3-3v3h3m-3 6h6"/>
                        </svg>
                        Export PDF
                    </a>
                </div>

                {{-- Filter Rentang Tanggal --}}
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-2">
                        @foreach([
                            'hari_ini' => 'Hari Ini',
                            '7_hari'   => '7 Hari',
                            '30_hari'  => '30 Hari',
                            'bulan_ini'=> 'Bulan Ini',
                        ] as $key => $label)
                            <a href="{{ route('admin.laporan', ['preset' => $key]) }}"
                               class="px-4 py-2 rounded-xl text-xs font-bold transition {{ $preset === $key ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-50 text-slate-600 border border-slate-200 hover:bg-slate-100' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </div>

                    <form method="GET" action="{{ route('admin.laporan') }}" class="flex flex-wrap items-center gap-2">
                        <input type="date" name="dari" value="{{ $dari }}" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold">
                        <span class="text-xs text-slate-400 font-bold">s/d</span>
                        <input type="date" name="sampai" value="{{ $sampai }}" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold">
                        <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                            Terapkan
                        </button>
                    </form>
                </div>

                {{-- 3 Kartu Utama: Omzet, Modal, Laba Bersih --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div class="bg-white rounded-2xl border border-blue-100 p-6 shadow-sm">
                        <p class="text-xs font-bold text-blue-600 uppercase tracking-widest">Total Omzet / Pemasukan</p>
                        <p class="text-3xl font-extrabold text-slate-900 mt-2">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                        <p class="text-xs text-slate-400 mt-1">Gabungan ATK, Kerupuk (Ecer & Titip), dan Konter</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Modal Tercatat</p>
                        <p class="text-3xl font-extrabold text-slate-700 mt-2">Rp {{ number_format($totalModal, 0, ',', '.') }}</p>
                        <p class="text-xs text-slate-400 mt-1">Berdasarkan harga modal produk & kerupuk titip</p>
                    </div>
                    <div class="bg-gradient-to-br from-emerald-600 to-emerald-700 text-white rounded-2xl p-6 shadow-lg shadow-emerald-600/20">
                        <p class="text-xs font-bold text-emerald-100 uppercase tracking-widest">Estimasi Laba Bersih</p>
                        <p class="text-3xl font-extrabold mt-2">Rp {{ number_format($totalLabaBersih, 0, ',', '.') }}</p>
                        <p class="text-xs text-emerald-100 mt-1">Omzet dikurangi modal + laba admin Sagara/EDC</p>
                    </div>
                </div>

                {{-- Arus Kas: Cash (Laci) vs Transfer (Rekening) vs Piutang Aktif --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div class="bg-white rounded-2xl border border-emerald-100 p-5 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Masuk Cash (Uang Laci)</p>
                            <p class="text-2xl font-extrabold text-slate-900 mt-1">Rp {{ number_format($totalCash, 0, ',', '.') }}</p>
                            <p class="text-[11px] text-slate-400 mt-1">Order + Titip Warung + Konter + Pelunasan Cash</p>
                        </div>
                        <span class="px-3 py-1 rounded-xl bg-emerald-50 text-emerald-700 text-xs font-extrabold border border-emerald-200">CASH</span>
                    </div>
                    <div class="bg-white rounded-2xl border border-sky-100 p-5 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-sky-600">Masuk Transfer / Rekening</p>
                            <p class="text-2xl font-extrabold text-slate-900 mt-1">Rp {{ number_format($totalTransfer, 0, ',', '.') }}</p>
                            <p class="text-[11px] text-slate-400 mt-1">Transfer Bank / QRIS pada periode ini</p>
                        </div>
                        <span class="px-3 py-1 rounded-xl bg-sky-50 text-sky-700 text-xs font-extrabold border border-sky-200">TF</span>
                    </div>
                    <div class="bg-white rounded-2xl border border-amber-200 p-5 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Total Piutang Aktif (Belum Lunas)</p>
                            <p class="text-2xl font-extrabold text-red-600 mt-1">Rp {{ number_format($totalPiutangAktif, 0, ',', '.') }}</p>
                            <p class="text-[11px] text-slate-400 mt-1">
                                Toko Rp {{ number_format($piutangDetail['order'], 0, ',', '.') }} · Warung Rp {{ number_format($piutangDetail['warung'], 0, ',', '.') }} · Kasbon Rp {{ number_format($piutangDetail['kasbon'], 0, ',', '.') }}
                            </p>
                        </div>
                        <a href="{{ route('admin.hutang.index') }}" class="px-3 py-1.5 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 text-xs font-bold border border-amber-200 shrink-0">Lihat</a>
                    </div>
                </div>

                {{-- Tabel Rincian Omzet, Modal & Laba Per Divisi --}}
                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-extrabold text-slate-900">Rincian Per Divisi Usaha</h3>
                            <p class="text-xs text-slate-400">Perbandingan performa ATK, Kerupuk Eceran, Titip Warung Batujajar–Cimahi, & Konter.</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
                                    <th class="px-6 py-3.5">Divisi Usaha</th>
                                    <th class="px-6 py-3.5">Keterangan</th>
                                    <th class="px-6 py-3.5 text-right">Omzet / Pemasukan</th>
                                    <th class="px-6 py-3.5 text-right">Modal</th>
                                    <th class="px-6 py-3.5 text-right">Laba Bersih</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs sm:text-sm">
                                <tr>
                                    <td class="px-6 py-4 font-bold text-blue-700">ATK (Alat Tulis Kantor)</td>
                                    <td class="px-6 py-4 text-slate-500">{{ $divisiAtk['qty'] }} item terjual</td>
                                    <td class="px-6 py-4 text-right font-semibold">Rp {{ number_format($divisiAtk['omzet'], 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-right text-slate-500">Rp {{ number_format($divisiAtk['modal'], 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-right font-extrabold text-emerald-600">Rp {{ number_format($divisiAtk['laba'], 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 font-bold text-amber-700">Kerupuk — Eceran Toko</td>
                                    <td class="px-6 py-4 text-slate-500">{{ $divisiKerupukEcer['qty'] }} item terjual di toko/antar</td>
                                    <td class="px-6 py-4 text-right font-semibold">Rp {{ number_format($divisiKerupukEcer['omzet'], 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-right text-slate-500">Rp {{ number_format($divisiKerupukEcer['modal'], 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-right font-extrabold text-emerald-600">Rp {{ number_format($divisiKerupukEcer['laba'], 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 font-bold text-orange-700">Kerupuk — Titip Warung (Batujajar–Cimahi)</td>
                                    <td class="px-6 py-4 text-slate-500">{{ $divisiKerupukTitip['qty'] }} pcs terjual di warung mitra</td>
                                    <td class="px-6 py-4 text-right font-semibold">Rp {{ number_format($divisiKerupukTitip['omzet'], 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-right text-slate-500">Rp {{ number_format($divisiKerupukTitip['modal'], 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-right font-extrabold text-emerald-600">Rp {{ number_format($divisiKerupukTitip['laba'], 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 font-bold text-purple-700">Konter (Voucher + Sagara Mobile & EDC)</td>
                                    <td class="px-6 py-4 text-slate-500 text-xs">
                                        Sagara: Rp {{ number_format($divisiKonterTotal['laba_sagara'], 0, ',', '.') }} ·
                                        EDC: Rp {{ number_format($divisiKonterTotal['laba_edc'], 0, ',', '.') }} ·
                                        Voucher Toko: Rp {{ number_format($divisiKonterTotal['omzet_produk'], 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-right font-semibold">Rp {{ number_format($divisiKonterTotal['omzet'], 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-right text-slate-500">Rp {{ number_format($divisiKonterTotal['modal'], 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-right font-extrabold text-emerald-600">Rp {{ number_format($divisiKonterTotal['laba'], 0, ',', '.') }}</td>
                                </tr>
                                <tr class="bg-slate-50 font-extrabold text-slate-900">
                                    <td class="px-6 py-4" colspan="2">TOTAL GABUNGAN {{ strtoupper($namaToko) }}</td>
                                    <td class="px-6 py-4 text-right">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-right">Rp {{ number_format($totalModal, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-right text-emerald-700 text-base">Rp {{ number_format($totalLabaBersih, 0, ',', '.') }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Ringkasan Status Order Toko --}}
                <div class="grid grid-cols-3 gap-4">
                    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm text-center">
                        <p class="text-[11px] font-bold text-slate-400 uppercase">Order Selesai</p>
                        <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $totalOrderSelesai }}</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm text-center">
                        <p class="text-[11px] font-bold text-slate-400 uppercase">Menunggu Konfirmasi</p>
                        <p class="text-2xl font-extrabold text-amber-500 mt-1">{{ $totalOrderPending }}</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm text-center">
                        <p class="text-[11px] font-bold text-slate-400 uppercase">Ditolak</p>
                        <p class="text-2xl font-extrabold text-red-500 mt-1">{{ $totalOrderDitolak }}</p>
                    </div>
                </div>

                {{-- Produk Terlaris & Kurang Laku --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-50">
                            <h3 class="font-bold text-slate-900 text-sm">Produk Toko Terlaris</h3>
                            <p class="text-xs text-slate-400">Periode {{ $periodeLabel }}</p>
                        </div>
                        <div class="p-6 space-y-3">
                            @if($terlaris->isEmpty() || $terlaris->first()->total_terjual == 0)
                                <p class="text-sm text-slate-400 text-center py-6">Belum ada penjualan produk pada periode ini.</p>
                            @else
                                @foreach($terlaris as $index => $product)
                                    @if($product->total_terjual > 0)
                                        <div class="flex items-center justify-between gap-3 py-1.5 border-b border-slate-50 last:border-0">
                                            <div class="flex items-center gap-3 min-w-0">
                                                <span class="w-7 h-7 rounded-lg bg-blue-50 text-blue-700 text-xs font-extrabold flex items-center justify-center shrink-0">{{ $index + 1 }}</span>
                                                <div class="min-w-0">
                                                    <p class="text-sm font-semibold text-slate-800 truncate">{{ $product->nama }}</p>
                                                    <p class="text-[11px] text-slate-400">{{ $product->category->divisiLabel() ?? 'ATK' }} · {{ $product->category->nama ?? '' }}</p>
                                                </div>
                                            </div>
                                            <span class="text-xs font-extrabold text-blue-700 shrink-0">{{ $product->total_terjual }} {{ $product->satuan ?? 'pcs' }}</span>
                                        </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-50">
                            <h3 class="font-bold text-slate-900 text-sm">Produk Fisik Belum Terjual</h3>
                            <p class="text-xs text-slate-400">Produk aktif yang belum diorder pada periode ini ({{ $belumDiorder->count() }} item)</p>
                        </div>
                        <div class="p-6 max-h-80 overflow-y-auto space-y-2.5">
                            @forelse($belumDiorder as $product)
                                <div class="flex items-center justify-between gap-3 py-1.5 border-b border-slate-50 last:border-0 text-xs">
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $product->nama }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $product->category->divisiLabel() ?? 'ATK' }} · {{ $product->category->nama ?? '' }}</p>
                                    </div>
                                    <span class="text-slate-500 font-bold">Stok: {{ $product->stok }} {{ $product->satuan ?? 'pcs' }}</span>
                                </div>
                            @empty
                                <p class="text-sm text-emerald-600 font-semibold text-center py-6">Semua produk fisik aktif sudah laku di periode ini!</p>
                            @endforelse
                        </div>
                    </div>
                </div>

            </main>
        </div>
    </div>
</body>
</html>
