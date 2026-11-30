<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk — {{ $storeSetting->nama_toko ?? 'Rizal Cell' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen text-slate-800 antialiased">
    <div class="flex h-screen overflow-hidden">
        <x-sidebar-admin/>
        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
            <x-navbar-admin/>

            <main class="p-6 md:p-8 animate-page-load">
                <div class="max-w-2xl mx-auto">

                    {{-- Header --}}
                    <div class="mb-6">
                        <a href="{{ route('admin.product.index') }}"
                           class="inline-flex items-center gap-1.5 text-sm text-slate-500 hover:text-blue-600 font-medium transition mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                            </svg>
                            Kembali ke Daftar Produk
                        </a>
                        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Tambah Produk Baru</h2>
                        <p class="text-sm text-slate-500 mt-1">Daftarkan produk ATK, Kerupuk, Voucher Fisik, atau daftar tarif Konter.</p>
                    </div>

                    {{-- Form Card --}}
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 md:p-8"
                         x-data="{
                             tipeProduk: '{{ old('tipe_produk', 'fisik') }}',
                             hargaJual: {{ (int) old('harga', 0) }},
                             hargaModal: {{ (int) old('harga_modal', 0) }},
                             get estimasiLaba() { return (Number(this.hargaJual) || 0) - (Number(this.hargaModal) || 0); }
                         }">
                        <form method="POST" action="{{ route('admin.product.store') }}" enctype="multipart/form-data" class="space-y-5">
                            @csrf

                            {{-- Tipe Produk --}}
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Tipe Produk</label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="tipe_produk" value="fisik" x-model="tipeProduk" class="sr-only peer">
                                        <div class="p-3.5 rounded-xl border border-slate-200 peer-checked:border-blue-600 peer-checked:bg-blue-50/60 transition">
                                            <p class="text-sm font-bold text-slate-800">Barang Fisik (Ber-stok)</p>
                                            <p class="text-[11px] text-slate-500 mt-0.5">ATK, Kerupuk, Voucher Fisik yang stoknya dihitung.</p>
                                        </div>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="tipe_produk" value="layanan_konter" x-model="tipeProduk" class="sr-only peer">
                                        <div class="p-3.5 rounded-xl border border-slate-200 peer-checked:border-purple-600 peer-checked:bg-purple-50/60 transition">
                                            <p class="text-sm font-bold text-slate-800">Layanan Konter (Tanpa Stok)</p>
                                            <p class="text-[11px] text-slate-500 mt-0.5">Daftar harga Pulsa, Token, Top-up & Transfer (Sagara/EDC).</p>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            {{-- Kategori (Kustom dengan Alpine.js) --}}
                            <div x-data="{
                                open: false,
                                selectedId: '{{ old('category_id') }}',
                                selectedNama: '{{ old('category_id') ? $categories->firstWhere('id', old('category_id'))->nama : '— Pilih Kategori —' }}'
                            }"
                            class="relative"
                            @click.outside="open = false">

                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Kategori</label>

                                {{-- Elemen Select Asli (Disembunyikan, untuk kirim data form ke Laravel) --}}
                                <select name="category_id" required class="hidden">
                                    <option value="">— Pilih Kategori —</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" :selected="selectedId == {{ $category->id }}"></option>
                                    @endforeach
                                </select>

                                {{-- Tombol Dropdown yang Terlihat oleh User --}}
                                <button type="button" @click="open = !open"
                                    class="w-full flex items-center justify-between px-4 py-3 rounded-xl border bg-white text-sm text-slate-700 transition duration-200 focus:outline-none focus:ring-2 focus:ring-blue-500
                                    @error('category_id') border-red-400 ring-2 ring-red-200 @else border-slate-200 @enderror">
                                    <span x-text="selectedNama" :class="selectedId ? 'text-slate-800 font-medium' : 'text-slate-400'"></span>

                                    {{-- Icon Panah Reaktif (Berputar saat dropdown terbuka) --}}
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"
                                        class="w-4 h-4 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180 text-blue-500' : ''">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </button>

                                {{-- Menu List Pilihan (Muncul dengan Animasi Memudar & Bergeser Halus) --}}
                                <div x-show="open"
                                    x-transition:enter="transition ease-out duration-200"
                                    x-transition:enter-start="opacity-0 transform scale-95 -translate-y-2"
                                    x-transition:enter-end="opacity-100 transform scale-100 translate-y-0"
                                    x-transition:leave="transition ease-in duration-150"
                                    x-transition:leave-start="opacity-100 transform scale-100 translate-y-0"
                                    x-transition:leave-end="opacity-0 transform scale-95 -translate-y-2"
                                    class="absolute z-30 mt-2 w-full bg-white border border-slate-100 rounded-xl shadow-xl max-h-60 overflow-y-auto p-1.5 space-y-0.5 focus:outline-none"
                                    style="display: none;">

                                    {{-- Opsi Default / Kosong --}}
                                    <button type="button" @click="selectedId = ''; selectedNama = '— Pilih Kategori —'; open = false"
                                        class="w-full text-left px-3 py-2.5 rounded-lg text-xs font-semibold uppercase tracking-wider text-slate-400 hover:bg-slate-50 transition">
                                        — Batalkan Pilihan —
                                    </button>

                                    {{-- Looping Kategori dari Database --}}
                                    @foreach($categories as $category)
                                        <button type="button"
                                            @click="selectedId = '{{ $category->id }}'; selectedNama = '[{{ $category->divisiLabel() }}] {{ $category->nama }}'; open = false"
                                            class="w-full text-left px-4 py-2.5 rounded-lg text-sm transition flex items-center justify-between"
                                            :class="selectedId == '{{ $category->id }}' ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-600 hover:bg-slate-50'">

                                            <span class="flex items-center gap-2">
                                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded border {{ $category->divisiBadgeClass() }}">{{ $category->divisiLabel() }}</span>
                                                <span>{{ $category->nama }}</span>
                                            </span>

                                            {{-- Icon Checkmark jika opsi ini sedang terpilih --}}
                                            <svg x-show="selectedId == '{{ $category->id }}'" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-4 h-4 text-blue-600">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                            </svg>
                                        </button>
                                    @endforeach
                                </div>

                                {{-- Tampilan Error Laravel Validation --}}
                                @error('category_id')
                                    <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 shrink-0">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                        </svg>
                                        <span>{{ $message }}</span>
                                    </p>
                                @enderror
                            </div>

                            {{-- Nama Produk --}}
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Nama Produk</label>
                                <input type="text" name="nama" value="{{ old('nama') }}" required
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm transition @error('nama') border-red-400 ring-2 ring-red-200 @enderror"
                                    placeholder="Contoh: Pulpen Gel Zebra Piccolo">

                                {{-- INFORMASI FORMAT PENGISIAN BARU --}}
                                <div class="mt-1.5 flex items-start gap-1 text-[11px] text-slate-400 leading-normal">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 text-blue-500 shrink-0 mt-0.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 111.083 1.083l-.02.041m-1.104-1.104l.02-.041m1.104 1.104l-.041.02M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25s-7.5-4.108-7.5-11.25a7.5 7.5 0 1115 0z" />
                                    </svg>
                                    <span>Format standar: <strong class="text-slate-600">Nama Barang + Merk + Spesifikasi/Ukuran</strong> (Contoh: <span class="italic">Kertas HVS A4 80gr PaperOne</span> atau <span class="italic">Buku Tulis Sidu 38 Lembar</span>).</span>
                                </div>

                                @error('nama')
                                    <p class="text-red-500 text-xs mt-1.5 flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-3.5 h-3.5 shrink-0">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                                        </svg>
                                        <span>{{ $message }}</span>
                                    </p>
                                @enderror
                            </div>

                            {{-- Deskripsi --}}
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">
                                    Deskripsi <span class="text-slate-300 font-normal lowercase normal-case">(opsional)</span>
                                </label>
                                <textarea name="deskripsi" rows="3"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm transition resize-none"
                                    placeholder="Deskripsi singkat produk...">{{ old('deskripsi') }}</textarea>
                            </div>

                            {{-- Harga Jual, Modal & Satuan --}}
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Harga Jual (Rp)</label>
                                    <input type="number" name="harga" x-model="hargaJual" value="{{ old('harga') }}" required min="0"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm transition @error('harga') border-red-400 ring-2 ring-red-200 @enderror"
                                        placeholder="5000">
                                    @error('harga')
                                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Harga Modal (Rp)</label>
                                    <input type="number" name="harga_modal" x-model="hargaModal" value="{{ old('harga_modal', 0) }}" min="0"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm transition"
                                        placeholder="3500">
                                    <p class="text-[11px] mt-1" :class="estimasiLaba >= 0 ? 'text-emerald-600 font-semibold' : 'text-red-500 font-semibold'">
                                        Estimasi Laba: <span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(estimasiLaba)"></span>
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Satuan</label>
                                    <select name="satuan" required
                                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                        @foreach(\App\Models\Product::SATUAN_OPTIONS as $key => $label)
                                            <option value="{{ $key }}" {{ old('satuan', 'pcs') === $key ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Stok & Stok Minimum (Hanya untuk Barang Fisik) --}}
                            <div x-show="tipeProduk === 'fisik'" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Stok Awal</label>
                                    <input type="number" name="stok" value="{{ old('stok', 0) }}" :required="tipeProduk === 'fisik'" min="0"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm transition @error('stok') border-red-400 ring-2 ring-red-200 @enderror"
                                        placeholder="10">
                                    @error('stok')
                                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Batas Stok Minimum</label>
                                    <input type="number" name="stok_minimum" value="{{ old('stok_minimum', 5) }}" :required="tipeProduk === 'fisik'" min="0"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm transition"
                                        placeholder="5">
                                    <p class="text-[11px] text-slate-400 mt-1">Peringatan muncul jika stok ≤ angka ini.</p>
                                </div>
                            </div>

                            {{-- Foto Produk (Upload File atau Paste Link Gambar + Live Preview) --}}
                            <div x-data="{
                                    fotoMode: '{{ old('foto_url') ? 'url' : 'file' }}',
                                    fotoUrl: '{{ old('foto_url', '') }}',
                                    filePreview: '',
                                    imgError: false,
                                    onFileChange(e) {
                                        const file = e.target.files[0];
                                        if (file) {
                                            this.filePreview = URL.createObjectURL(file);
                                            this.imgError = false;
                                        } else {
                                            this.filePreview = '';
                                        }
                                    }
                                }"
                                class="space-y-3">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest">
                                        Foto Produk <span class="text-slate-300 font-normal normal-case">(opsional)</span>
                                    </label>
                                    <div class="inline-flex rounded-xl bg-slate-100 p-1 text-xs font-bold">
                                        <button type="button" @click="fotoMode = 'file'; imgError = false;"
                                                :class="fotoMode === 'file' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                                                class="px-3 py-1.5 rounded-lg transition">
                                            Upload File
                                        </button>
                                        <button type="button" @click="fotoMode = 'url'; imgError = false;"
                                                :class="fotoMode === 'url' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                                                class="px-3 py-1.5 rounded-lg transition">
                                            Paste Link Gambar
                                        </button>
                                    </div>
                                </div>

                                {{-- Mode 1: Upload File --}}
                                <div x-show="fotoMode === 'file'">
                                    <input type="file" name="foto" accept="image/*" @change="onFileChange($event)"
                                        class="w-full text-sm text-slate-500
                                            file:mr-4 file:py-2.5 file:px-4
                                            file:rounded-xl file:border-0
                                            file:bg-blue-50 file:text-blue-700 file:font-semibold
                                            hover:file:bg-blue-100 file:transition">
                                    @error('foto')
                                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Mode 2: Paste Link URL --}}
                                <div x-show="fotoMode === 'url'" style="display: none;">
                                    <input type="url" name="foto_url" x-model="fotoUrl" @input="imgError = false"
                                           placeholder="Tempel link gambar (Copy Image Address)... Contoh: https://..."
                                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                    <p class="text-[11px] text-slate-400 mt-1">
                                        Klik kanan gambar di Google Images → <strong>Copy image address</strong> → Paste di sini.
                                    </p>
                                    @error('foto_url')
                                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Live Preview Gambar --}}
                                <div x-show="(fotoMode === 'file' && filePreview) || (fotoMode === 'url' && fotoUrl.trim() !== '')"
                                     class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-center gap-4" style="display: none;">
                                    <img :src="fotoMode === 'file' ? filePreview : fotoUrl"
                                         @load="imgError = false"
                                         @error="imgError = true"
                                         x-show="!imgError"
                                         class="w-16 h-16 rounded-xl object-cover border border-slate-200 bg-white shrink-0">
                                    <div x-show="imgError" class="text-xs text-red-600 font-semibold">
                                        ⚠️ Gambar gagal dimuat dari link ini (mungkin diblokir situs asalnya). Coba copy link gambar lain atau pakai Upload File.
                                    </div>
                                    <div x-show="!imgError" class="text-xs text-emerald-700 font-semibold">
                                        ✓ Preview gambar berhasil dimuat dan siap disimpan.
                                    </div>
                                </div>
                            </div>

                            {{-- Divider --}}
                            <div class="border-t border-slate-100 pt-5 flex gap-3">
                                <button type="submit"
                                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition shadow-md shadow-blue-500/20 text-sm">
                                    Simpan Produk
                                </button>
                                <a href="{{ route('admin.product.index') }}"
                                    class="flex-1 text-center bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-3 rounded-xl transition text-sm">
                                    Batal
                                </a>
                            </div>
                        </form>
                    </div>

                </div>
            </main>
        </div>
    </div>
</body>
</html>
