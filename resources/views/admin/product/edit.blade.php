<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk — {{ $storeSetting->nama_toko ?? 'Rizal Cell' }}</title>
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
                        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Edit Produk</h2>
                        <p class="text-sm text-slate-500 mt-1">Ubah data produk <span class="font-semibold text-slate-700">{{ $product->nama }}</span>.</p>
                    </div>

                    {{-- Form Card --}}
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 sm:p-8"
                         x-data="{
                             tipeProduk: '{{ old('tipe_produk', $product->tipe_produk ?? 'fisik') }}',
                             hargaJual: {{ (int) old('harga', $product->harga) }},
                             hargaModal: {{ (int) old('harga_modal', $product->harga_modal ?? 0) }},
                             get estimasiLaba() { return (Number(this.hargaJual) || 0) - (Number(this.hargaModal) || 0); }
                         }">
                        <form method="POST" action="{{ route('admin.product.update', $product) }}" enctype="multipart/form-data" class="space-y-5">
                            @csrf @method('PUT')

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

                            {{-- Kategori (Alpine.js Custom Dropdown) --}}
                            @php
                                // Logika PHP untuk mencari nama kategori yang sedang terpilih (baik dari database saat edit, atau dari old() saat error validasi)
                                $oldCategoryId = old('category_id', $product->category_id ?? '');
                                $oldCategoryName = 'Pilih Kategori';

                                if ($oldCategoryId) {
                                    $selectedCat = $categories->firstWhere('id', $oldCategoryId);
                                    if ($selectedCat) {
                                        $oldCategoryName = $selectedCat->nama;
                                    }
                                }
                            @endphp

                            <div class="relative"
                                x-data="{
                                    open: false,
                                    selectedId: '{{ $oldCategoryId }}',
                                    selectedName: '{{ $oldCategoryName }}',
                                    selectOption(id, name) {
                                        this.selectedId = id;
                                        this.selectedName = name;
                                        this.open = false;
                                    }
                                }">

                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Kategori</label>

                                {{-- Hidden Input: Ini yang akan dikirim ke Laravel Backend --}}
                                <input type="hidden" name="category_id" :value="selectedId" required>

                                {{-- Tombol Utama Dropdown --}}
                                <button type="button"
                                        @click="open = !open"
                                        @click.away="open = false"
                                        class="w-full px-4 py-3 rounded-xl border flex items-center justify-between transition-all duration-200 focus:outline-none"
                                        :class="open ? 'border-blue-500 ring-4 ring-blue-50 bg-white' : 'border-slate-200 bg-white hover:border-blue-300'">

                                    <span class="text-sm font-medium"
                                        :class="selectedId ? 'text-slate-700' : 'text-slate-400'"
                                        x-text="selectedName">
                                    </span>

                                    {{-- Ikon Panah Berputar --}}
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                        class="w-4 h-4 text-slate-400 transition-transform duration-200"
                                        :class="open ? 'rotate-180 text-blue-500' : ''"
                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                {{-- List Menu Dropdown --}}
                                <div x-show="open"
                                    x-transition:enter="transition ease-out duration-150"
                                    x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                    x-transition:leave="transition ease-in duration-100"
                                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                    x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                                    class="absolute z-50 w-full mt-2 bg-white border border-slate-100 rounded-xl shadow-xl py-1.5 max-h-60 overflow-y-auto"
                                    style="display: none;">

                                    @foreach($categories as $category)
                                        <button type="button"
                                                @click="selectOption('{{ $category->id }}', '[{{ $category->divisiLabel() }}] {{ $category->nama }}')"
                                                class="w-full text-left px-4 py-2.5 text-sm transition-colors flex items-center justify-between"
                                                :class="selectedId == '{{ $category->id }}' ? 'bg-blue-50 text-blue-700 font-bold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'">

                                            <span class="flex items-center gap-2">
                                                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded border {{ $category->divisiBadgeClass() }}">{{ $category->divisiLabel() }}</span>
                                                <span>{{ $category->nama }}</span>
                                            </span>

                                            {{-- Ikon Ceklis muncul jika kategori ini sedang dipilih --}}
                                            <svg x-show="selectedId == '{{ $category->id }}'"
                                                xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" style="display: none;">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </button>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Nama Produk --}}
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Nama Produk</label>
                                <input type="text" name="nama" value="{{ old('nama', $product->nama) }}" required
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm transition">
                            </div>

                            {{-- Deskripsi --}}
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">
                                    Deskripsi <span class="text-slate-300 font-normal lowercase normal-case">(opsional)</span>
                                </label>
                                <textarea name="deskripsi" rows="3"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm transition resize-none">{{ old('deskripsi', $product->deskripsi) }}</textarea>
                            </div>

                            {{-- Harga Jual, Modal & Satuan --}}
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Harga Jual (Rp)</label>
                                    <input type="number" name="harga" x-model="hargaJual" value="{{ old('harga', $product->harga) }}" required min="0"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm transition">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Harga Modal (Rp)</label>
                                    <input type="number" name="harga_modal" x-model="hargaModal" value="{{ old('harga_modal', $product->harga_modal ?? 0) }}" min="0"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm transition">
                                    <p class="text-[11px] mt-1" :class="estimasiLaba >= 0 ? 'text-emerald-600 font-semibold' : 'text-red-500 font-semibold'">
                                        Estimasi Laba: <span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(estimasiLaba)"></span>
                                    </p>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Satuan</label>
                                    <select name="satuan" required
                                        class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                        @foreach(\App\Models\Product::SATUAN_OPTIONS as $key => $label)
                                            <option value="{{ $key }}" {{ old('satuan', $product->satuan ?? 'pcs') === $key ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- Stok & Stok Minimum (Khusus Barang Fisik) --}}
                            <div x-show="tipeProduk === 'fisik'" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Stok</label>
                                    <input type="number" name="stok" value="{{ old('stok', $product->stok) }}" :required="tipeProduk === 'fisik'" min="0"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm transition">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Batas Stok Minimum</label>
                                    <input type="number" name="stok_minimum" value="{{ old('stok_minimum', $product->stok_minimum) }}" :required="tipeProduk === 'fisik'" min="0"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm transition">
                                </div>
                            </div>

                            {{-- Foto Produk (Upload File atau Paste Link Gambar + Live Preview) --}}
                            @php
                                $existingIsExternalUrl = $product->foto && (str_starts_with($product->foto, 'http://') || str_starts_with($product->foto, 'https://')) && !str_contains($product->foto, 'cloudinary.com');
                            @endphp
                            <div x-data="{
                                    fotoMode: '{{ old('foto_url') || $existingIsExternalUrl ? 'url' : 'file' }}',
                                    fotoUrl: '{{ addslashes(old('foto_url', $existingIsExternalUrl ? $product->foto : '')) }}',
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
                                    <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest">Foto Produk</label>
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

                                @if($product->foto)
                                    <div class="flex items-center gap-4 p-3 bg-slate-50 rounded-xl border border-slate-100">
                                        <img src="{{ $product->foto_url }}" class="w-14 h-14 rounded-xl object-cover border border-slate-200 bg-white shrink-0">
                                        <p class="text-xs text-slate-500">Foto saat ini. Upload file baru atau tempel link gambar baru untuk mengganti.</p>
                                    </div>
                                @endif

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

                                <div x-show="fotoMode === 'url'" style="display: none;">
                                    <input type="url" name="foto_url" x-model="fotoUrl" @input="imgError = false"
                                           placeholder="Tempel link gambar (Copy Image Address)... Contoh: https://..."
                                           class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                    @error('foto_url')
                                        <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div x-show="(fotoMode === 'file' && filePreview) || (fotoMode === 'url' && fotoUrl.trim() !== '')"
                                     class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-center gap-4" style="display: none;">
                                    <img :src="fotoMode === 'file' ? filePreview : fotoUrl"
                                         @load="imgError = false"
                                         @error="imgError = true"
                                         x-show="!imgError"
                                         class="w-16 h-16 rounded-xl object-cover border border-slate-200 bg-white shrink-0">
                                    <div x-show="imgError" class="text-xs text-red-600 font-semibold">
                                        ⚠️ Gambar gagal dimuat dari link ini. Coba link lain atau Upload File.
                                    </div>
                                    <div x-show="!imgError" class="text-xs text-emerald-700 font-semibold">
                                        ✓ Preview gambar siap disimpan.
                                    </div>
                                </div>
                            </div>

                            {{-- Toggle Aktif --}}
                            <div class="flex items-center gap-3 p-4 bg-slate-50 rounded-xl border border-slate-100">
                                <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                    <input type="checkbox" name="is_aktif" id="is_aktif"
                                        {{ old('is_aktif', $product->is_aktif) ? 'checked' : '' }}
                                        class="sr-only peer">
                                    <div class="w-10 h-6 bg-slate-200 peer-focus:ring-2 peer-focus:ring-blue-500 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                </label>
                                <label for="is_aktif" class="text-sm font-semibold text-slate-700 cursor-pointer">
                                    Produk Aktif
                                </label>
                                <span class="text-xs text-slate-400">(tampil di katalog pelanggan)</span>
                            </div>

                            {{-- Actions --}}
                            <div class="border-t border-slate-100 pt-5 flex gap-3">
                                <button type="submit"
                                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition shadow-md shadow-blue-500/20 text-sm">
                                    Update Produk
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
