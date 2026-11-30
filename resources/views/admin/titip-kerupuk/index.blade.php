<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Titip Kerupuk Warung — {{ $storeSetting->nama_toko ?? 'Rizal Cell' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen text-slate-800 antialiased"
      x-data="{
          activeTab: 'warung',
          addModal: false,
          editModal: false,
          editData: { id: null, nama_warung: '', nama_pemilik: '', area: 'Batujajar', alamat: '', no_wa: '', jatah_default: 20, harga_titip: 0, catatan: '', is_aktif: true },
          openEdit(w) {
              this.editData = { ...w };
              this.editModal = true;
          }
      }">

    <div class="flex h-screen overflow-hidden">
        <x-sidebar-admin/>
        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
            <x-navbar-admin/>

            <main class="p-6 md:p-8 space-y-6 animate-page-load">

                {{-- Header --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Titip Kerupuk Warung</h2>
                        <p class="text-sm text-slate-500 mt-1">Kelola rute konsinyasi mingguan warung mitra (Batujajar – Cimahi).</p>
                    </div>
                    <button type="button" @click="addModal = true"
                            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-md shadow-blue-500/20 transition self-start sm:self-auto">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        Tambah Warung Mitra
                    </button>
                </div>

                {{-- Flash Messages (+ Tombol Nota WA Instan Setelah Simpan Kunjungan) --}}
                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 px-5 py-4 rounded-2xl text-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <span class="font-semibold">{{ session('success') }}</span>
                        @if(session('nota_wa_url'))
                            <a href="{{ session('nota_wa_url') }}" target="_blank"
                               class="inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition shrink-0">
                                Kirim Nota via WhatsApp →
                            </a>
                        @endif
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-2xl text-sm font-semibold">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- 4 KPI Cards --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl border {{ $perluDikunjungiCount > 0 ? 'border-amber-200' : 'border-slate-100' }} p-5 shadow-sm">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Perlu Dikunjungi (≥ 7 Hari)</p>
                        <p class="text-3xl font-extrabold mt-2 {{ $perluDikunjungiCount > 0 ? 'text-amber-600' : 'text-emerald-600' }}">{{ $perluDikunjungiCount }}</p>
                        <p class="text-xs text-slate-400 mt-1">Warung aktif jatuh tempo</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Stok di Warung</p>
                        <p class="text-3xl font-extrabold text-blue-600 mt-2">{{ number_format($totalStokDiWarung, 0, ',', '.') }} <span class="text-sm font-semibold text-slate-400">pcs</span></p>
                        <p class="text-xs text-slate-400 mt-1">Sedang dititipkan saat ini</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Omzet 30 Hari</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-2">Rp {{ number_format($omzet30Hari, 0, ',', '.') }}</p>
                        <p class="text-xs text-slate-400 mt-1">Total tagihan terjual</p>
                    </div>
                    <div class="bg-white rounded-2xl border {{ $totalPiutangWarung > 0 ? 'border-red-200' : 'border-slate-100' }} p-5 shadow-sm">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Piutang Warung</p>
                        <p class="text-2xl font-extrabold mt-2 {{ $totalPiutangWarung > 0 ? 'text-red-600' : 'text-emerald-600' }}">Rp {{ number_format($totalPiutangWarung, 0, ',', '.') }}</p>
                        <p class="text-xs text-slate-400 mt-1">Tagihan belum dibayar</p>
                    </div>
                </div>

                {{-- Tab Switcher --}}
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="activeTab = 'warung'"
                            :class="activeTab === 'warung' ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                            class="px-4 py-2.5 rounded-xl text-xs font-bold transition">
                        Daftar Warung Mitra ({{ $warungs->count() }})
                    </button>
                    <button type="button" @click="activeTab = 'riwayat'"
                            :class="activeTab === 'riwayat' ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                            class="px-4 py-2.5 rounded-xl text-xs font-bold transition">
                        Riwayat Kunjungan ({{ $riwayatKunjungan->count() }})
                    </button>
                    <button type="button" @click="activeTab = 'performa'"
                            :class="activeTab === 'performa' ? 'bg-blue-600 text-white shadow-sm' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                            class="px-4 py-2.5 rounded-xl text-xs font-bold transition">
                        Performa Warung (30 Hari)
                    </button>
                </div>

                {{-- TAB 1: DAFTAR WARUNG MITRA --}}
                <div x-show="activeTab === 'warung'" class="space-y-4">
                    {{-- Filter Area & Search --}}
                    <form method="GET" action="{{ route('admin.titip_kerupuk.index') }}" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex flex-col sm:flex-row gap-3 items-center">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama warung, pemilik, atau alamat..."
                               class="flex-1 w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <select name="area" onchange="this.form.submit()" class="w-full sm:w-44 px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm">
                            <option value="">Semua Area</option>
                            @foreach(\App\Models\WarungMitra::AREA_OPTIONS as $areaOpt)
                                <option value="{{ $areaOpt }}" {{ request('area') === $areaOpt ? 'selected' : '' }}>{{ $areaOpt }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-slate-900 text-white text-xs font-bold hover:bg-slate-800 transition">Cari</button>
                        @if(request('search') || request('area'))
                            <a href="{{ route('admin.titip_kerupuk.index') }}" class="px-4 py-2.5 rounded-xl bg-red-50 text-red-600 text-xs font-bold border border-red-100">Reset</a>
                        @endif
                    </form>

                    {{-- Grid Kartu Warung (Nyaman dipakai Ayah di HP) --}}
                    @if($warungs->isEmpty())
                        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-14 text-center">
                            <p class="text-lg font-bold text-slate-700">Belum ada Warung Mitra terdaftar</p>
                            <p class="text-sm text-slate-400 mt-1 mb-5">Tambahkan toko/warung tujuan titip kerupuk di Batujajar – Cimahi terlebih dahulu.</p>
                            <button type="button" @click="addModal = true"
                                    class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-md transition">
                                + Tambah Warung Pertama
                            </button>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                            @foreach($warungs as $warung)
                                @php
                                    $hari = $warung->hariSejakKunjungan();
                                    $perlu = $warung->perluDikunjungi();
                                    $stokTitip = $warung->stokSedangDititip();
                                    $piutang = $warung->totalPiutang();
                                @endphp
                                <div class="bg-white rounded-2xl border {{ $perlu ? 'border-amber-300 ring-1 ring-amber-100' : 'border-slate-100' }} shadow-sm p-5 flex flex-col justify-between gap-4 {{ !$warung->is_aktif ? 'opacity-60' : '' }}">
                                    <div class="space-y-3">
                                        <div class="flex items-start justify-between gap-2">
                                            <div>
                                                <div class="flex flex-wrap items-center gap-1.5 mb-1">
                                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">{{ $warung->area }}</span>
                                                    @if(!$warung->is_aktif)
                                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-500">Nonaktif</span>
                                                    @elseif($hari === null)
                                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-800">Belum Dikunjungi</span>
                                                    @elseif($hari >= 7)
                                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-red-100 text-red-700">Jatuh Tempo · {{ $hari }} hari lalu</span>
                                                    @else
                                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-100">{{ $hari === 0 ? 'Hari ini' : $hari . ' hari lalu' }}</span>
                                                    @endif
                                                </div>
                                                <h3 class="text-base font-extrabold text-slate-900">{{ $warung->nama_warung }}</h3>
                                                @if($warung->nama_pemilik)
                                                    <p class="text-xs text-slate-500">Pemilik: {{ $warung->nama_pemilik }}</p>
                                                @endif
                                            </div>
                                            <button type="button"
                                                    @click="openEdit({{ json_encode([
                                                        'id' => $warung->id,
                                                        'nama_warung' => $warung->nama_warung,
                                                        'nama_pemilik' => $warung->nama_pemilik ?? '',
                                                        'area' => $warung->area,
                                                        'alamat' => $warung->alamat ?? '',
                                                        'no_wa' => $warung->no_wa ?? '',
                                                        'jatah_default' => $warung->jatah_default,
                                                        'harga_titip' => $warung->harga_titip,
                                                        'catatan' => $warung->catatan ?? '',
                                                        'is_aktif' => $warung->is_aktif,
                                                    ]) }})"
                                                    class="text-xs font-bold text-slate-400 hover:text-blue-600 px-2 py-1 rounded-lg hover:bg-slate-50 transition">
                                                Edit
                                            </button>
                                        </div>

                                        @if($warung->alamat)
                                            <p class="text-xs text-slate-500 leading-relaxed">{{ $warung->alamat }}</p>
                                        @endif

                                        <div class="grid grid-cols-3 gap-2 pt-2 border-t border-slate-100 text-center">
                                            <div class="bg-slate-50 rounded-xl p-2">
                                                <p class="text-[10px] font-bold text-slate-400 uppercase">Dititip</p>
                                                <p class="text-sm font-extrabold text-blue-700">{{ $stokTitip }} pcs</p>
                                            </div>
                                            <div class="bg-slate-50 rounded-xl p-2">
                                                <p class="text-[10px] font-bold text-slate-400 uppercase">Jatah/Mgg</p>
                                                <p class="text-sm font-extrabold text-slate-800">{{ $warung->jatah_default }} pcs</p>
                                            </div>
                                            <div class="bg-slate-50 rounded-xl p-2">
                                                <p class="text-[10px] font-bold text-slate-400 uppercase">Harga Setor</p>
                                                <p class="text-sm font-extrabold text-slate-800">Rp {{ number_format($warung->harga_titip, 0, ',', '.') }}</p>
                                            </div>
                                        </div>

                                        @if($piutang > 0)
                                            <div class="bg-red-50 border border-red-100 rounded-xl px-3 py-2 text-xs text-red-700 font-bold flex items-center justify-between">
                                                <span>Piutang Belum Lunas</span>
                                                <span>Rp {{ number_format($piutang, 0, ',', '.') }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="flex items-center gap-2 pt-2">
                                        <a href="{{ route('admin.titip_kerupuk.kunjungan.create', $warung) }}"
                                           class="flex-1 text-center bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-xl text-xs font-bold shadow-sm transition">
                                            Catat Kunjungan
                                        </a>
                                        @if($warung->whatsappLink())
                                            <a href="{{ $warung->whatsappLink('Halo ' . ($warung->nama_pemilik ?: $warung->nama_warung) . ', dari ' . ($storeSetting->nama_toko ?? 'Rizal Cell') . ' mau konfirmasi kiriman kerupuk minggu ini.') }}"
                                               target="_blank"
                                               class="px-3.5 py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold transition">
                                                WA
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- TAB 2: RIWAYAT KUNJUNGAN --}}
                <div x-show="activeTab === 'riwayat'" style="display: none;" class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                    @if($riwayatKunjungan->isEmpty())
                        <div class="p-12 text-center text-slate-400 text-sm">Belum ada catatan kunjungan mingguan.</div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-100 font-bold text-slate-500 uppercase tracking-wider">
                                        <th class="px-5 py-4">Tanggal & Warung</th>
                                        <th class="px-5 py-4">Stok (Lalu → Sisa / Retur)</th>
                                        <th class="px-5 py-4">Terjual & Tagihan</th>
                                        <th class="px-5 py-4">Pembayaran</th>
                                        <th class="px-5 py-4">Titip Baru</th>
                                        <th class="px-5 py-4 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach($riwayatKunjungan as $row)
                                        <tr class="hover:bg-slate-50/50">
                                            <td class="px-5 py-4">
                                                <p class="font-bold text-slate-900">{{ $row->warungMitra->nama_warung ?? '—' }}</p>
                                                <p class="text-[11px] text-slate-400">{{ $row->tanggal_kunjungan->format('d M Y') }} · {{ $row->warungMitra->area ?? '' }}</p>
                                            </td>
                                            <td class="px-5 py-4 text-slate-600">
                                                Lalu: <strong>{{ $row->titip_sebelumnya }}</strong> · Sisa: <strong>{{ $row->sisa_stok }}</strong>
                                                @if($row->rusak_retur > 0)
                                                    · <span class="text-red-500">Retur: {{ $row->rusak_retur }}</span>
                                                @endif
                                            </td>
                                            <td class="px-5 py-4">
                                                <p class="font-extrabold text-slate-900">{{ $row->jumlah_laku }} pcs</p>
                                                <p class="text-blue-600 font-bold">Rp {{ number_format($row->total_tagihan, 0, ',', '.') }}</p>
                                            </td>
                                            <td class="px-5 py-4">
                                                <span class="inline-flex px-2.5 py-1 rounded-lg font-bold border {{ $row->statusBayarBadgeClass() }}">
                                                    {{ $row->status_bayar === 'belum_lunas' ? 'Belum Lunas' : 'Lunas (' . ucfirst($row->metode_bayar) . ')' }}
                                                </span>
                                            </td>
                                            <td class="px-5 py-4 font-extrabold text-indigo-700">
                                                +{{ $row->titip_baru }} pcs
                                            </td>
                                            <td class="px-5 py-4 text-right">
                                                <div class="flex justify-end items-center gap-1.5 flex-wrap">
                                                    @if($row->notaWhatsappLink())
                                                        <a href="{{ $row->notaWhatsappLink() }}" target="_blank"
                                                           class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 font-bold">
                                                            Nota WA
                                                        </a>
                                                    @endif
                                                    @if($row->status_bayar === 'belum_lunas')
                                                        <form method="POST" action="{{ route('admin.titip_kerupuk.kunjungan.lunaskan', $row) }}">
                                                            @csrf @method('PATCH')
                                                            <input type="hidden" name="metode_bayar" value="cash">
                                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-bold">
                                                                Lunas Cash
                                                            </button>
                                                        </form>
                                                        <form method="POST" action="{{ route('admin.titip_kerupuk.kunjungan.lunaskan', $row) }}">
                                                            @csrf @method('PATCH')
                                                            <input type="hidden" name="metode_bayar" value="transfer">
                                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-700 text-white font-bold">
                                                                Lunas TF
                                                            </button>
                                                        </form>
                                                    @endif
                                                    <form method="POST" action="{{ route('admin.titip_kerupuk.kunjungan.destroy', $row) }}" onsubmit="return confirm('Hapus catatan kunjungan ini?')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="px-2 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-bold">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                {{-- TAB 3: PERFORMA WARUNG (30 HARI) --}}
                <div x-show="activeTab === 'performa'" style="display: none;" class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                    @if($performaWarung->isEmpty())
                        <div class="p-12 text-center text-slate-400 text-sm">Belum ada data performa 30 hari terakhir.</div>
                    @else
                        <div class="divide-y divide-slate-100">
                            @foreach($performaWarung as $idx => $perf)
                                <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                    <div class="space-y-1 flex-1">
                                        <div class="flex items-center gap-2">
                                            <span class="w-6 h-6 rounded-lg bg-blue-50 text-blue-700 text-xs font-extrabold flex items-center justify-center">{{ $idx + 1 }}</span>
                                            <span class="font-bold text-slate-900 text-sm">{{ $perf['warung']->nama_warung ?? '—' }}</span>
                                            <span class="text-xs text-slate-400">({{ $perf['warung']->area ?? '' }})</span>
                                            @if($perf['persen_laku'] >= 85)
                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Laris · Layak +Jatah</span>
                                            @elseif($perf['persen_laku'] < 50 && $perf['total_titip'] > 0)
                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Lambat · Evaluasi Jatah</span>
                                            @endif
                                        </div>
                                        <div class="w-full max-w-md bg-slate-100 rounded-full h-2 overflow-hidden">
                                            <div class="h-full rounded-full {{ $perf['persen_laku'] >= 80 ? 'bg-emerald-500' : ($perf['persen_laku'] >= 50 ? 'bg-blue-500' : 'bg-amber-400') }}"
                                                 style="width: {{ min(100, $perf['persen_laku']) }}%"></div>
                                        </div>
                                        <p class="text-xs text-slate-500">
                                            Terjual <strong>{{ $perf['total_laku'] }}</strong> dari {{ $perf['total_titip'] }} pcs ({{ $perf['persen_laku'] }}%) · {{ $perf['kunjungan'] }}x kunjungan
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs text-slate-400">Total Setoran</p>
                                        <p class="text-base font-extrabold text-blue-700">Rp {{ number_format($perf['total_omzet'], 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

            </main>
        </div>
    </div>

    {{-- MODAL TAMBAH WARUNG MITRA --}}
    <template x-teleport="body">
        <div x-show="addModal" class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm" style="display: none;">
            <div @click.away="addModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-base font-bold text-slate-900">Tambah Warung Mitra Baru</h3>
                    <button type="button" @click="addModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
                </div>
                <form method="POST" action="{{ route('admin.titip_kerupuk.warung.store') }}" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Warung *</label>
                            <input type="text" name="nama_warung" required placeholder="Contoh: Warung Ibu Siti"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Pemilik</label>
                            <input type="text" name="nama_pemilik" placeholder="Opsional"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Area *</label>
                            <select name="area" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm">
                                @foreach(\App\Models\WarungMitra::AREA_OPTIONS as $areaOpt)
                                    <option value="{{ $areaOpt }}">{{ $areaOpt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">No. WhatsApp</label>
                            <input type="text" name="no_wa" placeholder="0812xxxx"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Jatah Default (pcs) *</label>
                            <input type="number" name="jatah_default" value="20" min="1" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Harga Setor/pcs (Rp) *</label>
                            <input type="number" name="harga_titip" value="0" min="0" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Alamat / Patokan</label>
                        <textarea name="alamat" rows="2" placeholder="Contoh: Dekat Pertigaan Batujajar..."
                                  class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm resize-none"></textarea>
                    </div>
                    <div class="flex gap-2 pt-2">
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-xl text-sm font-bold">Simpan Warung</button>
                        <button type="button" @click="addModal = false" class="px-5 bg-slate-100 hover:bg-slate-200 text-slate-600 py-2.5 rounded-xl text-sm font-bold">Batal</button>
                    </div>
                </form>
            </div>
        </div>
    </template>

    {{-- MODAL EDIT WARUNG MITRA --}}
    <template x-teleport="body">
        <div x-show="editModal" class="fixed inset-0 z-[9999] flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-sm" style="display: none;">
            <div @click.away="editModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-base font-bold text-slate-900">Edit Warung Mitra</h3>
                    <button type="button" @click="editModal = false" class="text-slate-400 hover:text-slate-600">✕</button>
                </div>
                <form method="POST" :action="'{{ url('/admin/titip-kerupuk/warung') }}/' + editData.id" class="space-y-4">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Warung *</label>
                            <input type="text" name="nama_warung" x-model="editData.nama_warung" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Pemilik</label>
                            <input type="text" name="nama_pemilik" x-model="editData.nama_pemilik"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Area *</label>
                            <select name="area" x-model="editData.area" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm">
                                @foreach(\App\Models\WarungMitra::AREA_OPTIONS as $areaOpt)
                                    <option value="{{ $areaOpt }}">{{ $areaOpt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">No. WhatsApp</label>
                            <input type="text" name="no_wa" x-model="editData.no_wa"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Jatah Default (pcs) *</label>
                            <input type="number" name="jatah_default" x-model="editData.jatah_default" min="1" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Harga Setor/pcs (Rp) *</label>
                            <input type="number" name="harga_titip" x-model="editData.harga_titip" min="0" required
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Alamat / Patokan</label>
                        <textarea name="alamat" rows="2" x-model="editData.alamat"
                                  class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm resize-none"></textarea>
                    </div>
                    <label class="flex items-center gap-2 text-xs font-bold text-slate-700">
                        <input type="checkbox" name="is_aktif" value="1" :checked="editData.is_aktif" class="rounded border-slate-300 text-blue-600">
                        Warung Masih Aktif (Masuk Jadwal Mingguan)
                    </label>
                    <div class="flex gap-2 pt-2">
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2.5 rounded-xl text-sm font-bold">Simpan Perubahan</button>
                        <button type="button" @click="editModal = false" class="px-5 bg-slate-100 hover:bg-slate-200 text-slate-600 py-2.5 rounded-xl text-sm font-bold">Batal</button>
                    </div>
                </form>
                <form method="POST" :action="'{{ url('/admin/titip-kerupuk/warung') }}/' + editData.id" onsubmit="return confirm('Hapus warung ini beserta seluruh riwayat titipannya?')" class="pt-2 border-t border-slate-100">
                    @csrf @method('DELETE')
                    <button type="submit" class="w-full py-2 text-xs font-bold text-red-600 hover:bg-red-50 rounded-xl transition">Hapus Warung Ini</button>
                </form>
            </div>
        </div>
    </template>
</body>
</html>
