<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Hutang Terpadu — {{ $storeSetting->nama_toko ?? 'Rizal Cell' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] min-h-screen text-slate-800 antialiased"
      x-data="{ activeTab: 'semua', addKasbonModal: false }">
<div class="flex h-screen overflow-hidden">

    <x-sidebar-admin/>

    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <x-navbar-admin/>

        <main class="p-6 md:p-8 space-y-6 animate-page-load">

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Buku Hutang Terpadu</h2>
                    <p class="text-sm text-slate-500 mt-1">Satu tempat untuk semua piutang: Kasbon Konter (Pulsa/Token/EDC), Bon Belanja Toko, & Piutang Warung Kerupuk.</p>
                </div>
                <button type="button" @click="addKasbonModal = true"
                        class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-md shadow-amber-500/20 transition self-start sm:self-auto">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Catat Kasbon Cepat
                </button>
            </div>

            {{-- Alert Sukses --}}
            @if(session('success'))
                <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-transition
                     class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl shadow-sm text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            {{-- 4 KPI Ringkasan Piutang --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-red-200 p-5 shadow-sm">
                    <p class="text-[11px] font-bold text-red-500 uppercase tracking-wider">Total Semua Piutang</p>
                    <p class="text-2xl font-extrabold text-red-600 mt-2">Rp {{ number_format($grandTotalHutang, 0, ',', '.') }}</p>
                    <p class="text-xs text-slate-400 mt-1">Gabungan 3 sumber hutang</p>
                </div>
                <div class="bg-white rounded-2xl border border-purple-100 p-5 shadow-sm">
                    <p class="text-[11px] font-bold text-purple-500 uppercase tracking-wider">Kasbon Konter / Cepat</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-2">Rp {{ number_format($totalKasbon, 0, ',', '.') }}</p>
                    <p class="text-xs text-slate-400 mt-1">{{ $daftarKasbon->count() }} catatan belum lunas</p>
                </div>
                <div class="bg-white rounded-2xl border border-blue-100 p-5 shadow-sm">
                    <p class="text-[11px] font-bold text-blue-500 uppercase tracking-wider">Bon Belanja Toko</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-2">Rp {{ number_format($totalHutangOrder, 0, ',', '.') }}</p>
                    <p class="text-xs text-slate-400 mt-1">{{ $daftarHutang->count() }} transaksi bon</p>
                </div>
                <div class="bg-white rounded-2xl border border-amber-100 p-5 shadow-sm">
                    <p class="text-[11px] font-bold text-amber-600 uppercase tracking-wider">Piutang Warung Kerupuk</p>
                    <p class="text-2xl font-extrabold text-slate-900 mt-2">Rp {{ number_format($totalPiutangWarung, 0, ',', '.') }}</p>
                    <p class="text-xs text-slate-400 mt-1">{{ $daftarPiutangWarung->count() }} tagihan warung</p>
                </div>
            </div>

            {{-- Filter Tab --}}
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" @click="activeTab = 'semua'"
                        :class="activeTab === 'semua' ? 'bg-slate-900 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition">
                    Semua Piutang
                </button>
                <button type="button" @click="activeTab = 'kasbon'"
                        :class="activeTab === 'kasbon' ? 'bg-purple-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-purple-50'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition">
                    Kasbon Konter / Cepat ({{ $daftarKasbon->count() }})
                </button>
                <button type="button" @click="activeTab = 'order'"
                        :class="activeTab === 'order' ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-blue-50'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition">
                    Bon Belanja Toko ({{ $daftarHutang->count() }})
                </button>
                <button type="button" @click="activeTab = 'warung'"
                        :class="activeTab === 'warung' ? 'bg-amber-500 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-amber-50'"
                        class="px-4 py-2 rounded-xl text-xs font-bold transition">
                    Piutang Warung ({{ $daftarPiutangWarung->count() }})
                </button>
            </div>

            {{-- BAGIAN 1: KASBON KONTER / MANUAL --}}
            <div x-show="activeTab === 'semua' || activeTab === 'kasbon'" class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 bg-purple-50/50 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Kasbon Konter & Catatan Cepat</h3>
                        <p class="text-xs text-slate-500">Hutang pulsa, token PLN, transfer/tarik tunai EDC, atau kasbon langsung.</p>
                    </div>
                    <span class="text-xs font-extrabold text-purple-700">Rp {{ number_format($totalKasbon, 0, ',', '.') }}</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 font-bold uppercase tracking-wider">
                                <th class="p-4 pl-6">Nama & No. WA</th>
                                <th class="p-4">Divisi & Keterangan</th>
                                <th class="p-4">Tanggal</th>
                                <th class="p-4">Nominal</th>
                                <th class="p-4 text-right pr-6">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 text-slate-700">
                            @forelse($daftarKasbon as $k)
                                <tr class="hover:bg-slate-50/50">
                                    <td class="p-4 pl-6">
                                        <p class="font-bold text-slate-900 text-sm">{{ $k->nama_orang }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $k->no_wa ?: 'Tanpa No. WA' }}</p>
                                    </td>
                                    <td class="p-4">
                                        <span class="inline-flex px-2 py-0.5 rounded text-[10px] font-bold border {{ $k->divisiBadgeClass() }} mb-1">{{ $k->divisiLabel() }}</span>
                                        <p class="text-slate-600 font-medium">{{ $k->keterangan }}</p>
                                    </td>
                                    <td class="p-4 text-slate-500">{{ $k->created_at->format('d M Y, H:i') }}</td>
                                    <td class="p-4 font-extrabold text-red-600 text-sm">Rp {{ number_format($k->nominal, 0, ',', '.') }}</td>
                                    <td class="p-4 pr-6 text-right">
                                        <div class="flex justify-end items-center gap-1.5 flex-wrap">
                                            @if($k->whatsappTagihLink())
                                                <a href="{{ $k->whatsappTagihLink() }}" target="_blank"
                                                   class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 font-bold">
                                                    Ingatkan WA
                                                </a>
                                            @endif
                                            <form method="POST" action="{{ route('admin.hutang.kasbon.lunaskan', $k) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="metode_pelunasan" value="cash">
                                                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold">Lunas Cash</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.hutang.kasbon.lunaskan', $k) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="metode_pelunasan" value="transfer">
                                                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-700 text-white font-bold">Lunas TF</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.hutang.kasbon.destroy', $k) }}" onsubmit="return confirm('Hapus catatan kasbon ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="px-2 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-bold">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-slate-400">Tidak ada kasbon konter/manual yang belum lunas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- BAGIAN 2: BON BELANJA TOKO (ORDERS) --}}
            <div x-show="activeTab === 'semua' || activeTab === 'order'" class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 bg-blue-50/50 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Bon Belanja Toko (ATK, Kerupuk & Voucher)</h3>
                        <p class="text-xs text-slate-500">Pesanan selesai dengan metode bayar Hutang / Bon.</p>
                    </div>
                    <span class="text-xs font-extrabold text-blue-700">Rp {{ number_format($totalHutangOrder, 0, ',', '.') }}</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 font-bold uppercase tracking-wider">
                                <th class="p-4 pl-6">Pelanggan</th>
                                <th class="p-4">Daftar Produk Bon</th>
                                <th class="p-4">Tanggal Bon</th>
                                <th class="p-4">Total Hutang</th>
                                <th class="p-4 text-right pr-6">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 text-slate-700">
                            @forelse($daftarHutang as $groupKey => $group)
                                @php
                                    $firstOrder = $group->first();
                                    $totalBonGroup = $group->sum('total_harga');
                                    $listProduk = $group->map(fn($item) => ($item->product->nama ?? 'Produk') . ' (' . $item->jumlah . 'x)')->implode(', ');
                                    $pesanTagih = 'Halo ' . $firstOrder->namaPembeli() . ', salam dari ' . ($storeSetting->nama_toko ?? 'Rizal Cell') . '. Sekadar mengingatkan catatan bon belanja (' . $listProduk . ') sebesar Rp ' . number_format($totalBonGroup, 0, ',', '.') . '. Bisa dibayar Cash atau Transfer ya. Terima kasih!';
                                    $waTagih = $firstOrder->whatsappPembeliLink($pesanTagih);
                                @endphp
                                <tr class="hover:bg-slate-50/50 transition">
                                    <td class="p-4 pl-6">
                                        <p class="font-bold text-slate-900 text-sm">{{ $firstOrder->namaPembeli() }}</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">{{ $firstOrder->noHpPembeli() ?? 'Tidak ada No. HP' }}</p>
                                    </td>
                                    <td class="p-4 max-w-xs">
                                        <p class="font-medium text-slate-600 leading-relaxed">{{ $listProduk }}</p>
                                    </td>
                                    <td class="p-4 text-slate-500">{{ $firstOrder->created_at->format('d M Y, H:i') }}</td>
                                    <td class="p-4 font-extrabold text-red-600 text-sm">Rp {{ number_format($totalBonGroup, 0, ',', '.') }}</td>
                                    <td class="p-4 pr-6 text-right">
                                        <div class="flex justify-end items-center gap-1.5 flex-wrap">
                                            @if($waTagih)
                                                <a href="{{ $waTagih }}" target="_blank"
                                                   class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 font-bold">
                                                    Ingatkan WA
                                                </a>
                                            @endif
                                            <form method="POST" action="{{ route('admin.hutang.lunaskan', $firstOrder->id) }}">
                                                @csrf
                                                <input type="hidden" name="metode_pelunasan" value="cash">
                                                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold">Lunas Cash</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.hutang.lunaskan', $firstOrder->id) }}">
                                                @csrf
                                                <input type="hidden" name="metode_pelunasan" value="transfer">
                                                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-700 text-white font-bold">Lunas TF</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-slate-400">Tidak ada bon belanja toko yang belum lunas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- BAGIAN 3: PIUTANG WARUNG TITIP KERUPUK --}}
            <div x-show="activeTab === 'semua' || activeTab === 'warung'" class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 bg-amber-50/50 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Piutang Warung Titip Kerupuk (Batujajar – Cimahi)</h3>
                        <p class="text-xs text-slate-500">Setoran kerupuk terjual di warung mitra yang belum dibayar.</p>
                    </div>
                    <span class="text-xs font-extrabold text-amber-700">Rp {{ number_format($totalPiutangWarung, 0, ',', '.') }}</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-slate-500 font-bold uppercase tracking-wider">
                                <th class="p-4 pl-6">Warung Mitra</th>
                                <th class="p-4">Rincian Terjual</th>
                                <th class="p-4">Tanggal Kunjungan</th>
                                <th class="p-4">Tagihan</th>
                                <th class="p-4 text-right pr-6">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50 text-slate-700">
                            @forelse($daftarPiutangWarung as $w)
                                <tr class="hover:bg-slate-50/50">
                                    <td class="p-4 pl-6">
                                        <p class="font-bold text-slate-900 text-sm">{{ $w->warungMitra->nama_warung ?? '—' }}</p>
                                        <p class="text-[11px] text-slate-400">{{ $w->warungMitra->area ?? '' }} · {{ $w->warungMitra->no_wa ?: 'Tanpa WA' }}</p>
                                    </td>
                                    <td class="p-4 font-medium text-slate-600">
                                        Laku <strong>{{ $w->jumlah_laku }} pcs</strong> × Rp {{ number_format($w->harga_satuan, 0, ',', '.') }}
                                    </td>
                                    <td class="p-4 text-slate-500">{{ $w->tanggal_kunjungan->format('d M Y') }}</td>
                                    <td class="p-4 font-extrabold text-red-600 text-sm">Rp {{ number_format($w->total_tagihan, 0, ',', '.') }}</td>
                                    <td class="p-4 pr-6 text-right">
                                        <div class="flex justify-end items-center gap-1.5 flex-wrap">
                                            @if($w->notaWhatsappLink())
                                                <a href="{{ $w->notaWhatsappLink() }}" target="_blank"
                                                   class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 font-bold">
                                                    Nota WA
                                                </a>
                                            @endif
                                            <form method="POST" action="{{ route('admin.titip_kerupuk.kunjungan.lunaskan', $w) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="metode_bayar" value="cash">
                                                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold">Lunas Cash</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.titip_kerupuk.kunjungan.lunaskan', $w) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="metode_bayar" value="transfer">
                                                <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-700 text-white font-bold">Lunas TF</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-8 text-center text-slate-400">Semua tagihan warung titip kerupuk sudah lunas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>
</div>

{{-- MODAL CATAT KASBON CEPAT --}}
<template x-teleport="body">
    <div x-show="addKasbonModal" class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm" style="display: none;">
        <div @click.away="addKasbonModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Catat Kasbon Cepat</h3>
                    <p class="text-[11px] text-slate-400">Khusus hutang Pulsa, Token, Transfer EDC, atau kasbon manual lainnya.</p>
                </div>
                <button type="button" @click="addKasbonModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
            </div>
            <form method="POST" action="{{ route('admin.hutang.kasbon.store') }}" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Orang *</label>
                        <input type="text" name="nama_orang" required placeholder="Contoh: Bu Ani Blok C4"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">No. WA (Opsional)</label>
                        <input type="text" name="no_wa" placeholder="0812xxxx"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Divisi *</label>
                    <select name="divisi" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm">
                        @foreach(\App\Models\Kasbon::DIVISI_OPTIONS as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Keterangan Hutang *</label>
                    <input type="text" name="keterangan" required placeholder="Contoh: Token PLN 50rb + admin / Transfer EDC BCA"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nominal (Rp) *</label>
                    <input type="number" name="nominal" required min="1" placeholder="53000"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-bold">
                </div>
                <div class="flex gap-2 pt-2">
                    <button type="submit" class="flex-1 bg-amber-500 hover:bg-amber-600 text-white py-2.5 rounded-xl text-sm font-bold">Simpan Kasbon</button>
                    <button type="button" @click="addKasbonModal = false" class="px-5 bg-slate-100 hover:bg-slate-200 text-slate-600 py-2.5 rounded-xl text-sm font-bold">Batal</button>
                </div>
            </form>
        </div>
    </div>
</template>
</body>
</html>
