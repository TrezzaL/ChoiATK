@if(isset($storeSetting))
    @php
        $statusAntar = $storeSetting->statusAntarSaatIni();
        $jadwalHariIni = $storeSetting->jadwalAntarHariIni();
    @endphp

    @if(!$storeSetting->is_toko_buka)
        <div class="bg-red-600 text-white px-4 py-3 text-center text-xs sm:text-sm font-medium shadow-sm">
            <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-center gap-2">
                <span class="inline-flex items-center gap-1.5 bg-white/20 px-2.5 py-0.5 rounded-full text-[11px] font-extrabold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-white"></span>
                    Toko Sedang Tutup
                </span>
                <span>{{ $storeSetting->pesan_tutup ?: 'Mohon maaf, ' . $storeSetting->nama_toko . ' sedang tutup sementara.' }}</span>
            </div>
        </div>
    @elseif(!$storeSetting->is_antar_aktif)
        <div class="bg-amber-50 border-b border-amber-200 text-amber-900 px-4 py-2.5 text-center text-xs sm:text-sm">
            <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-center gap-2">
                <span class="inline-flex items-center gap-1.5 bg-amber-200/80 text-amber-900 px-2.5 py-0.5 rounded-full text-[11px] font-bold">
                    Toko Buka · Antar Nonaktif
                </span>
                <span>{{ $storeSetting->pesan_antar_nonaktif ?: 'Layanan antar sedang tidak tersedia sementara. Silakan pilih Ambil di Toko.' }}</span>
            </div>
        </div>
    @else
        <div class="bg-emerald-50/90 border-b border-emerald-100 text-emerald-900 px-4 py-2.5 text-center text-xs">
            <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-center gap-x-3 gap-y-1">
                <span class="inline-flex items-center gap-1.5 font-bold text-emerald-700">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    {{ $storeSetting->nama_toko }} Buka
                </span>
                <span class="hidden sm:inline text-emerald-300">|</span>
                <span class="font-medium text-slate-700">
                    Jadwal Antar ({{ $jadwalHariIni['hari_label'] }}): <strong>{{ $jadwalHariIni['label'] }}</strong>
                </span>
                <span class="hidden sm:inline text-emerald-300">|</span>
                <span class="text-slate-600">
                    Min. {{ $storeSetting->minBelanjaFormatted() }} · Area {{ implode(' & ', $storeSetting->areaAntarList()) }}
                </span>
            </div>
        </div>
    @endif
@endif
