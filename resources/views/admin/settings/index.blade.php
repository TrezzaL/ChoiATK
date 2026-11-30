<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Toko — {{ $storeSetting->nama_toko ?? 'Rizal Cell' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 min-h-screen text-slate-800 antialiased">
    <div class="flex h-screen overflow-hidden">
        <x-sidebar-admin/>
        <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
            <x-navbar-admin/>

            <main class="p-6 md:p-8 space-y-6 animate-page-load max-w-5xl w-full mx-auto">

                {{-- Header --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Pengaturan Toko</h2>
                        <p class="text-sm text-slate-500 mt-1">Atur status buka/tutup toko, layanan antar perumahan, dan jadwal pengantaran.</p>
                    </div>
                </div>

                {{-- Toast Notifications --}}
                @if(session('success'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show"
                         class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-2xl text-sm font-medium">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 shrink-0"></span>
                        <span class="flex-1">{{ session('success') }}</span>
                        <button @click="show = false" class="text-emerald-500 hover:text-emerald-700 font-bold">✕</button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3.5 rounded-2xl text-sm space-y-1">
                        <p class="font-bold">Periksa kembali isian form:</p>
                        <ul class="list-disc list-inside text-xs">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Saklar Cepat 1-Klik (Ramah HP Orang Tua) --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    {{-- Card Status Toko --}}
                    <div class="bg-white rounded-2xl border {{ $setting->is_toko_buka ? 'border-emerald-200' : 'border-red-200' }} shadow-sm p-5 flex items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full {{ $setting->is_toko_buka ? 'bg-emerald-500 animate-pulse' : 'bg-red-500' }}"></span>
                                <span class="text-xs font-bold uppercase tracking-wider {{ $setting->is_toko_buka ? 'text-emerald-700' : 'text-red-600' }}">
                                    Status Toko: {{ $setting->is_toko_buka ? 'BUKA' : 'TUTUP SEMENTARA' }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 leading-relaxed">
                                {{ $setting->is_toko_buka ? 'Pelanggan dapat melihat katalog & membuat pesanan.' : 'Banner tutup tampil di web dan tombol pemesanan dikunci.' }}
                            </p>
                        </div>
                        <form method="POST" action="{{ route('admin.settings.toggle_toko') }}" class="shrink-0">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="px-4 py-2.5 rounded-xl text-xs font-bold transition shadow-sm {{ $setting->is_toko_buka ? 'bg-red-50 hover:bg-red-100 text-red-600 border border-red-200' : 'bg-emerald-600 hover:bg-emerald-700 text-white' }}">
                                {{ $setting->is_toko_buka ? 'Tutup Toko' : 'Buka Toko' }}
                            </button>
                        </form>
                    </div>

                    {{-- Card Status Layanan Antar --}}
                    <div class="bg-white rounded-2xl border {{ $setting->is_antar_aktif ? 'border-blue-200' : 'border-amber-200' }} shadow-sm p-5 flex items-center justify-between gap-4">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full {{ $setting->is_antar_aktif ? 'bg-blue-500' : 'bg-amber-500' }}"></span>
                                <span class="text-xs font-bold uppercase tracking-wider {{ $setting->is_antar_aktif ? 'text-blue-700' : 'text-amber-700' }}">
                                    Layanan Antar: {{ $setting->is_antar_aktif ? 'AKTIF' : 'NONAKTIF' }}
                                </span>
                            </div>
                            <p class="text-xs text-slate-500 leading-relaxed">
                                {{ $statusAntar['pesan'] }}
                            </p>
                        </div>
                        <form method="POST" action="{{ route('admin.settings.toggle_antar') }}" class="shrink-0">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="px-4 py-2.5 rounded-xl text-xs font-bold transition shadow-sm {{ $setting->is_antar_aktif ? 'bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200' : 'bg-blue-600 hover:bg-blue-700 text-white' }}">
                                {{ $setting->is_antar_aktif ? 'Matikan Antar' : 'Aktifkan Antar' }}
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Form Pengaturan Lengkap --}}
                <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Identitas & WhatsApp --}}
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 space-y-5">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Identitas Toko & WhatsApp</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Digunakan di judul halaman, banner status, dan tombol pesan WhatsApp.</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Nama Toko</label>
                                <input type="text" name="nama_toko" value="{{ old('nama_toko', $setting->nama_toko) }}" required
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Nomor WhatsApp Toko</label>
                                <input type="text" name="whatsapp_toko" value="{{ old('whatsapp_toko', $setting->whatsapp_toko) }}"
                                    placeholder="Contoh: 081234567890"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                <p class="text-[11px] text-slate-400 mt-1">Format 08xxx atau 628xxx (otomatis dikonversi untuk link WA).</p>
                            </div>
                        </div>
                    </div>

                    {{-- Status Buka/Tutup & Pesan Pemberitahuan --}}
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 space-y-5">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Status Operasional & Pesan Tutup</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Pesan yang tampil jika toko tutup mendadak (keperluan keluarga / sakit) atau antar dinonaktifkan.</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label class="flex items-center gap-3 p-4 bg-slate-50 rounded-xl border border-slate-100 cursor-pointer">
                                <input type="checkbox" name="is_toko_buka" value="1" {{ old('is_toko_buka', $setting->is_toko_buka) ? 'checked' : '' }}
                                    class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                                <div>
                                    <span class="text-sm font-bold text-slate-800 block">Toko Sedang Buka</span>
                                    <span class="text-xs text-slate-400">Matikan centang ini jika toko sedang libur/tutup.</span>
                                </div>
                            </label>

                            <label class="flex items-center gap-3 p-4 bg-slate-50 rounded-xl border border-slate-100 cursor-pointer">
                                <input type="checkbox" name="is_antar_aktif" value="1" {{ old('is_antar_aktif', $setting->is_antar_aktif) ? 'checked' : '' }}
                                    class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                                <div>
                                    <span class="text-sm font-bold text-slate-800 block">Layanan Antar Aktif</span>
                                    <span class="text-xs text-slate-400">Matikan jika toko buka tapi tidak bisa mengantar sementara.</span>
                                </div>
                            </label>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Pesan Saat Toko Tutup</label>
                                <textarea name="pesan_tutup" rows="3"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm resize-none"
                                    placeholder="Contoh: Mohon maaf, Rizal Cell tutup sementara hari ini karena ada keperluan keluarga.">{{ old('pesan_tutup', $setting->pesan_tutup) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Pesan Saat Antar Nonaktif</label>
                                <textarea name="pesan_antar_nonaktif" rows="3"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm resize-none"
                                    placeholder="Contoh: Layanan antar sedang libur sementara, silakan pilih Ambil di Toko.">{{ old('pesan_antar_nonaktif', $setting->pesan_antar_nonaktif) }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Aturan & Jadwal Antar Perumahan --}}
                    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 space-y-5">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Aturan & Jadwal Antar Perumahan</h3>
                            <p class="text-xs text-slate-400 mt-0.5">Di luar jam antar, pelanggan tetap dapat memilih Antar (masuk antrian sesuai jadwal berikutnya).</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Minimal Belanja Antar (Rp)</label>
                                <input type="number" name="min_belanja_antar" min="0" step="500"
                                    value="{{ old('min_belanja_antar', $setting->min_belanja_antar) }}" required
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                <p class="text-[11px] text-slate-400 mt-1">Default: Rp 10.000 agar tidak rugi bensin.</p>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase tracking-widest mb-2">Area Perumahan Jangkauan</label>
                                <textarea name="area_antar_text" rows="3" required
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm resize-none"
                                    placeholder="Satu nama perumahan per baris">{{ old('area_antar_text', implode("\n", $setting->areaAntarList())) }}</textarea>
                                <p class="text-[11px] text-slate-400 mt-1">Pisahkan dengan baris baru (Enter) atau koma.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                            <div class="p-4 rounded-xl bg-blue-50/50 border border-blue-100 space-y-3">
                                <p class="text-xs font-bold text-blue-800 uppercase tracking-wider">Jadwal Senin – Jumat</p>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Jam Mulai</label>
                                        <input type="time" name="jam_antar_weekday_mulai"
                                            value="{{ old('jam_antar_weekday_mulai', $setting->jam_antar_weekday_mulai) }}" required
                                            class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-white text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Jam Selesai</label>
                                        <input type="time" name="jam_antar_weekday_selesai"
                                            value="{{ old('jam_antar_weekday_selesai', $setting->jam_antar_weekday_selesai) }}" required
                                            class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-white text-sm">
                                    </div>
                                </div>
                            </div>

                            <div class="p-4 rounded-xl bg-indigo-50/50 border border-indigo-100 space-y-3">
                                <p class="text-xs font-bold text-indigo-800 uppercase tracking-wider">Jadwal Sabtu – Minggu</p>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Jam Mulai</label>
                                        <input type="time" name="jam_antar_weekend_mulai"
                                            value="{{ old('jam_antar_weekend_mulai', $setting->jam_antar_weekend_mulai) }}" required
                                            class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-white text-sm">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-slate-500 mb-1">Jam Selesai</label>
                                        <input type="time" name="jam_antar_weekend_selesai"
                                            value="{{ old('jam_antar_weekend_selesai', $setting->jam_antar_weekend_selesai) }}" required
                                            class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-white text-sm">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="flex justify-end">
                        <button type="submit"
                            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-xl shadow-md shadow-blue-500/20 transition text-sm">
                            Simpan Pengaturan Toko
                        </button>
                    </div>
                </form>

            </main>
        </div>
    </div>
</body>
</html>
