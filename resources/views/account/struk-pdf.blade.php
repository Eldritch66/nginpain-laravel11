<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pemesanan - {{ $sewa->kode_booking }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            color: #1c1917;
            line-height: 1.5;
            padding: 30px;
        }
        .header {
            text-align: center;
            padding-bottom: 16px;
            border-bottom: 2px solid #e7e5e4;
            margin-bottom: 20px;
        }
        .header img {
            height: 28px;
            margin-bottom: 6px;
        }
        .header h1 {
            font-size: 16px;
            font-weight: 700;
        }
        .header .kode {
            font-size: 10px;
            color: #a8a29e;
            font-family: 'DejaVu Sans Mono', monospace;
            margin-top: 2px;
        }
        .info-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }
        .info-box {
            width: 48%;
            background: #fafaf9;
            border: 1px solid #e7e5e4;
            border-radius: 6px;
            padding: 10px 12px;
        }
        .info-box .label {
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #a8a29e;
            font-weight: 600;
        }
        .info-box .value {
            font-size: 11px;
            font-weight: 600;
            color: #1c1917;
            margin-top: 2px;
        }
        .info-box .value small {
            font-weight: 400;
            color: #78716c;
            font-size: 10px;
        }
        .section-title {
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 10px;
            padding-bottom: 4px;
            border-bottom: 1px solid #e7e5e4;
        }
        .rincian {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .rincian td {
            padding: 5px 0;
        }
        .rincian td:last-child {
            text-align: right;
            font-weight: 600;
        }
        .rincian .total-row td {
            border-top: 2px solid #1c1917;
            padding-top: 8px;
            font-weight: 700;
            font-size: 13px;
        }
        .footer {
            text-align: center;
            font-size: 9px;
            color: #a8a29e;
            border-top: 1px solid #e7e5e4;
            padding-top: 12px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('logo.png') }}" alt="Nginapin">
        <h1>Bukti Pemesanan</h1>
        <div class="kode">{{ $sewa->kode_booking }}</div>
    </div>

    <div class="info-grid">
        <div class="info-box">
            <div class="label">Properti</div>
            <div class="value">{{ $sewa->properti->nama_properti }}</div>
            <div class="value"><small>{{ $sewa->properti->kode_properti }} &middot; {{ $sewa->properti->tipe }} &middot; {{ $sewa->properti->kota }}</small></div>
        </div>
        <div class="info-box">
            <div class="label">Status</div>
            <div class="value">
                @php
                    $pay = $sewa->pembayaran->first();
                @endphp
                {{ $pay ? ucfirst($pay->status) : '—' }}
            </div>
        </div>
        <div class="info-box">
            <div class="label">Penyewa</div>
            <div class="value">{{ $sewa->penyewa->name }}</div>
            <div class="value"><small>{{ $sewa->penyewa->email }}</small></div>
        </div>
        <div class="info-box">
            <div class="label">Pemilik</div>
            <div class="value">{{ $sewa->properti->pemilik->name ?? '—' }}</div>
        </div>
        <div class="info-box">
            <div class="label">Tanggal Mulai</div>
            <div class="value">{{ \Carbon\Carbon::parse($sewa->tanggal_mulai)->locale('id')->translatedFormat('d F Y') }}</div>
        </div>
        <div class="info-box">
            <div class="label">Tanggal Selesai</div>
            <div class="value">{{ \Carbon\Carbon::parse($sewa->tanggal_selesai)->locale('id')->translatedFormat('d F Y') }}</div>
        </div>
        <div class="info-box">
            <div class="label">Durasi</div>
            <div class="value">{{ $sewa->durasi_bulan }} bulan</div>
        </div>
        <div class="info-box">
            <div class="label">Metode Pembayaran</div>
            <div class="value">{{ $pay->metode ?? '—' }}</div>
        </div>
    </div>

    <div class="section-title">Rincian Biaya</div>
    @php
        $basePrice = $sewa->properti->harga_per_dua_bulan;
        $extraMonths = max(0, $sewa->durasi_bulan - 2);
        $extraPrice = $extraMonths * $sewa->properti->harga_per_bulan;
        $biayaLayanan = $sewa->biaya_layanan;
        $biayaPemeliharaan = (int) ceil($sewa->total_harga * 0.05);
        $grandTotal = $sewa->total_harga + $biayaLayanan + $biayaPemeliharaan;
    @endphp
    <table class="rincian">
        <tr>
            <td>Harga 2 bulan pertama</td>
            <td>Rp {{ number_format($basePrice, 0, ',', '.') }}</td>
        </tr>
        @if ($extraMonths > 0)
        <tr>
            <td>Tambahan {{ $extraMonths }} bulan</td>
            <td>Rp {{ number_format($extraPrice, 0, ',', '.') }}</td>
        </tr>
        @endif
        <tr>
            <td>Biaya Layanan (2.5%)</td>
            <td>Rp {{ number_format($biayaLayanan, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td>Biaya Pemeliharaan (5%)</td>
            <td>Rp {{ number_format($biayaPemeliharaan, 0, ',', '.') }}</td>
        </tr>
        <tr class="total-row">
            <td>Total Dibayar</td>
            <td>Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
        </tr>
    </table>

    @if ($pay && $pay->dibayar_pada)
    <div style="font-size: 10px; color: #78716c; margin-bottom: 10px;">
        Dibayar pada: {{ \Carbon\Carbon::parse($pay->dibayar_pada)->locale('id')->translatedFormat('d F Y H:i') }}
    </div>
    @endif

    <div class="footer">
        Terima kasih telah menggunakan Nginapin &mdash; nginapin.com
    </div>
</body>
</html>
