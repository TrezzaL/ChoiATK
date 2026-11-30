<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $storeSetting->nama_toko ?? 'Rizal Cell' }} — ATK, Konter Pulsa & Kerupuk Terlengkap</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body {
        }
        /* Custom animations & premium styling */
        .glass-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
        .radial-graph {
            background: radial-gradient(circle, rgba(239,246,255,1) 0%, rgba(219,234,254,0.5) 100%);
        }
    </style>
</head>
<body class="min-h-screen bg-[#F8FAFC] text-slate-800 antialiased selection:bg-blue-500 selection:text-white" x-data="{ mobileMenuOpen: false }">

    <header class="sticky top-0 z-50 w-full border-b border-slate-100 bg-white/80 backdrop-blur-md transition-all duration-300">
        <div class="mx-auto flex max-w-7xl items-center justify-between p-4 md:px-8">
            <a href="#" class="flex items-center gap-2.5 group">
                <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center font-extrabold text-lg shadow-md shadow-blue-500/20 group-hover:scale-105 transition-transform">
                    RC
                </div>
                <div class="text-left">
                    <span class="text-lg sm:text-xl font-extrabold tracking-tight text-slate-900 block leading-none">{{ $storeSetting->nama_toko ?? 'Rizal Cell' }}</span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-blue-600">ATK · Konter · Kerupuk</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-8">
                <a href="#" class="text-sm font-semibold text-blue-600 transition-colors">Home</a>
                <a href="#katalog" class="text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors">Katalog</a>
                <a href="#layanan" class="text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors">Tentang Kami</a>
                <a href="#testimoni" class="text-sm font-medium text-slate-600 hover:text-blue-600 transition-colors">Testimoni</a>
            </nav>

            <div class="hidden md:flex items-center gap-4">
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold text-slate-700 hover:text-blue-600 transition-colors">Dashboard</a>
                    @else
                        <a href="{{ route('pelanggan.dashboard') }}" class="text-sm font-semibold text-slate-700 hover:text-blue-600 transition-colors">Dashboard</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center justify-center rounded-full bg-red-50 hover:bg-red-100 text-red-600 px-5 py-2 text-sm font-semibold transition shadow-sm border border-red-100">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-slate-700 hover:text-blue-600 transition-colors">Login</a>
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 text-sm font-bold shadow-md shadow-blue-500/20 hover:shadow-lg transition duration-300">
                        Daftar
                    </a>
                @endauth
            </div>

            <button @click="mobileMenuOpen = !mobileMenuOpen" class="flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 md:hidden transition">
                <svg x-show="!mobileMenuOpen" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
                <svg x-show="mobileMenuOpen" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6" style="display: none;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div x-show="mobileMenuOpen" x-collapse class="border-t border-slate-100 bg-white md:hidden" style="display: none;">
            <div class="space-y-1 p-4">
                <a href="#" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-base font-semibold text-blue-600 bg-blue-50/50">Home</a>
                <a href="#katalog" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-50">Katalog</a>
                <a href="#layanan" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-50">Tentang Kami</a>
                <a href="#testimoni" @click="mobileMenuOpen = false" class="block rounded-lg px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-50">Testimoni</a>

                <div class="border-t border-slate-100 my-2 pt-2">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-50">Dashboard</a>
                        @else
                            <a href="{{ route('pelanggan.dashboard') }}" class="block rounded-lg px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-50">Dashboard</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="pt-1">
                            @csrf
                            <button type="submit" class="w-full text-left block rounded-lg px-3 py-2 text-base font-semibold text-red-600 hover:bg-red-50">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block rounded-lg px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-50">Login</a>
                        <a href="{{ route('register') }}" class="block mt-2 rounded-full bg-blue-600 text-center text-white px-3 py-2 text-base font-bold shadow-md shadow-blue-500/20 hover:bg-blue-700">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    <x-store-status-banner/>

    <section class="relative overflow-hidden pt-12 pb-24 md:pt-16 md:pb-32 bg-gradient-to-b from-blue-50/50 via-white to-[#F8FAFC]">
        <div class="mx-auto max-w-7xl px-4 md:px-8 relative z-10 text-center">

            <div data-aos="fade-up">
                <div class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 border border-emerald-100 px-4 py-1.5 mb-6 hover:scale-102 transition duration-300">
                    <span class="flex h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-xs font-bold text-emerald-700 tracking-wide uppercase">Pangauban Silih Asih & Griya Asih Pangauban</span>
                </div>

                <h1 class="mx-auto max-w-4xl text-4xl font-extrabold tracking-tight text-slate-900 sm:text-5xl md:text-6xl leading-[1.15] mb-8">
                    <span class="text-blue-600">ATK, Konter & Kerupuk</span><br>
                    Dalam Satu Toko.
                </h1>
            </div>

            <div class="mt-16 grid gap-8 sm:grid-cols-2 lg:grid-cols-3 max-w-6xl mx-auto text-left">

                <div data-aos="fade-up" data-aos-delay="100" class="glass-card rounded-[2.5rem] p-8 shadow-xl shadow-blue-100/30 flex flex-col justify-between hover:translate-y-[-4px] transition duration-300">
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-4">Best Sale</span>

                        <div class="space-y-6">
                            <div class="group">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="font-bold text-slate-800 group-hover:text-blue-600 transition">Kertas HVS A4</span>
                                    <span class="text-sm font-medium text-slate-400">Rp 46.000</span>
                                </div>
                                <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                                    <div class="bg-emerald-400 h-full rounded-full w-[85%]"></div>
                                </div>
                                <div class="flex justify-between text-[10px] text-slate-400 mt-1">
                                    <span>Tersedia</span>
                                    <span>Paling Dicari</span>
                                </div>
                            </div>

                            <div class="group">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="font-bold text-slate-800 group-hover:text-blue-600 transition">Pulpen Gel Zebra</span>
                                    <span class="text-sm font-medium text-slate-400">Rp 5.000</span>
                                </div>
                                <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                                    <div class="bg-emerald-400 h-full rounded-full w-[95%]"></div>
                                </div>
                                <div class="flex justify-between text-[10px] text-slate-400 mt-1">
                                    <span>Tersedia</span>
                                    <span>Hot Item</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div data-aos="fade-up" data-aos-delay="200" class="glass-card rounded-[2.5rem] p-8 shadow-xl shadow-blue-200/40 relative border-blue-100 hover:translate-y-[-4px] transition duration-300 flex flex-col justify-between">
                    <div>
                        <div class="inline-block rounded-full bg-blue-50 border border-blue-100 px-3.5 py-1 mb-6">
                            <span class="text-[10px] font-extrabold text-blue-600 uppercase tracking-widest">Dapatkan Diskon Menarik Hingga 30%</span>
                        </div>
                        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight leading-snug">
                            Solusi Terpadu untuk Kebutuhan ATK Anda.
                        </h3>
                    </div>

                    <div class="mt-8">
                        <a href="{{route('login')}}" class="w-full inline-flex items-center justify-center rounded-full bg-blue-600 hover:bg-blue-700 text-white py-3 text-sm font-bold shadow-md shadow-blue-500/20 transition-all duration-300">
                            Daftar & Beli
                        </a>

                        <div class="mt-6 flex items-center justify-between bg-slate-50 border border-slate-100 rounded-2xl p-4">
                            <div>
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Promo Hari Ini</span>
                                <span class="font-bold text-slate-800 text-sm">Paket Hemat Belajar</span>
                            </div>
                            <div class="text-right">
                                <span class="text-xs line-through text-slate-400 block">Rp 25.000</span>
                                <span class="text-sm font-extrabold text-blue-600">Rp 17.500</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div data-aos="fade-up" data-aos-delay="300" class="glass-card rounded-[2.5rem] p-8 shadow-xl shadow-blue-100/30 flex flex-col justify-between hover:translate-y-[-4px] transition duration-300">
                    <div>
                        <span class="text-xs font-bold text-slate-400 uppercase tracking-widest block mb-4">Penawaran Terbaik</span>

                        <div class="flex justify-center items-center my-4 relative">
                            <svg class="w-32 h-32 transform -rotate-90">
                                <circle cx="64" cy="64" r="50" stroke="#f1f5f9" stroke-width="12" fill="transparent" />
                                <circle cx="64" cy="64" r="50" stroke="#3b82f6" stroke-width="12" fill="transparent"
                                        stroke-dasharray="314.16" stroke-dashoffset="94.25" stroke-linecap="round" />
                            </svg>
                            <div class="absolute flex flex-col items-center justify-center">
                                <span class="text-2xl font-extrabold text-slate-900">70%</span>
                                <span class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Terjual</span>
                            </div>
                        </div>

                        <p class="text-xs text-slate-500 text-center leading-relaxed mt-4">
                            Miliki alat tulis berkualitas dengan harga paling bersaing untuk kantor dan sekolah.
                        </p>
                    </div>

                    <div class="mt-6 flex justify-center">
                        <a href="#katalog" class="inline-flex items-center gap-1 text-sm font-extrabold text-blue-600 hover:text-blue-700 group transition">
                            See More
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 group-hover:translate-x-1 transition-transform">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <div class="absolute top-[20%] left-[-10%] w-96 h-96 bg-blue-400/10 rounded-full blur-[120px] pointer-events-none"></div>
        <div class="absolute bottom-[10%] right-[-10%] w-96 h-96 bg-emerald-400/10 rounded-full blur-[120px] pointer-events-none"></div>
    </section>

    @php
        $waToko = $storeSetting?->whatsappClean() ?: '6281213192110';
        $areaList = $storeSetting?->areaAntarList() ?? ['Pangauban Silih Asih', 'Griya Asih Pangauban'];
        $statusAntarNow = $storeSetting?->statusAntarSaatIni() ?? ['bisa_antar' => true, 'pesan' => ''];
        $minBelanjaAntar = $storeSetting?->min_belanja_antar ?? 10000;
        $namaTokoPublik = $storeSetting->nama_toko ?? 'Rizal Cell';
    @endphp

    <script>
        window.katalogPublik = function () {
            return {
                products: @json($products),
                categories: @json($categories),
                tokoBuka: {{ ($storeSetting->is_toko_buka ?? true) ? 'true' : 'false' }},
                antarAktif: {{ ($storeSetting->is_antar_aktif ?? true) ? 'true' : 'false' }},
                minBelanjaAntar: {{ (int) $minBelanjaAntar }},
                areaList: @json($areaList),
                waToko: @json($waToko),
                namaToko: @json($namaTokoPublik),
                statusAntarPesan: @json($statusAntarNow['pesan'] ?? ''),
                activeDivisi: 'semua',
                activeCategory: 'Semua',
                search: '',
                currentPage: 1,
                itemsPerPage: 8,

                cart: [],
                drawerOpen: false,
                submitting: false,
                formError: '',
                successData: null,
                form: {
                    nama_pembeli: @json(auth()->check() ? auth()->user()->name : ''),
                    no_hp_pembeli: @json(auth()->check() ? (auth()->user()->phone ?? '') : ''),
                    tipe_penyerahan: 'ambil',
                    area_perumahan: @json($areaList[0] ?? 'Pangauban Silih Asih'),
                    alamat_antar: @json(auth()->check() ? (auth()->user()->alamat ?? '') : ''),
                    metode_bayar: 'cash',
                    catatan: ''
                },

                init() {
                    this.initCart();
                    this.$watch('activeDivisi', () => {
                        this.activeCategory = 'Semua';
                        this.currentPage = 1;
                    });
                    this.$watch('activeCategory', () => {
                        this.currentPage = 1;
                    });
                    this.$watch('search', () => {
                        this.currentPage = 1;
                    });
                    this.$watch('cartTotal', () => {
                        if (!this.bisaAntar && this.form.tipe_penyerahan === 'antar') {
                            this.form.tipe_penyerahan = 'ambil';
                        }
                    });
                },
                initCart() {
                    try {
                        const saved = JSON.parse(localStorage.getItem('rizal_cell_cart') || '[]');
                        if (Array.isArray(saved)) {
                            this.cart = saved.filter(item => this.products.some(p => p.id === item.id));
                        }
                    } catch (e) {
                        this.cart = [];
                    }
                },
                saveCart() {
                    localStorage.setItem('rizal_cell_cart', JSON.stringify(this.cart));
                },
                cartItem(productId) {
                    return this.cart.find(i => i.id === productId);
                },
                addToCart(p) {
                    if (!this.tokoBuka) return;
                    const existing = this.cartItem(p.id);
                    if (existing) {
                        if (p.tipe_produk === 'layanan_konter' || existing.qty < p.stok) {
                            existing.qty++;
                        }
                    } else {
                        this.cart.push({
                            id: p.id,
                            nama: p.nama,
                            harga: p.harga,
                            satuan: p.satuan || 'pcs',
                            stok: p.stok,
                            qty: 1
                        });
                    }
                    this.saveCart();
                },
                incQty(item) {
                    if (item.qty < item.stok) {
                        item.qty++;
                        this.saveCart();
                    }
                },
                decQty(item) {
                    if (item.qty > 1) {
                        item.qty--;
                    } else {
                        this.cart = this.cart.filter(i => i.id !== item.id);
                    }
                    this.saveCart();
                },
                removeFromCart(id) {
                    this.cart = this.cart.filter(i => i.id !== id);
                    this.saveCart();
                },
                get cartCount() {
                    return this.cart.reduce((sum, i) => sum + i.qty, 0);
                },
                get cartTotal() {
                    return this.cart.reduce((sum, i) => sum + (i.harga * i.qty), 0);
                },
                get bisaAntar() {
                    return this.tokoBuka && this.antarAktif && this.cartTotal >= this.minBelanjaAntar;
                },
                waKonterLink(p) {
                    const text = 'Halo ' + this.namaToko + ', saya mau order layanan konter: ' + p.nama + ' (' + this.formatHarga(p.harga) + ').';
                    return 'https://wa.me/' + this.waToko + '?text=' + encodeURIComponent(text);
                },
                async submitOrderWa() {
                    this.formError = '';
                    if (this.cart.length === 0) {
                        this.formError = 'Keranjang masih kosong.';
                        return;
                    }
                    if (this.form.tipe_penyerahan === 'antar' && !this.bisaAntar) {
                        this.formError = 'Minimal belanja untuk layanan antar adalah ' + this.formatHarga(this.minBelanjaAntar) + '.';
                        return;
                    }
                    this.submitting = true;
                    try {
                        const csrfMeta = document.querySelector('meta[name="csrf-token"]');
                        const res = await fetch(@json(route('public.order.store')), {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfMeta ? csrfMeta.content : ''
                            },
                            body: JSON.stringify({
                                ...this.form,
                                items: this.cart.map(i => ({ product_id: i.id, quantity: i.qty }))
                            })
                        });
                        const data = await res.json();
                        if (!res.ok || !data.success) {
                            this.formError = data.message || (data.errors ? Object.values(data.errors).flat()[0] : 'Gagal memproses pesanan.');
                            return;
                        }
                        this.cart = [];
                        this.saveCart();
                        this.successData = data;
                        window.open(data.whatsapp_url, '_blank');
                    } catch (err) {
                        this.formError = 'Terjadi gangguan jaringan. Silakan coba lagi.';
                    } finally {
                        this.submitting = false;
                    }
                },
                get filteredCategories() {
                    if (this.activeDivisi === 'semua') return this.categories;
                    return this.categories.filter(c => (c.divisi || 'atk') === this.activeDivisi);
                },
                get filteredProducts() {
                    return this.products.filter(p => {
                        const divisiProduk = (p.category && p.category.divisi) ? p.category.divisi : 'atk';
                        const matchesDivisi = this.activeDivisi === 'semua' || divisiProduk === this.activeDivisi;
                        const matchesSearch = p.nama.toLowerCase().includes(this.search.toLowerCase());
                        const matchesCategory = this.activeCategory === 'Semua' || (p.category && p.category.nama === this.activeCategory);
                        return matchesDivisi && matchesSearch && matchesCategory;
                    });
                },
                get paginatedProducts() {
                    const start = (this.currentPage - 1) * this.itemsPerPage;
                    return this.filteredProducts.slice(start, start + this.itemsPerPage);
                },
                get totalPages() {
                    return Math.ceil(this.filteredProducts.length / this.itemsPerPage) || 1;
                },
                formatHarga(harga) {
                    return 'Rp ' + Number(harga).toLocaleString('id-ID');
                },
                divisiLabel(divisi) {
                    if (divisi === 'kerupuk') return 'Kerupuk';
                    if (divisi === 'konter') return 'Konter';
                    return 'ATK';
                },
                nextPage() {
                    if (this.currentPage < this.totalPages) this.currentPage++;
                },
                prevPage() {
                    if (this.currentPage > 1) this.currentPage--;
                }
            };
        };
    </script>

    <section id="katalog" class="mx-auto max-w-7xl px-4 md:px-8 py-16" x-data="katalogPublik()">

        <div class="text-center max-w-3xl mx-auto mb-10" data-aos="fade-up">
            <div class="inline-block rounded-full bg-slate-100 border border-slate-200 px-4 py-1 mb-4">
                <span class="text-xs font-bold text-slate-500 uppercase tracking-widest">Daftar Harga</span>
            </div>
            <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-slate-900">
                Daftar Produk & Tarif {{ $storeSetting->nama_toko ?? 'Rizal Cell' }}
            </h2>
            <p class="mt-3 text-sm text-slate-500 leading-relaxed">
                ATK, Kerupuk, Voucher Fisik, dan Daftar Tarif Konter — stok dan harga diperbarui langsung dari toko.
            </p>
        </div>

        {{-- Tab Divisi Utama --}}
        <div class="flex flex-wrap justify-center gap-2.5 mb-6" data-aos="fade-up" data-aos-delay="50">
            <button @click="activeDivisi = 'semua'"
                    :class="activeDivisi === 'semua' ? 'bg-slate-900 text-white shadow-md' : 'bg-white text-slate-600 border border-slate-200 hover:bg-slate-50'"
                    class="rounded-2xl px-5 py-2.5 text-xs font-bold transition">
                Semua Divisi
            </button>
            <button @click="activeDivisi = 'atk'"
                    :class="activeDivisi === 'atk' ? 'bg-blue-600 text-white shadow-md' : 'bg-white text-slate-600 border border-slate-200 hover:bg-blue-50 hover:text-blue-700'"
                    class="rounded-2xl px-5 py-2.5 text-xs font-bold transition">
                ATK
            </button>
            <button @click="activeDivisi = 'kerupuk'"
                    :class="activeDivisi === 'kerupuk' ? 'bg-amber-500 text-white shadow-md' : 'bg-white text-slate-600 border border-slate-200 hover:bg-amber-50 hover:text-amber-700'"
                    class="rounded-2xl px-5 py-2.5 text-xs font-bold transition">
                Kerupuk
            </button>
            <button @click="activeDivisi = 'konter'"
                    :class="activeDivisi === 'konter' ? 'bg-purple-600 text-white shadow-md' : 'bg-white text-slate-600 border border-slate-200 hover:bg-purple-50 hover:text-purple-700'"
                    class="rounded-2xl px-5 py-2.5 text-xs font-bold transition">
                Konter & Pulsa
            </button>
        </div>

        <div data-aos="fade-up" data-aos-delay="100">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-6 mb-8 bg-white border border-slate-100 shadow-sm p-4 rounded-3xl">
                <div class="flex flex-wrap items-center gap-2 w-full lg:w-auto">
                    <button @click="activeCategory = 'Semua'"
                            :class="activeCategory === 'Semua' ? 'bg-blue-600 text-white shadow-md shadow-blue-500/10' : 'bg-slate-50 hover:bg-slate-100 text-slate-600 border border-slate-100'"
                            class="rounded-full px-5 py-2 text-xs font-bold transition duration-300">
                        Semua
                    </button>
                    <template x-for="cat in filteredCategories" :key="cat.id">
                        <button @click="activeCategory = cat.nama"
                                :class="activeCategory === cat.nama ? 'bg-blue-600 text-white shadow-md shadow-blue-500/10' : 'bg-slate-50 hover:bg-slate-100 text-slate-600 border border-slate-100'"
                                class="rounded-full px-5 py-2 text-xs font-bold transition duration-300"
                                x-text="cat.nama">
                        </button>
                    </template>
                </div>

                <div class="relative w-full lg:w-80">
                    <input x-model="search" type="text" placeholder="Cari Produk..."
                           class="w-full bg-slate-50 hover:bg-slate-100/50 focus:bg-white border border-slate-200 focus:border-blue-500 rounded-full px-6 py-2.5 pl-12 text-xs font-medium outline-none transition duration-300">
                    <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.602 10.602z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="overflow-hidden bg-white border border-slate-100 rounded-3xl shadow-md shadow-slate-100/50">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-blue-600 text-white text-xs font-bold uppercase tracking-wider">
                                <th class="p-5">KATEGORI</th>
                                <th class="p-5">PRODUK</th>
                                <th class="p-5">HARGA</th>
                                <th class="p-5">STATUS</th>
                                <th class="p-5 text-center">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-xs">

                            <template x-for="p in paginatedProducts" :key="p.id">
                                <tr class="hover:bg-slate-50/50 transition duration-150">
                                    <td class="p-5 font-semibold text-slate-500" x-text="p.category.nama"></td>
                                    <td class="p-5 font-bold text-slate-800">
                                        <div class="flex flex-col gap-1">
                                            <span x-text="p.nama"></span>
                                            <span class="text-[10px] font-normal text-slate-400" x-text="p.deskripsi || 'Tidak ada deskripsi'"></span>
                                        </div>
                                    </td>
                                    <td class="p-5 font-extrabold text-blue-600 text-sm">
                                        <span x-text="formatHarga(p.harga)"></span>
                                        <span class="text-[10px] font-medium text-slate-400" x-text="'/' + (p.satuan || 'pcs')"></span>
                                    </td>
                                    <td class="p-5">
                                        <template x-if="p.tipe_produk === 'layanan_konter'">
                                            <span class="inline-flex items-center rounded-full bg-purple-50 px-3 py-1 text-[10px] font-bold text-purple-700 border border-purple-200">Layanan Konter</span>
                                        </template>
                                        <template x-if="p.tipe_produk !== 'layanan_konter' && p.stok === 0">
                                            <span class="inline-flex items-center rounded-full bg-red-50 px-3 py-1 text-[10px] font-bold text-red-600 border border-red-100">Habis</span>
                                        </template>
                                        <template x-if="p.tipe_produk !== 'layanan_konter' && p.stok > 0 && p.stok <= p.stok_minimum">
                                            <span class="inline-flex items-center rounded-full bg-amber-50 px-3 py-1 text-[10px] font-bold text-amber-600 border border-amber-100">Menipis</span>
                                        </template>
                                        <template x-if="p.tipe_produk !== 'layanan_konter' && p.stok > p.stok_minimum">
                                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-3 py-1 text-[10px] font-bold text-emerald-600 border border-emerald-100">Tersedia</span>
                                        </template>
                                    </td>
                                    <td class="p-5 text-center">
                                        <template x-if="!tokoBuka">
                                            <button disabled class="inline-flex items-center justify-center rounded-full bg-red-50 text-red-400 px-5 py-2 text-xs font-bold border border-red-100 cursor-not-allowed">
                                                Toko Tutup
                                            </button>
                                        </template>
                                        <template x-if="tokoBuka">
                                            <div>
                                                <template x-if="p.tipe_produk === 'layanan_konter'">
                                                    <a :href="waKonterLink(p)" target="_blank"
                                                       class="inline-flex items-center justify-center gap-1.5 rounded-full bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 text-xs font-bold shadow-sm transition-all duration-200">
                                                        Order via WA
                                                    </a>
                                                </template>
                                                <template x-if="p.tipe_produk !== 'layanan_konter' && p.stok > 0">
                                                    <div class="inline-flex items-center justify-center">
                                                        <template x-if="!cartItem(p.id)">
                                                            <button type="button" @click="addToCart(p)"
                                                                    class="inline-flex items-center justify-center gap-1 rounded-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 text-xs font-bold shadow-sm shadow-blue-500/10 transition active:scale-95">
                                                                + Keranjang
                                                            </button>
                                                        </template>
                                                        <template x-if="cartItem(p.id)">
                                                            <div class="inline-flex items-center gap-2 bg-blue-50 border border-blue-200 rounded-full px-2 py-1">
                                                                <button type="button" @click="decQty(cartItem(p.id))" class="w-6 h-6 rounded-full bg-white text-blue-700 font-extrabold hover:bg-blue-100 transition">−</button>
                                                                <span class="text-xs font-extrabold text-blue-800 min-w-[18px]" x-text="cartItem(p.id).qty"></span>
                                                                <button type="button" @click="incQty(cartItem(p.id))" class="w-6 h-6 rounded-full bg-blue-600 text-white font-extrabold hover:bg-blue-700 transition">+</button>
                                                            </div>
                                                        </template>
                                                    </div>
                                                </template>
                                                <template x-if="p.tipe_produk !== 'layanan_konter' && p.stok === 0">
                                                    <button disabled class="inline-flex items-center justify-center rounded-full bg-slate-100 text-slate-400 px-5 py-2 text-xs font-bold border border-slate-200 cursor-not-allowed">
                                                        Habis
                                                    </button>
                                                </template>
                                            </div>
                                        </template>
                                    </td>
                                </tr>
                            </template>

                            <template x-if="filteredProducts.length === 0">
                                <tr>
                                    <td colspan="5" class="p-12 text-center text-slate-400">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-12 h-12 mx-auto mb-3 text-slate-300">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 13.5h3.86a2.25 2.25 0 012.008 1.24l.885 1.77a2.25 2.25 0 002.007 1.24h1.98a2.25 2.25 0 002.007-1.24l.885-1.77a2.25 2.25 0 012.007-1.24h3.86m-18 0h18a2.25 2.25 0 012.25 2.25v4.5A2.25 2.25 0 0121.75 21H2.25A2.25 2.25 0 010 18.75v-4.5A2.25 2.25 0 012.25 13.5z" />
                                        </svg>
                                        <span class="text-sm font-semibold">Produk tidak ditemukan</span>
                                        <p class="text-[11px] mt-1">Coba gunakan kata kunci pencarian yang lain.</p>
                                    </td>
                                </tr>
                            </template>

                        </tbody>
                    </table>
                </div>

                <div x-show="filteredProducts.length > 0" class="flex items-center justify-between p-4 bg-slate-50/50 border-t border-slate-100 text-xs">
                    <span class="text-slate-400 font-medium" x-text="'Menampilkan ' + paginatedProducts.length + ' dari ' + filteredProducts.length + ' produk'"></span>
                    <div class="flex items-center gap-1.5">
                        <button @click="prevPage" :disabled="currentPage === 1"
                                :class="currentPage === 1 ? 'opacity-50 cursor-not-allowed bg-white border border-slate-100 text-slate-400' : 'bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 active:scale-95'"
                                class="h-8 w-8 rounded-lg flex items-center justify-center font-bold shadow-sm transition">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                            </svg>
                        </button>
                        <div class="h-8 px-3 rounded-lg border border-blue-100 bg-blue-50 text-blue-600 font-extrabold flex items-center justify-center shadow-sm" x-text="currentPage"></div>
                        <button @click="nextPage" :disabled="currentPage === totalPages"
                                :class="currentPage === totalPages ? 'opacity-50 cursor-not-allowed bg-white border border-slate-100 text-slate-400' : 'bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 active:scale-95'"
                                class="h-8 w-8 rounded-lg flex items-center justify-center font-bold shadow-sm transition">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-3.5 h-3.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </button>
                    </div>
                </div>

            </div>
        </div>

        {{-- Floating Cart Bar (Muncul otomatis saat ada barang di keranjang publik) --}}
        <div x-show="cartCount > 0 && tokoBuka"
             x-transition
             style="display: none;"
             class="fixed bottom-5 right-5 left-5 sm:left-auto z-40">
            <button type="button" @click="drawerOpen = true; successData = null; formError = '';"
                    class="w-full sm:w-auto flex items-center justify-between gap-4 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-3.5 rounded-2xl shadow-2xl shadow-emerald-600/30 transition active:scale-95">
                <div class="flex items-center gap-3">
                    <span class="w-8 h-8 rounded-xl bg-white/20 flex items-center justify-center font-extrabold text-sm" x-text="cartCount"></span>
                    <div class="text-left">
                        <span class="block text-[11px] text-emerald-100 font-semibold leading-none">Pesan Cepat via WA</span>
                        <span class="block text-sm font-extrabold mt-0.5" x-text="formatHarga(cartTotal)"></span>
                    </div>
                </div>
                <span class="bg-white text-emerald-700 px-3 py-1.5 rounded-xl text-xs font-extrabold">Checkout →</span>
            </button>
        </div>

        {{-- Slide-Over Drawer Checkout WA (Tanpa Wajib Login) --}}
        <template x-teleport="body">
            <div x-show="drawerOpen" class="fixed inset-0 z-[9999] flex justify-end" style="display: none;">
                <div @click="drawerOpen = false" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm"></div>

                <div class="relative z-10 w-full max-w-md bg-white h-full shadow-2xl flex flex-col overflow-hidden">
                    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/70">
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900">Checkout Cepat via WhatsApp</h3>
                            <p class="text-[11px] text-slate-500">Tanpa perlu login — pesanan otomatis masuk ke {{ $storeSetting->nama_toko ?? 'Rizal Cell' }}.</p>
                        </div>
                        <button type="button" @click="drawerOpen = false" class="p-2 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-200/60 transition">✕</button>
                    </div>

                    <div class="flex-1 overflow-y-auto p-6 space-y-5">
                        <template x-if="successData">
                            <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5 text-center space-y-3">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center mx-auto text-xl font-bold">✓</div>
                                <h4 class="text-base font-extrabold text-emerald-900">Pesanan Tercatat!</h4>
                                <p class="text-xs text-emerald-700 leading-relaxed">
                                    Kode pesanan: <strong x-text="successData.kode_transaksi"></strong>.<br>
                                    Klik tombol di bawah jika WhatsApp tidak terbuka otomatis.
                                </p>
                                <a :href="successData.whatsapp_url" target="_blank"
                                   class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white py-3 rounded-xl text-sm font-bold shadow-md transition">
                                    Buka WhatsApp Sekarang
                                </a>
                            </div>
                        </template>

                        <div x-show="formError" class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs font-semibold" x-text="formError"></div>

                        <template x-if="!successData">
                            <div class="space-y-5">
                                <div class="space-y-2.5">
                                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Daftar Belanja</p>
                                    <template x-if="cart.length === 0">
                                        <p class="text-xs text-slate-400 italic py-4 text-center">Keranjang masih kosong.</p>
                                    </template>
                                    <template x-for="item in cart" :key="item.id">
                                        <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                                            <div class="min-w-0">
                                                <p class="text-xs font-bold text-slate-800 truncate" x-text="item.nama"></p>
                                                <p class="text-[11px] text-slate-400" x-text="formatHarga(item.harga) + ' / ' + item.satuan"></p>
                                            </div>
                                            <div class="flex items-center gap-2 shrink-0">
                                                <button type="button" @click="decQty(item)" class="w-6 h-6 rounded-lg bg-white border border-slate-200 text-xs font-bold">−</button>
                                                <span class="text-xs font-extrabold w-5 text-center" x-text="item.qty"></span>
                                                <button type="button" @click="incQty(item)" class="w-6 h-6 rounded-lg bg-blue-600 text-white text-xs font-bold">+</button>
                                            </div>
                                        </div>
                                    </template>
                                </div>

                                <div class="space-y-4 border-t border-slate-100 pt-4">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Nama Anda *</label>
                                            <input type="text" x-model="form.nama_pembeli" placeholder="Contoh: Bu Ani"
                                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">No. WhatsApp *</label>
                                            <input type="text" x-model="form.no_hp_pembeli" placeholder="0812xxxx"
                                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1.5">Penyerahan Barang *</label>
                                        <div class="grid grid-cols-2 gap-2.5">
                                            <button type="button" @click="form.tipe_penyerahan = 'ambil'"
                                                    :class="form.tipe_penyerahan === 'ambil' ? 'border-blue-600 bg-blue-50 text-blue-800' : 'border-slate-200 text-slate-600'"
                                                    class="p-3 rounded-xl border text-left transition">
                                                <span class="text-xs font-bold block">Ambil di Toko</span>
                                                <span class="text-[10px] text-slate-400">Blok L-10 Jl. Mawar</span>
                                            </button>
                                            <button type="button" @click="if(bisaAntar) form.tipe_penyerahan = 'antar'" :disabled="!bisaAntar"
                                                    :class="!bisaAntar ? 'opacity-50 cursor-not-allowed bg-slate-50 border-dashed border-slate-200 text-slate-400' : (form.tipe_penyerahan === 'antar' ? 'border-blue-600 bg-blue-50 text-blue-800' : 'border-slate-200 text-slate-600')"
                                                    class="p-3 rounded-xl border text-left transition">
                                                <span class="text-xs font-bold block">Antar ke Rumah</span>
                                                <span class="text-[10px]" x-text="'Min. ' + formatHarga(minBelanjaAntar)"></span>
                                            </button>
                                        </div>

                                        <p x-show="antarAktif && cartTotal < minBelanjaAntar" class="text-[11px] text-amber-600 mt-1.5">
                                            Tambah belanja <strong x-text="formatHarga(minBelanjaAntar - cartTotal)"></strong> lagi agar bisa diantar ke rumah.
                                        </p>
                                        <p x-show="!antarAktif" class="text-[11px] text-amber-600 mt-1.5">
                                            Layanan antar sedang dinonaktifkan sementara oleh toko.
                                        </p>
                                    </div>

                                    <div x-show="form.tipe_penyerahan === 'antar'" class="space-y-3 p-3.5 rounded-xl bg-blue-50/60 border border-blue-100">
                                        <p class="text-[11px] text-blue-800 leading-relaxed" x-text="statusAntarPesan"></p>
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Perumahan *</label>
                                            <select x-model="form.area_perumahan" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-white text-xs">
                                                <template x-for="area in areaList" :key="area">
                                                    <option :value="area" x-text="area"></option>
                                                </template>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Blok / Nomor Rumah *</label>
                                            <input type="text" x-model="form.alamat_antar" placeholder="Contoh: Blok C4 No. 12"
                                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-xs focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1.5">Metode Pembayaran *</label>
                                        <div class="grid grid-cols-2 gap-2.5">
                                            <button type="button" @click="form.metode_bayar = 'cash'"
                                                    :class="form.metode_bayar === 'cash' ? 'border-emerald-600 bg-emerald-50 text-emerald-800' : 'border-slate-200 text-slate-600'"
                                                    class="p-3 rounded-xl border text-left transition">
                                                <span class="text-xs font-bold block">Cash / Tunai</span>
                                                <span class="text-[10px] text-slate-400" x-text="form.tipe_penyerahan === 'antar' ? 'Bayar COD saat diantar' : 'Bayar di toko'"></span>
                                            </button>
                                            <button type="button" @click="form.metode_bayar = 'transfer'"
                                                    :class="form.metode_bayar === 'transfer' ? 'border-sky-600 bg-sky-50 text-sky-800' : 'border-slate-200 text-slate-600'"
                                                    class="p-3 rounded-xl border text-left transition">
                                                <span class="text-xs font-bold block">Transfer</span>
                                                <span class="text-[10px] text-slate-400">Transfer Bank / QRIS</span>
                                            </button>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Catatan Tambahan (Opsional)</label>
                                        <textarea x-model="form.catatan" rows="2" placeholder="Contoh: Tolong pisah plastiknya..."
                                                  class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs resize-none focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div x-show="!successData" class="p-5 border-t border-slate-100 bg-white space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-500">Total Belanja</span>
                            <span class="text-lg font-extrabold text-blue-700" x-text="formatHarga(cartTotal)"></span>
                        </div>
                        <button type="button" @click="submitOrderWa()" :disabled="submitting || cart.length === 0"
                                class="w-full py-3.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:bg-slate-300 text-white text-sm font-bold shadow-lg shadow-emerald-600/20 transition">
                            <span x-show="!submitting">Kirim Pesanan ke WhatsApp</span>
                            <span x-show="submitting">Menyimpan Pesanan...</span>
                        </button>
                    </div>
                </div>
            </div>
        </template>
    </section>

    <section id="layanan" class="mx-auto max-w-7xl px-4 md:px-8 py-16">
        <div class="bg-gradient-to-br from-blue-700 via-blue-600 to-emerald-500 rounded-[3rem] p-8 md:p-16 text-white shadow-2xl relative overflow-hidden">

            <div class="relative z-10 text-center max-w-3xl mx-auto" data-aos="fade-up">
                <div class="inline-block rounded-full bg-white/10 border border-white/20 px-4.5 py-1 mb-4">
                    <span class="text-xs font-bold text-white uppercase tracking-widest">Services</span>
                </div>
                <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight leading-snug">
                    Layanan <span class="text-emerald-300">Populer</span> Kami
                </h2>
                <p class="mt-4 text-sm text-blue-100 max-w-2xl mx-auto leading-relaxed">
                    Semua yang Anda butuhkan untuk menjaga kelancaran sekaligus produktivitas kantor dan sekolah Anda, selalu siap membantu Anda.
                </p>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 relative z-10">
                <div data-aos="fade-up" data-aos-delay="100" class="bg-white text-slate-800 rounded-3xl p-8 shadow-lg hover:scale-102 transition duration-300 flex flex-col justify-between">
                    <div>
                        <div class="h-10 w-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg mb-6">1</div>
                        <h3 class="text-xl font-bold text-slate-900 mb-2">Alat Tulis</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Pena berkualitas, pensil 2B untuk ujian, spidol whiteboard, penghapus bersih, penggaris presisi, dan perlengkapan lainnya.
                        </p>
                    </div>
                    <div class="mt-6 border-t border-slate-100 pt-4 flex justify-between items-center">
                        <span class="text-[10px] font-bold text-slate-400 uppercase">10+ Brand</span>
                        <a href="{{ route('login') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-0.5">Order Now</a>
                    </div>
                </div>

                <div data-aos="fade-up" data-aos-delay="200" class="bg-white text-slate-800 rounded-3xl p-8 shadow-lg hover:scale-102 transition duration-300 flex flex-col justify-between">
                    <div>
                        <div class="h-10 w-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg mb-6">2</div>
                        <h3 class="text-xl font-bold text-slate-900 mb-2">Kertas & Buku</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Kertas HVS tebal (A4/F4), buku tulis sekolah beraneka halaman, notebook spiral elegan, map arsip plastik, dan binder ring.
                        </p>
                    </div>
                    <div class="mt-6 border-t border-slate-100 pt-4 flex justify-between items-center">
                        <span class="text-[10px] font-bold text-slate-400 uppercase">Premium Quality</span>
                        <a href="{{ route('login') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-0.5">Order Now</a>
                    </div>
                </div>

                <div data-aos="fade-up" data-aos-delay="300" class="bg-white text-slate-800 rounded-3xl p-8 shadow-lg hover:scale-102 transition duration-300 flex flex-col justify-between">
                    <div>
                        <div class="h-10 w-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg mb-6">3</div>
                        <h3 class="text-xl font-bold text-slate-900 mb-2">Peralatan Kantor</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Stapler kokoh, staples refill, gunting kertas stainless steel, lem kertas rekat kuat, cutter tajam, dan kalkulator akuntansi.
                        </p>
                    </div>
                    <div class="mt-6 border-t border-slate-100 pt-4 flex justify-between items-center">
                        <span class="text-[10px] font-bold text-slate-400 uppercase">Lengkap & Murah</span>
                        <a href="{{ route('login') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 inline-flex items-center gap-0.5">Order Now</a>
                    </div>
                </div>
            </div>

            <div data-aos="fade-up" data-aos-delay="400" class="mt-6 bg-white/10 backdrop-blur-md border border-white/20 rounded-3xl p-6 md:p-8 flex flex-col md:flex-row items-center justify-between gap-6 relative z-10">
                <div class="flex items-center gap-4">
                    <div class="h-12 w-12 rounded-full bg-white text-blue-600 flex items-center justify-center font-bold text-lg shrink-0">4</div>
                    <div>
                        <h3 class="text-lg font-bold text-white mb-1">Grosir & Pesan Antar</h3>
                        <p class="text-xs text-blue-100 leading-relaxed">
                            Makin mudah, praktis, dan hemat dengan layanan pembelian grosir untuk stok kantor atau sekolah. Kami kirim langsung ke lokasi Anda!
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-3 shrink-0 bg-white/10 px-4 py-2 rounded-2xl border border-white/10">
                    <span class="text-[10px] font-bold text-white uppercase tracking-wider">Mitra Kami:</span>
                    <span class="text-xs font-extrabold text-blue-200">Joyko</span>
                    <span class="text-xs font-extrabold text-emerald-200">Snowman</span>
                    <span class="text-xs font-extrabold text-amber-200">PaperOne</span>
                </div>
            </div>

            <div class="absolute -right-16 -top-16 w-64 h-64 bg-white/5 rounded-full pointer-events-none"></div>
            <div class="absolute -left-16 -bottom-16 w-80 h-80 bg-white/5 rounded-full pointer-events-none"></div>
        </div>
    </section>

    <section id="testimoni" class="mx-auto max-w-7xl px-4 md:px-8 py-16 bg-gradient-to-b from-[#F8FAFC] via-white to-blue-50/20"
             x-data="{ showForm: {{ (isset($errors) && $errors->hasAny(['nama', 'rating', 'pesan'])) ? 'true' : 'false' }}, rating: {{ (int) old('rating', 5) }} }">

        <div class="text-center max-w-3xl mx-auto mb-10" data-aos="fade-up">
            <div class="inline-block rounded-full bg-emerald-50 border border-emerald-100 px-4 py-1 mb-4">
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-widest">Testimoni Pelanggan</span>
            </div>
            <h2 class="text-3xl md:text-4xl font-extrabold tracking-tight text-slate-900 leading-tight">
                <span class="text-emerald-500">Dipercaya</span> Warga Perumahan & Mitra
            </h2>
            <p class="mt-3 text-sm text-slate-500 leading-relaxed">
                Sudah pernah belanja ATK, Kerupuk, atau isi pulsa di {{ $storeSetting->nama_toko ?? 'Rizal Cell' }}? Bagikan pengalamanmu di bawah!
            </p>
            <div class="mt-6">
                <button type="button" @click="showForm = !showForm"
                        class="inline-flex items-center gap-2 rounded-full bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 text-xs font-bold shadow-md shadow-blue-500/20 transition active:scale-95">
                    <span x-text="showForm ? 'Tutup Form Testimoni' : '+ Tulis Testimoni Anda'"></span>
                </button>
            </div>
        </div>

        {{-- Alert Sukses Testimoni --}}
        @if(session('testimonial_success'))
            <div class="max-w-xl mx-auto mb-8 bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-3.5 rounded-2xl text-sm font-semibold text-center shadow-sm">
                {{ session('testimonial_success') }}
            </div>
        @endif

        {{-- Form Tambah Testimoni Langsung (Tanpa Login) --}}
        <div x-show="showForm" x-transition class="max-w-xl mx-auto mb-12" style="display: none;">
            <div class="bg-white border border-slate-100 rounded-3xl p-6 sm:p-8 shadow-xl shadow-slate-200/50">
                <h3 class="text-base font-extrabold text-slate-900 mb-1">Tulis Testimoni</h3>
                <p class="text-xs text-slate-400 mb-5">Testimoni Anda akan langsung tampil di halaman ini.</p>

                <form method="POST" action="{{ route('testimonial.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="rating" :value="rating">

                    {{-- Pilih Bintang --}}
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1.5">Rating Anda</label>
                        <div class="flex items-center gap-1.5">
                            @for($star = 1; $star <= 5; $star++)
                                <button type="button" @click="rating = {{ $star }}" class="p-1 transition hover:scale-110 focus:outline-none">
                                    <svg class="w-7 h-7 transition" :class="rating >= {{ $star }} ? 'text-amber-400 fill-current' : 'text-slate-200 fill-current'" viewBox="0 0 24 24">
                                        <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                    </svg>
                                </button>
                            @endfor
                            <span class="text-xs font-bold text-amber-600 ml-2" x-text="rating + ' / 5 Bintang'"></span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Nama Anda *</label>
                            <input type="text" name="nama" value="{{ old('nama', auth()->check() ? auth()->user()->name : '') }}" required
                                   placeholder="Contoh: Ibu Ani"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            @error('nama') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Blok / Keterangan (Opsional)</label>
                            <input type="text" name="keterangan" value="{{ old('keterangan') }}"
                                   placeholder="Contoh: Warga Blok C4 / Pelanggan Kerupuk"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Ulasan / Testimoni *</label>
                        <textarea name="pesan" rows="3" required placeholder="Ceritakan pengalaman belanja di Rizal Cell..."
                                  class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm resize-none focus:ring-2 focus:ring-blue-500 focus:outline-none">{{ old('pesan') }}</textarea>
                        @error('pesan') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                            class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-md shadow-emerald-600/20 transition">
                        Kirim Testimoni Sekarang
                    </button>
                </form>
            </div>
        </div>

        {{-- Daftar Kartu Testimoni --}}
        <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3 max-w-6xl mx-auto items-start">
            @forelse($testimonials ?? [] as $idx => $testi)
                <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-xl shadow-slate-100/40 {{ $idx % 2 === 0 ? 'rotate-[-1deg]' : 'rotate-[1deg]' }} hover:rotate-0 hover:scale-102 hover:shadow-2xl hover:border-blue-100 transition-all duration-300 relative">
                    <div class="flex items-start justify-between mb-4">
                        <div class="text-blue-500">
                            <svg class="w-8 h-8 opacity-20" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.154c-2.433.914-3.996 3.635-3.996 5.848h3.983v10h-9.983z"/>
                            </svg>
                        </div>
                        @auth
                            @if(auth()->user()->role === 'admin')
                                <form method="POST" action="{{ route('admin.testimonial.destroy', $testi) }}" onsubmit="return confirm('Hapus testimoni ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-[11px] font-bold text-red-400 hover:text-red-600 px-2 py-0.5 rounded-lg hover:bg-red-50 transition">Hapus</button>
                                </form>
                            @endif
                        @endauth
                    </div>
                    <p class="text-sm font-bold text-slate-800 leading-relaxed mb-6">
                        "{{ $testi->pesan }}"
                    </p>
                    <div class="flex items-center justify-between border-t border-slate-50 pt-4">
                        <div>
                            <h4 class="text-xs font-bold text-slate-900">{{ $testi->nama }}</h4>
                            <span class="text-[10px] text-slate-400">{{ $testi->keterangan ?: 'Pelanggan Rizal Cell' }}</span>
                        </div>
                        <div class="flex items-center gap-0.5 text-amber-400">
                            @for($s = 1; $s <= 5; $s++)
                                <svg class="w-3.5 h-3.5 {{ $s <= $testi->rating ? 'fill-current text-amber-400' : 'fill-current text-slate-200' }}" viewBox="0 0 24 24">
                                    <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                </svg>
                            @endfor
                        </div>
                    </div>
                </div>
            @empty
                {{-- Fallback Contoh Jika Belum Ada Testimoni Masuk --}}
                <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-xl shadow-slate-100/40 rotate-[-1deg] hover:rotate-0 transition-all duration-300">
                    <p class="text-sm font-bold text-slate-800 leading-relaxed mb-6">"Belanja ATK, kerupuk, sama isi pulsa jadi praktis banget, bisa langsung diantar ke rumah!"</p>
                    <div class="flex items-center justify-between border-t border-slate-50 pt-4">
                        <div>
                            <h4 class="text-xs font-bold text-slate-900">Warga Pangauban</h4>
                            <span class="text-[10px] text-slate-400">Pangauban Silih Asih</span>
                        </div>
                        <div class="flex items-center gap-0.5 text-amber-400">★★★★★</div>
                    </div>
                </div>
                <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-xl shadow-slate-100/40 rotate-[1deg] hover:rotate-0 transition-all duration-300">
                    <p class="text-sm font-bold text-slate-800 leading-relaxed mb-6">"Gampang banget pesannya, tinggal klik lewat web langsung nyambung ke WhatsApp!"</p>
                    <div class="flex items-center justify-between border-t border-slate-50 pt-4">
                        <div>
                            <h4 class="text-xs font-bold text-slate-900">Pelanggan Setia</h4>
                            <span class="text-[10px] text-slate-400">Griya Asih Pangauban</span>
                        </div>
                        <div class="flex items-center gap-0.5 text-amber-400">★★★★★</div>
                    </div>
                </div>
                <div class="bg-white border border-slate-100 rounded-3xl p-8 shadow-xl shadow-slate-100/40 rotate-[-1deg] hover:rotate-0 transition-all duration-300">
                    <p class="text-sm font-bold text-slate-800 leading-relaxed mb-6">"Harga bersahabat dan responnya cepat. Jadilah yang pertama kirim testimoni asli di atas!"</p>
                    <div class="flex items-center justify-between border-t border-slate-50 pt-4">
                        <div>
                            <h4 class="text-xs font-bold text-slate-900">Mitra Warung</h4>
                            <span class="text-[10px] text-slate-400">Batujajar – Cimahi</span>
                        </div>
                        <div class="flex items-center gap-0.5 text-amber-400">★★★★★</div>
                    </div>
                </div>
            @endforelse
        </div>

    </section>

    <footer class="bg-blue-600 text-white border-t border-blue-500 pt-16 pb-8">
        <div class="mx-auto max-w-7xl px-4 md:px-8">
            <div class="grid gap-8 grid-cols-2 md:grid-cols-4 mb-12">

                <div class="md:col-span-1">
                    <a href="#" class="inline-block group mb-6">
                        <div class="bg-white px-4 py-3 rounded-2xl shadow-sm border border-slate-100 group-hover:scale-105 transition-transform duration-300">
                            <span class="text-lg font-extrabold text-blue-600 block leading-none">{{ $storeSetting->nama_toko ?? 'Rizal Cell' }}</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500">ATK · Konter · Kerupuk</span>
                        </div>
                    </a>
                    <p class="text-xs text-blue-100 leading-relaxed mb-4">
                        Toko keluarga terlengkap di Pangauban Silih Asih & Griya Asih Pangauban untuk ATK, Pulsa/Konter, dan Kerupuk.
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-blue-100 mb-6">Pembayaran</h3>
                    <div class="flex flex-wrap gap-2">
                        <span class="bg-white/10 border border-white/10 px-3 py-1 rounded text-[10px] font-bold text-white">CASH</span>
                        <span class="bg-white/10 border border-white/10 px-3 py-1 rounded text-[10px] font-bold text-white">TRANSFER</span>
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-blue-100 mb-6">Layanan</h3>
                    <ul class="space-y-3 text-xs text-blue-100">
                        <li><a href="#" class="hover:text-white transition">Home</a></li>
                        <li><a href="#katalog" class="hover:text-white transition">Katalog</a></li>
                        <li><a href="#layanan" class="hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="#testimoni" class="hover:text-white transition">Testimoni</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-blue-100 mb-6">Ikuti Kami</h3>
                    <ul class="space-y-3 text-xs text-blue-100">
                        <li>
                            <a href="#" class="inline-flex items-center gap-2 hover:text-white transition">
                                <span>Instagram</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="inline-flex items-center gap-2 hover:text-white transition">
                                <span>Tiktok</span>
                            </a>
                        </li>
                        <li>
                            <a href="#" class="inline-flex items-center gap-2 hover:text-white transition">
                                <span>WhatsApp Support</span>
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="border-t border-blue-500 pt-8 mt-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-blue-200">
                <span>Copyright © {{ date('Y') }} {{ $storeSetting->nama_toko ?? 'Rizal Cell' }}. All Rights Reserved.</span>
                <span class="font-medium">Pangauban Silih Asih & Griya Asih Pangauban</span>
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Inisialisasi AOS
        AOS.init({
            duration: 800,      // Durasi animasi (800ms)
            easing: 'ease-out-cubic', // Efek easing biar pergerakannya halus banget
            once: true,         // Animasi cuma jalan sekali
            offset: 100,        // Mulai animasi saat elemen 100px masuk layar
        });
    </script>
</body>
</html>
