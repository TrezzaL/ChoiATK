<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catat Kunjungan {{ $warung->nama_warung }} — {{ $storeSetting->nama_toko ?? 'Rizal Cell' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen text-slate-800 antialiased">
    <div class="flex h-screen overflow-hidden">
        <x-sidebar-admin/>
        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
            <x-navbar-admin/>

            <main class="p-6 md:p-8 max-w-3xl w-full mx-auto space-y-6 animate-page-load">

                <div>
                    <a href="{{ route('admin.titip_kerupuk.index') }}" class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-blue-600 font-medium mb-2">
                        ← Kembali ke Daftar Warung
                    </a>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">{{ $warung->nama_warung }}</h2>
                        <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 border border-indigo-100 text-xs font-bold">{{ $warung->area }}</span>
                    </div>
                    <p class="text-sm text-slate-500 mt-1">
                        Form cepat kunjungan mingguan — isi sisa stok hari ini, tagihan otomatis terhitung.
                    </p>
                </div>

                @if(session('error'))
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3.5 rounded-2xl text-sm font-semibold">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6"
                     x-data="{
                         titipLalu: {{ (int) old('titip_sebelumnya', $titipSebelumnya) }},
                         sisa: {{ (int) old('sisa_stok', 0) }},
                         retur: {{ (int) old('rusak_retur', 0) }},
                         harga: {{ (int) old('harga_satuan', $warung->harga_titip) }},
                         modal: {{ (int) old('harga_modal_satuan', 0) }},
                         titipBaru: {{ (int) old('titip_baru', $warung->jatah_default) }},
                         bayar: '{{ old('metode_bayar', 'cash') }}',
                         productId: '{{ old('product_id', '') }}',
                         products: {{ json_encode($produkKerupuk->map(fn($p) => ['id' => (string) $p->id, 'modal' => (int) ($p->harga_modal ?? 0), 'stok' => (int) $p->stok])) }},
                         get invalidStok() {
                             return (Number(this.sisa) + Number(this.retur)) > Number(this.titipLalu);
                         },
                         get jumlahLaku() {
                             return Math.max(0, Number(this.titipLalu) - Number(this.sisa) - Number(this.retur));
                         },
                         get totalTagihan() {
                             return this.jumlahLaku * Number(this.harga);
                         },
                         onProductChange() {
                             const found = this.products.find(p => p.id === this.productId);
                             if (found && found.modal > 0) {
                                 this.modal = found.modal;
                             }
                         },
                         rp(n) {
                             return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
                         }
                     }">
                    <form method="POST" action="{{ route('admin.titip_kerupuk.kunjungan.store', $warung) }}" class="space-y-5">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Tanggal Kunjungan</label>
                                <input type="date" name="tanggal_kunjungan" value="{{ old('tanggal_kunjungan', now('Asia/Jakarta')->toDateString()) }}" required
                                       class="w-full px-4 py-3 rounded-xl border border-slate-200 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Produk Kerupuk di Toko (Opsional)</label>
                                <select name="product_id" x-model="productId" @change="onProductChange()"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm">
                                    <option value="">— Tanpa Potong Stok Produk —</option>
                                    @foreach($produkKerupuk as $prod)
                                        <option value="{{ $prod->id }}">
                                            [{{ $prod->category?->divisiLabel() ?? 'Produk' }}] {{ $prod->nama }} (Stok: {{ $prod->stok }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- 3 Angka Utama: Titipan Lalu, Sisa, Retur --}}
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-4">
                            <p class="text-xs font-extrabold text-slate-600 uppercase tracking-wider">1. Hitung Penjualan Minggu Ini</p>
                            <div class="grid grid-cols-3 gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-500 mb-1">Titipan Lalu</label>
                                    <input type="number" name="titip_sebelumnya" x-model.number="titipLalu" min="0" required
                                           class="w-full px-3 py-3 rounded-xl border border-slate-200 bg-white text-center text-base font-extrabold text-slate-800">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-blue-600 mb-1">Sisa Hari Ini *</label>
                                    <input type="number" name="sisa_stok" x-model.number="sisa" min="0" required
                                           class="w-full px-3 py-3 rounded-xl border-2 border-blue-400 bg-white text-center text-base font-extrabold text-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-500 mb-1">Rusak/Retur</label>
                                    <input type="number" name="rusak_retur" x-model.number="retur" min="0"
                                           class="w-full px-3 py-3 rounded-xl border border-slate-200 bg-white text-center text-base font-extrabold text-slate-700">
                                </div>
                            </div>

                            <div x-show="invalidStok" class="bg-red-50 border border-red-200 text-red-700 px-3.5 py-2.5 rounded-xl text-xs font-bold">
                                Sisa + Rusak/Retur melebihi Titipan Lalu! Periksa lagi angkanya.
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-500 mb-1">Harga Setor per pcs (Rp)</label>
                                    <input type="number" name="harga_satuan" x-model.number="harga" min="0" required
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm font-bold">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-500 mb-1">Modal per pcs (Rp, opsional)</label>
                                    <input type="number" name="harga_modal_satuan" x-model.number="modal" min="0"
                                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-sm">
                                </div>
                            </div>

                            {{-- Ringkasan Hitungan Otomatis --}}
                            <div class="bg-blue-600 text-white rounded-2xl p-4 flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-[11px] uppercase tracking-wider text-blue-200 font-bold">Terjual Minggu Ini</p>
                                    <p class="text-2xl font-extrabold" x-text="jumlahLaku + ' pcs'"></p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[11px] uppercase tracking-wider text-blue-200 font-bold">Total Tagihan Warung</p>
                                    <p class="text-2xl font-extrabold" x-text="rp(totalTagihan)"></p>
                                </div>
                            </div>
                        </div>

                        {{-- Pembayaran --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">2. Status Pembayaran Tagihan</label>
                            <div class="grid grid-cols-3 gap-2.5">
                                <label :class="bayar === 'cash' ? 'border-emerald-500 bg-emerald-50 ring-2 ring-emerald-500/20' : 'border-slate-200'"
                                       class="p-3 rounded-xl border cursor-pointer text-center transition">
                                    <input type="radio" name="metode_bayar" value="cash" x-model="bayar" class="sr-only">
                                    <span class="text-xs font-extrabold text-slate-900 block">Cash</span>
                                    <span class="text-[10px] text-slate-400">Lunas tunai</span>
                                </label>
                                <label :class="bayar === 'transfer' ? 'border-sky-500 bg-sky-50 ring-2 ring-sky-500/20' : 'border-slate-200'"
                                       class="p-3 rounded-xl border cursor-pointer text-center transition">
                                    <input type="radio" name="metode_bayar" value="transfer" x-model="bayar" class="sr-only">
                                    <span class="text-xs font-extrabold text-slate-900 block">Transfer</span>
                                    <span class="text-[10px] text-slate-400">Lunas TF</span>
                                </label>
                                <label :class="bayar === 'hutang' ? 'border-amber-500 bg-amber-50 ring-2 ring-amber-500/20' : 'border-slate-200'"
                                       class="p-3 rounded-xl border cursor-pointer text-center transition">
                                    <input type="radio" name="metode_bayar" value="hutang" x-model="bayar" class="sr-only">
                                    <span class="text-xs font-extrabold text-slate-900 block">Belum Bayar</span>
                                    <span class="text-[10px] text-slate-400">Masuk Piutang</span>
                                </label>
                            </div>
                        </div>

                        {{-- Titip Baru Hari Ini --}}
                        <div class="p-4 rounded-2xl bg-indigo-50/60 border border-indigo-100 space-y-3">
                            <p class="text-xs font-extrabold text-indigo-900 uppercase tracking-wider">3. Titip Baru Hari Ini (Untuk Minggu Depan)</p>
                            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                <input type="number" name="titip_baru" x-model.number="titipBaru" min="0" required
                                       class="w-full sm:w-40 px-4 py-3 rounded-xl border border-indigo-200 bg-white text-center text-lg font-extrabold text-indigo-800">
                                <p class="text-xs text-indigo-700 leading-relaxed">
                                    Jatah standar warung ini: <strong>{{ $warung->jatah_default }} pcs</strong>. Angka ini otomatis menjadi <em>Titipan Lalu</em> pada kunjungan minggu depan.
                                </p>
                            </div>
                            <label x-show="productId !== ''" class="flex items-center gap-2 text-xs font-bold text-indigo-900 pt-1 cursor-pointer">
                                <input type="checkbox" name="potong_stok" value="1" checked class="rounded border-indigo-300 text-indigo-600">
                                Potong stok produk kerupuk di toko sejumlah titip baru (<span x-text="titipBaru + ' pcs'"></span>)
                            </label>
                        </div>

                        {{-- Catatan --}}
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Catatan (Opsional)</label>
                            <textarea name="catatan" rows="2" placeholder="Misal: Minta tambah rasa pedas minggu depan..."
                                      class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm resize-none">{{ old('catatan') }}</textarea>
                        </div>

                        <div class="flex gap-3 pt-2">
                            <button type="submit" :disabled="invalidStok"
                                    class="flex-1 bg-blue-600 hover:bg-blue-700 disabled:bg-slate-300 text-white py-3.5 rounded-xl text-sm font-bold shadow-md shadow-blue-500/20 transition">
                                Simpan Kunjungan
                            </button>
                            <a href="{{ route('admin.titip_kerupuk.index') }}"
                               class="px-6 py-3.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-sm font-bold transition">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>

                {{-- Riwayat Terakhir Warung Ini --}}
                @if($riwayatWarung->isNotEmpty())
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-slate-100">
                            <h3 class="text-sm font-bold text-slate-900">Riwayat Kunjungan Terakhir — {{ $warung->nama_warung }}</h3>
                        </div>
                        <div class="divide-y divide-slate-100 text-xs">
                            @foreach($riwayatWarung as $r)
                                <div class="px-6 py-3.5 flex items-center justify-between gap-3">
                                    <div>
                                        <p class="font-bold text-slate-800">{{ $r->tanggal_kunjungan->format('d M Y') }} · Laku {{ $r->jumlah_laku }}/{{ $r->titip_sebelumnya }} pcs</p>
                                        <p class="text-slate-400">Sisa {{ $r->sisa_stok }}, Retur {{ $r->rusak_retur }}, Titip baru {{ $r->titip_baru }} pcs</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-extrabold text-blue-700">Rp {{ number_format($r->total_tagihan, 0, ',', '.') }}</p>
                                        <span class="text-[10px] font-bold {{ $r->status_bayar === 'belum_lunas' ? 'text-amber-600' : 'text-emerald-600' }}">
                                            {{ $r->status_bayar === 'belum_lunas' ? 'Belum Lunas' : 'Lunas (' . ucfirst($r->metode_bayar) . ')' }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

            </main>
        </div>
    </div>
</body>
</html>
