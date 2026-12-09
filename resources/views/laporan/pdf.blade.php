<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judulLaporan }} — MyLaundry</title>
    <style>
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #1A1A1A;
            margin: 18px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #1A73E8;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #0F3460;
        }
        .header p {
            margin: 4px 0 0;
            font-size: 11px;
            color: #555;
        }
        .meta {
            margin-bottom: 12px;
            font-size: 10.5px;
            color: #444;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        th {
            background-color: #1A73E8;
            color: #FFFFFF;
            padding: 7px 6px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #1557B0;
        }
        td {
            padding: 6px;
            border: 1px solid #D0D7DE;
        }
        tr:nth-child(even) td {
            background-color: #F6F8FA;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .bold { font-weight: bold; }
        .summary {
            border-top: 2px solid #1A73E8;
            padding-top: 8px;
            text-align: right;
            font-size: 12px;
            font-weight: bold;
            color: #0F3460;
        }
        .footer {
            margin-top: 20px;
            font-size: 9.5px;
            color: #666;
            text-align: right;
        }
        .print-toolbar {
            margin-bottom: 16px;
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        .btn-print {
            padding: 8px 14px;
            background: #1A73E8;
            color: #FFF;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-back {
            padding: 8px 14px;
            background: #37474F;
            color: #FFF;
            border: none;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
        }
        @media print {
            .print-toolbar { display: none; }
            body { margin: 8mm; }
        }
    </style>
</head>
<body>
    @if (! empty($modeCetak))
        <div class="print-toolbar">
            <button type="button" class="btn-print" onclick="window.print()">Cetak Laporan</button>
            <a href="{{ route('laporan.index', request()->query()) }}" class="btn-back">Kembali</a>
        </div>
    @endif

    <div class="header">
        <h1>{{ $judulLaporan }}</h1>
        <p>MyLaundry Web — Sistem Manajemen Laundry</p>
    </div>

    <div class="meta">
        <strong>Ringkasan:</strong> {{ $ringkasan }}<br>
        <strong>Dicetak pada:</strong> {{ now()->format('d/m/Y H:i:s') }} WIB
        @if ($tglDari !== '' || $tglSampai !== '')
            | <strong>Periode:</strong> {{ $tglDari ?: 'Awal' }} s.d. {{ $tglSampai ?: 'Sekarang' }}
        @endif
        @if ($jenis === 'transaksi' && $status !== 'Semua')
            | <strong>Status:</strong> {{ $status }}
        @endif
    </div>

    @if ($jenis === 'transaksi' || $jenis === 'pendapatan')
        <table>
            <thead>
                <tr>
                    <th class="text-center">ID Transaksi</th>
                    <th>Pelanggan</th>
                    <th>Jenis Layanan</th>
                    <th class="text-right">Berat (Kg)</th>
                    <th class="text-right">Harga/Kg</th>
                    <th class="text-right">Total Harga</th>
                    <th class="text-center">Tgl Masuk</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Bayar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $trx)
                    <tr>
                        <td class="text-center">{{ $trx->id_transaksi }}</td>
                        <td>{{ $trx->pelanggan?->nama ?? '-' }}</td>
                        <td>{{ $trx->jenis_laundry }}</td>
                        <td class="text-right">{{ number_format($trx->berat, 2, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($trx->harga_per_kg, 0, ',', '.') }}</td>
                        <td class="text-right bold">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                        <td class="text-center">{{ $trx->tgl_masuk?->format('d/m/Y') ?? '-' }}</td>
                        <td class="text-center">{{ $trx->status }}</td>
                        <td class="text-center">{{ $trx->pembayaran ? 'Lunas' : 'Belum Lunas' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">Tidak ada data transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="summary">
            {{ $jenis === 'pendapatan' ? 'TOTAL PENDAPATAN LUNAS BULAN INI:' : 'GRAND TOTAL:' }}
            Rp {{ number_format($grandTotal, 0, ',', '.') }}
        </div>
    @elseif ($jenis === 'pembayaran')
        <table>
            <thead>
                <tr>
                    <th class="text-center">ID Pembayaran</th>
                    <th class="text-center">ID Transaksi</th>
                    <th>Pelanggan</th>
                    <th>Jenis Layanan</th>
                    <th class="text-right">Total Bayar</th>
                    <th class="text-right">Uang Bayar</th>
                    <th class="text-right">Kembalian</th>
                    <th class="text-center">Tgl Bayar</th>
                    <th class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $p)
                    <tr>
                        <td class="text-center">{{ $p->id_pembayaran }}</td>
                        <td class="text-center">{{ $p->id_transaksi }}</td>
                        <td>{{ $p->transaksi?->pelanggan?->nama ?? '-' }}</td>
                        <td>{{ $p->transaksi?->jenis_laundry ?? '-' }}</td>
                        <td class="text-right bold">Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($p->uang_bayar, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($p->kembalian, 0, ',', '.') }}</td>
                        <td class="text-center">{{ $p->tgl_bayar?->format('d/m/Y H:i') ?? '-' }}</td>
                        <td class="text-center">{{ $p->status_bayar }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">Tidak ada data pembayaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="summary">
            TOTAL PEMBAYARAN DITERIMA: Rp {{ number_format($grandTotal, 0, ',', '.') }}
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th class="text-center">ID</th>
                    <th>Nama Pelanggan</th>
                    <th class="text-center">No. HP</th>
                    <th>Alamat</th>
                    <th class="text-center">Transaksi</th>
                    <th class="text-center">Tgl Daftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $plg)
                    <tr>
                        <td class="text-center">{{ $plg->id_pelanggan }}</td>
                        <td>{{ $plg->nama }}</td>
                        <td class="text-center">{{ $plg->no_hp }}</td>
                        <td>{{ $plg->alamat }}</td>
                        <td class="text-center">{{ $plg->transaksi_count }}</td>
                        <td class="text-center">{{ $plg->created_at?->format('d/m/Y') ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data pelanggan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="summary">
            Total Pelanggan Terdaftar: {{ $data->count() }} orang
        </div>
    @endif

    <div class="footer">
        MyLaundry Web v1.0 &copy; 2026 Riki Ramadhan
    </div>
</body>
</html>
