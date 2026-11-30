<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan {{ $namaToko }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            line-height: 1.45;
        }
        h1 { font-size: 18px; margin: 0 0 4px 0; color: #0f172a; }
        h2 { font-size: 13px; margin: 18px 0 8px 0; color: #1d4ed8; border-bottom: 1px solid #cbd5e1; padding-bottom: 4px; }
        .meta { color: #475569; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 8px; }
        th { background: #f1f5f9; font-weight: bold; text-align: left; }
        .right { text-align: right; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .total-row { background: #eff6ff; font-weight: bold; }
        .kpi-table td { width: 33.33%; background: #f8fafc; }
        .kpi-label { font-size: 9px; text-transform: uppercase; color: #64748b; }
        .kpi-value { font-size: 14px; font-weight: bold; color: #0f172a; margin-top: 2px; }
    </style>
</head>
<body>
    <h1>Laporan Keuangan Gabungan — {{ $namaToko }}</h1>
    <div class="meta">
        <strong>Periode:</strong> {{ $periodeLabel }} &nbsp;|&nbsp;
        <strong>Dicetak:</strong> {{ now('Asia/Jakarta')->format('d F Y, H:i') }} WIB
    </div>

    <table class="kpi-table">
        <tr>
            <td>
                <div class="kpi-label">Total Omzet Gabungan</div>
                <div class="kpi-value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="kpi-label">Total Modal Tercatat</div>
                <div class="kpi-value">Rp {{ number_format($totalModal, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="kpi-label">Estimasi Laba Bersih</div>
                <div class="kpi-value" style="color:#047857;">Rp {{ number_format($totalLabaBersih, 0, ',', '.') }}</div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="kpi-label">Uang Masuk Cash (Laci)</div>
                <div class="kpi-value">Rp {{ number_format($totalCash, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="kpi-label">Uang Masuk Transfer / QRIS</div>
                <div class="kpi-value">Rp {{ number_format($totalTransfer, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="kpi-label">Piutang Aktif Belum Lunas</div>
                <div class="kpi-value" style="color:#b91c1c;">Rp {{ number_format($totalPiutangAktif, 0, ',', '.') }}</div>
            </td>
        </tr>
    </table>

    <h2>1. Rincian Omzet, Modal &amp; Laba Per Divisi</h2>
    <table>
        <thead>
            <tr>
                <th>Divisi Usaha</th>
                <th>Keterangan</th>
                <th class="right">Omzet</th>
                <th class="right">Modal</th>
                <th class="right">Laba Bersih</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="bold">ATK (Alat Tulis Kantor)</td>
                <td>{{ $divisiAtk['qty'] }} item terjual</td>
                <td class="right">Rp {{ number_format($divisiAtk['omzet'], 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($divisiAtk['modal'], 0, ',', '.') }}</td>
                <td class="right bold">Rp {{ number_format($divisiAtk['laba'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="bold">Kerupuk — Eceran Toko</td>
                <td>{{ $divisiKerupukEcer['qty'] }} item terjual</td>
                <td class="right">Rp {{ number_format($divisiKerupukEcer['omzet'], 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($divisiKerupukEcer['modal'], 0, ',', '.') }}</td>
                <td class="right bold">Rp {{ number_format($divisiKerupukEcer['laba'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="bold">Kerupuk — Titip Warung (Batujajar–Cimahi)</td>
                <td>{{ $divisiKerupukTitip['qty'] }} pcs laku di warung</td>
                <td class="right">Rp {{ number_format($divisiKerupukTitip['omzet'], 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($divisiKerupukTitip['modal'], 0, ',', '.') }}</td>
                <td class="right bold">Rp {{ number_format($divisiKerupukTitip['laba'], 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="bold">Konter (Voucher + Sagara &amp; EDC)</td>
                <td>Sagara Rp {{ number_format($divisiKonterTotal['laba_sagara'], 0, ',', '.') }}, EDC Rp {{ number_format($divisiKonterTotal['laba_edc'], 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($divisiKonterTotal['omzet'], 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($divisiKonterTotal['modal'], 0, ',', '.') }}</td>
                <td class="right bold">Rp {{ number_format($divisiKonterTotal['laba'], 0, ',', '.') }}</td>
            </tr>
            <tr class="total-row">
                <td colspan="2">TOTAL GABUNGAN</td>
                <td class="right">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($totalModal, 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($totalLabaBersih, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>

    <h2>2. Ringkasan Order &amp; Piutang Aktif</h2>
    <table>
        <tr>
            <td><strong>Order Selesai:</strong> {{ $totalOrderSelesai }}</td>
            <td><strong>Order Pending:</strong> {{ $totalOrderPending }}</td>
            <td><strong>Order Ditolak:</strong> {{ $totalOrderDitolak }}</td>
        </tr>
        <tr>
            <td><strong>Piutang Bon Toko:</strong> Rp {{ number_format($piutangDetail['order'], 0, ',', '.') }}</td>
            <td><strong>Piutang Warung Kerupuk:</strong> Rp {{ number_format($piutangDetail['warung'], 0, ',', '.') }}</td>
            <td><strong>Kasbon Konter/Cepat:</strong> Rp {{ number_format($piutangDetail['kasbon'], 0, ',', '.') }}</td>
        </tr>
    </table>

    <h2>3. Produk Toko Terlaris</h2>
    <table>
        <thead>
            <tr>
                <th width="8%" class="center">No</th>
                <th>Nama Produk</th>
                <th width="22%">Divisi / Kategori</th>
                <th width="18%" class="right">Terjual</th>
            </tr>
        </thead>
        <tbody>
            @php $adaTerlaris = false; @endphp
            @foreach($terlaris as $index => $product)
                @if($product->total_terjual > 0)
                    @php $adaTerlaris = true; @endphp
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td>{{ $product->nama }}</td>
                        <td>{{ $product->category->divisiLabel() ?? 'ATK' }} — {{ $product->category->nama ?? '' }}</td>
                        <td class="right bold">{{ $product->total_terjual }} {{ $product->satuan ?? 'pcs' }}</td>
                    </tr>
                @endif
            @endforeach
            @if(!$adaTerlaris)
                <tr>
                    <td colspan="4" class="center">Belum ada penjualan produk pada periode ini.</td>
                </tr>
            @endif
        </tbody>
    </table>
</body>
</html>
