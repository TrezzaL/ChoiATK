<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Harian Konter — {{ $storeSetting->nama_toko ?? 'Rizal Cell' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen text-slate-800 antialiased">
    <div class="flex h-screen overflow-hidden">
        <x-sidebar-admin/>
        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
            <x-navbar-admin/>

            <main class="p-6 md:p-8 space-y-6 animate-page-load">

                {{-- Header --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Rekap Harian Konter</h2>
                        <p class="text-sm text-slate-500 mt-1">Catat 1x rekap tutup toko untuk <strong>Sagara Mobile</strong> & <strong>Mesin EDC</strong> tanpa input ulang satu per satu.</p>
                    </div>
                    <a href="{{ route('admin.hutang.index') }}"
                       class="inline-flex items-center gap-2 bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 px-4 py-2.5 rounded-xl text-xs font-bold transition self-start sm:self-auto">
                        Catat Kasbon Pulsa / EDC →
                    </a>
                </div>

                @if(session('success'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show"
                         class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-3.5 rounded-2xl text-sm font-semibold">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- 4 KPI Cards --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Laba Konter</p>
                        <p class="text-2xl font-extrabold text-emerald-600 mt-2">Rp {{ number_format($totalLabaBulan, 0, ',', '.') }}</p>
                        <p class="text-xs text-slate-400 mt-1">Periode {{ $bulan }}</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-purple-100 p-5 shadow-sm">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-purple-500">Laba Sagara Mobile</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-2">Rp {{ number_format($labaSagara, 0, ',', '.') }}</p>
                        <p class="text-xs text-slate-400 mt-1">
                            Saldo terakhir: {{ $saldoSagaraTerakhir ? 'Rp ' . number_format($saldoSagaraTerakhir->saldo_akhir, 0, ',', '.') : '—' }}
                        </p>
                    </div>
                    <div class="bg-white rounded-2xl border border-indigo-100 p-5 shadow-sm">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-indigo-500">Laba Mesin EDC</p>
                        <p class="text-2xl font-extrabold text-slate-900 mt-2">Rp {{ number_format($labaEdc, 0, ',', '.') }}</p>
                        <p class="text-xs text-slate-400 mt-1">
                            Saldo terakhir: {{ $saldoEdcTerakhir ? 'Rp ' . number_format($saldoEdcTerakhir->saldo_akhir, 0, ',', '.') : '—' }}
                        </p>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Jumlah Input Rekap</p>
                        <p class="text-3xl font-extrabold text-blue-600 mt-2">{{ $rekaps->count() }}</p>
                        <p class="text-xs text-slate-400 mt-1">Catatan tutup toko</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

                    {{-- LEFT: Form Cepat 30-Detik Tutup Toko --}}
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 space-y-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Input Rekap Tutup Toko</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Cukup masukkan total keuntungan / biaya admin hari ini.</p>
                        </div>

                        <form method="POST" action="{{ route('admin.rekap_konter.store') }}" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Tanggal *</label>
                                <input type="date" name="tanggal" value="{{ old('tanggal', now('Asia/Jakarta')->toDateString()) }}" required
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Sumber Aplikasi / Mesin *</label>
                                <div class="grid grid-cols-3 gap-2">
                                    @foreach(\App\Models\RekapKonter::SUMBER_OPTIONS as $key => $label)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="sumber" value="{{ $key }}" {{ old('sumber', 'sagara_mobile') === $key ? 'checked' : '' }} class="sr-only peer">
                                            <div class="text-center py-2.5 px-2 rounded-xl border border-slate-200 text-[11px] font-bold text-slate-600 peer-checked:bg-purple-600 peer-checked:text-white peer-checked:border-purple-600 transition">
                                                {{ $label }}
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Total Laba / Biaya Admin Hari Ini (Rp) *</label>
                                <input type="number" name="total_laba_admin" value="{{ old('total_laba_admin') }}" min="0" required
                                       placeholder="Contoh: 65000"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-bold focus:ring-2 focus:ring-purple-500 focus:outline-none">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Uang Masuk Ke *</label>
                                <div class="grid grid-cols-2 gap-2">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="metode_terima" value="cash" {{ old('metode_terima', 'cash') === 'cash' ? 'checked' : '' }} class="sr-only peer">
                                        <div class="text-center py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 peer-checked:bg-emerald-600 peer-checked:text-white peer-checked:border-emerald-600 transition">
                                            Cash (Laci)
                                        </div>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="metode_terima" value="transfer" {{ old('metode_terima') === 'transfer' ? 'checked' : '' }} class="sr-only peer">
                                        <div class="text-center py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 peer-checked:bg-sky-600 peer-checked:text-white peer-checked:border-sky-600 transition">
                                            Transfer / Rekening
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Jml Transaksi (Opsional)</label>
                                    <input type="number" name="jumlah_transaksi" value="{{ old('jumlah_transaksi') }}" min="0" placeholder="Misal: 18"
                                           class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Sisa Saldo (Opsional)</label>
                                    <input type="number" name="saldo_akhir" value="{{ old('saldo_akhir') }}" min="0" placeholder="Rp..."
                                           class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-sm">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Catatan (Opsional)</label>
                                <textarea name="catatan" rows="2" placeholder="Contoh: Ramai transfer malam minggu..."
                                          class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-sm resize-none">{{ old('catatan') }}</textarea>
                            </div>

                            <button type="submit" class="w-full py-3 rounded-xl bg-purple-600 hover:bg-purple-700 text-white text-sm font-bold shadow-md shadow-purple-500/20 transition">
                                Simpan Rekap Harian
                            </button>
                        </form>
                    </div>

                    {{-- RIGHT: Riwayat Rekap Harian --}}
                    <div class="lg:col-span-2 space-y-4">
                        <form method="GET" action="{{ route('admin.rekap_konter.index') }}" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 flex flex-wrap items-center gap-3">
                            <input type="month" name="bulan" value="{{ $bulan }}" onchange="this.form.submit()"
                                   class="px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-bold">
                            <select name="sumber" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold">
                                <option value="">Semua Sumber</option>
                                @foreach(\App\Models\RekapKonter::SUMBER_OPTIONS as $key => $label)
                                    <option value="{{ $key }}" {{ $sumber === $key ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @if($sumber)
                                <a href="{{ route('admin.rekap_konter.index', ['bulan' => $bulan]) }}" class="text-xs font-bold text-red-600 hover:underline">Reset</a>
                            @endif
                        </form>

                        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                            @if($rekaps->isEmpty())
                                <div class="p-12 text-center text-slate-400 text-sm">
                                    Belum ada rekap harian konter pada periode <strong>{{ $bulan }}</strong>.
                                </div>
                            @else
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left text-xs border-collapse">
                                        <thead>
                                            <tr class="bg-slate-50 border-b border-slate-100 font-bold text-slate-500 uppercase tracking-wider">
                                                <th class="px-5 py-4">Tanggal & Sumber</th>
                                                <th class="px-5 py-4">Laba / Admin</th>
                                                <th class="px-5 py-4">Sisa Saldo</th>
                                                <th class="px-5 py-4">Catatan</th>
                                                <th class="px-5 py-4 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100">
                                            @foreach($rekaps as $r)
                                                <tr class="hover:bg-slate-50/50">
                                                    <td class="px-5 py-4">
                                                        <p class="font-bold text-slate-900">{{ $r->tanggal->format('d M Y') }}</p>
                                                        <div class="flex items-center gap-1.5 mt-1">
                                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $r->sumberBadgeClass() }}">{{ $r->sumberLabel() }}</span>
                                                            @if($r->jumlah_transaksi)
                                                                <span class="text-[10px] text-slate-400">{{ $r->jumlah_transaksi }} trx</span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td class="px-5 py-4">
                                                        <p class="text-sm font-extrabold text-emerald-600">Rp {{ number_format($r->total_laba_admin, 0, ',', '.') }}</p>
                                                        <span class="text-[10px] font-bold {{ $r->metode_terima === 'transfer' ? 'text-sky-600' : 'text-slate-400' }}">
                                                            {{ $r->metode_terima === 'transfer' ? 'Transfer / Rek' : 'Cash (Laci)' }}
                                                        </span>
                                                    </td>
                                                    <td class="px-5 py-4 font-semibold text-slate-700">
                                                        {{ $r->saldo_akhir !== null ? 'Rp ' . number_format($r->saldo_akhir, 0, ',', '.') : '—' }}
                                                    </td>
                                                    <td class="px-5 py-4 text-slate-500 max-w-xs truncate">
                                                        {{ $r->catatan ?: '—' }}
                                                    </td>
                                                    <td class="px-5 py-4 text-right">
                                                        <form method="POST" action="{{ route('admin.rekap_konter.destroy', $r) }}" onsubmit="return confirm('Hapus rekap harian ini?')">
                                                            @csrf @method('DELETE')
                                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-bold">Hapus</button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </main>
        </div>
    </div>
</body>
</html>
