<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pembayaran {{ $pembayaran->id_pembayaran }} — MyLaundry</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            background: #1A1A2E;
            color: #111;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 24px 12px;
            margin: 0;
        }
        .struk-box {
            background: #FFFFFF;
            width: 340px;
            padding: 20px 18px;
            border-radius: 6px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.4);
            font-size: 13px;
            line-height: 1.55;
        }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .garis { border-top: 1px dashed #333; margin: 10px 0; }
        .garis-ganda { border-top: 2px double #111; margin: 10px 0; }
        .baris { display: flex; justify-content: space-between; gap: 8px; }
        .baris span:last-child { text-align: right; }
        .tombol-aksi {
            margin-top: 18px;
            display: flex;
            gap: 10px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 16px;
            border: none;
            border-radius: 6px;
            font-family: 'Segoe UI', sans-serif;
            font-size: 13px;
            font-weight: 600;
            color: #FFF;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-cetak { background: #1A73E8; }
        .btn-tutup { background: #37474F; }
        @media print {
            body { background: #FFF; padding: 0; }
            .struk-box { box-shadow: none; width: 100%; max-width: 80mm; padding: 4mm; }
            .tombol-aksi { display: none; }
        }
    </style>
</head>
<body>
    @php
        $trx = $pembayaran->transaksi;
    @endphp
    <div class="struk-box">
        <div class="garis-ganda"></div>
        <div class="center bold" style="font-size: 16px;">MYLAUNDRY STORE</div>
        <div class="center">Struk Pembayaran Laundry</div>
        <div class="garis-ganda"></div>

        <div class="baris"><span>Tanggal</span><span>{{ $pembayaran->tgl_bayar?->format('d/m/Y H:i:s') ?? now()->format('d/m/Y H:i:s') }}</span></div>
        <div class="baris"><span>ID Bayar</span><span class="bold">{{ $pembayaran->id_pembayaran }}</span></div>
        <div class="baris"><span>ID Trx</span><span>{{ $pembayaran->id_transaksi }}</span></div>
        <div class="baris"><span>Pelanggan</span><span class="bold">{{ $trx?->pelanggan?->nama ?? '-' }}</span></div>

        <div class="garis"></div>

        <div class="baris"><span>Jenis</span><span>{{ $trx?->jenis_laundry ?? '-' }}</span></div>
        <div class="baris"><span>Berat</span><span>{{ $trx ? number_format($trx->berat, 2, ',', '.') . ' Kg' : '-' }}</span></div>
        <div class="baris"><span>Harga/Kg</span><span>{{ $trx ? 'Rp ' . number_format($trx->harga_per_kg, 0, ',', '.') : '-' }}</span></div>

        <div class="garis"></div>

        <div class="baris bold" style="font-size: 14px;">
            <span>TOTAL</span>
            <span>Rp {{ number_format($pembayaran->total_bayar, 0, ',', '.') }}</span>
        </div>
        <div class="baris bold" style="font-size: 14px;">
            <span>DIBAYAR</span>
            <span>Rp {{ number_format($pembayaran->uang_bayar, 0, ',', '.') }}</span>
        </div>
        <div class="baris bold" style="font-size: 14px;">
            <span>KEMBALIAN</span>
            <span>Rp {{ number_format($pembayaran->kembalian, 0, ',', '.') }}</span>
        </div>
        <div class="baris" style="margin-top: 4px;">
            <span>Status</span>
            <span class="bold">{{ strtoupper($pembayaran->status_bayar) }}</span>
        </div>

        <div class="garis-ganda"></div>
        <div class="center">Terima Kasih Sudah Datang</div>
        <div class="center">Laundry bersih &amp; rapi</div>
        <div class="garis-ganda"></div>
    </div>

    <div class="tombol-aksi">
        <button type="button" class="btn btn-cetak" onclick="window.print()">@include('komponen.ikon', ['nama' => 'cetak']) Cetak Struk</button>
        <a href="{{ route('pembayaran.index') }}" class="btn btn-tutup">Kembali</a>
    </div>
</body>
</html>
