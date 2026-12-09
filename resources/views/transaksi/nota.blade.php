<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Transaksi {{ $transaksi->id_transaksi }} — MyLaundry</title>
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
        .nota-box {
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
        .btn-wa { background: #128C7E; }
        .btn-tutup { background: #37474F; }
        @media print {
            body { background: #FFF; padding: 0; }
            .nota-box { box-shadow: none; width: 100%; max-width: 80mm; padding: 4mm; }
            .tombol-aksi { display: none; }
        }
    </style>
</head>
<body>
    <div class="nota-box">
        <div class="center bold" style="font-size: 16px;">MYLAUNDRY STORE</div>
        <div class="center">Nota Tanda Terima Laundry</div>
        <div class="center" style="font-size: 11px;">Titip Cucian, Bawa Pulang Senyuman</div>
        <div class="garis-ganda"></div>

        <div class="baris"><span>ID Trx</span><span class="bold">{{ $transaksi->id_transaksi }}</span></div>
        <div class="baris"><span>Tgl Masuk</span><span>{{ $transaksi->tgl_masuk?->format('d/m/Y') ?? '-' }}</span></div>
        <div class="baris"><span>Est. Selesai</span><span>{{ $transaksi->tgl_selesai?->format('d/m/Y') ?? '-' }}</span></div>
        <div class="baris"><span>Pelanggan</span><span class="bold">{{ $transaksi->pelanggan?->nama ?? '-' }}</span></div>
        <div class="baris"><span>No. HP</span><span>{{ $transaksi->pelanggan?->no_hp ?? '-' }}</span></div>

        <div class="garis"></div>

        <div class="baris"><span>Layanan</span><span class="bold">{{ $transaksi->jenis_laundry }}</span></div>
        <div class="baris"><span>Berat</span><span>{{ number_format($transaksi->berat, 2, ',', '.') }} Kg</span></div>
        <div class="baris"><span>Harga / Kg</span><span>Rp {{ number_format($transaksi->harga_per_kg, 0, ',', '.') }}</span></div>
        <div class="baris"><span>Status</span><span class="bold">{{ $transaksi->status }}</span></div>

        <div class="garis"></div>

        <div class="baris bold" style="font-size: 15px;">
            <span>TOTAL BIAYA</span>
            <span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
        </div>
        <div class="baris">
            <span>Pembayaran</span>
            <span class="bold">{{ $transaksi->pembayaran ? 'LUNAS' : 'BELUM LUNAS' }}</span>
        </div>

        @if ($transaksi->catatan)
            <div class="garis"></div>
            <div><span class="bold">Catatan:</span> {{ $transaksi->catatan }}</div>
        @endif

        <div class="garis-ganda"></div>
        <div class="center">Simpan nota ini saat pengambilan</div>
        <div class="center">Terima kasih telah mempercayakan cucian Anda</div>
        <div class="center" style="font-size: 11px; margin-top: 6px;">Dicetak: {{ now()->format('d/m/Y H:i:s') }}</div>
    </div>

    <div class="tombol-aksi">
        <button type="button" class="btn btn-cetak" onclick="window.print()">@include('komponen.ikon', ['nama' => 'cetak']) Cetak Nota</button>
        @if ($transaksi->whatsapp_url)
            <a href="{{ $transaksi->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-wa">@include('komponen.ikon', ['nama' => 'wa']) Kirim WA</a>
        @endif
        <a href="{{ route('transaksi.show', $transaksi->id_transaksi) }}" class="btn btn-tutup">Kembali</a>
    </div>
</body>
</html>
