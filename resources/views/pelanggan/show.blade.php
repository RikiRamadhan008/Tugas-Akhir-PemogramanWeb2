@extends('layout.app')

@section('judul', 'Detail Pelanggan')

@section('konten')
    <div class="page-header">
        <div class="page-title">
            <h1>Detail Pelanggan</h1>
            <p>Informasi lengkap dan riwayat transaksi {{ $pelanggan->nama }}</p>
        </div>
        <div class="page-actions">
            @if ($pelanggan->whatsapp_chat_url)
                <a href="{{ $pelanggan->whatsapp_chat_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-wa">@include('komponen.ikon', ['nama' => 'wa']) Chat WhatsApp</a>
            @endif
            <a href="{{ route('pelanggan.edit', $pelanggan->id_pelanggan) }}" class="btn btn-peringatan">Edit Pelanggan</a>
            <a href="{{ route('transaksi.create', ['id_pelanggan' => $pelanggan->id_pelanggan]) }}" class="btn btn-primer">@include('komponen.ikon', ['nama' => 'tambah']) Transaksi Baru</a>
            <a href="{{ route('pelanggan.index') }}" class="btn btn-netral">&larr; Kembali</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Profil Pelanggan</h2>
        </div>
        <div class="detail-grid">
            <div class="detail-item">
                <div class="detail-label">ID Pelanggan</div>
                <div class="detail-value text-biru">{{ $pelanggan->id_pelanggan }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Nama Lengkap</div>
                <div class="detail-value">{{ $pelanggan->nama }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Nomor HP</div>
                <div class="detail-value">{{ $pelanggan->no_hp }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Tanggal Terdaftar</div>
                <div class="detail-value">{{ $pelanggan->created_at?->format('d/m/Y H:i') ?? '-' }}</div>
            </div>
            <div class="detail-item" style="grid-column: span 2;">
                <div class="detail-label">Alamat</div>
                <div class="detail-value">{{ $pelanggan->alamat }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Riwayat Transaksi ({{ $pelanggan->transaksi->count() }})</h2>
        </div>

        @if ($pelanggan->transaksi->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">@include('komponen.ikon', ['nama' => 'transaksi', 'ukuran' => 36])</div>
                <p>Pelanggan ini belum memiliki riwayat transaksi.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th>Jenis Layanan</th>
                            <th>Berat</th>
                            <th class="text-right">Total Harga</th>
                            <th>Tgl Masuk</th>
                            <th>Status Laundry</th>
                            <th>Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pelanggan->transaksi as $trx)
                            @php
                                $badgeStatus = match($trx->status) {
                                    'Proses' => 'badge-proses',
                                    'Dicuci' => 'badge-dicuci',
                                    'Disetrika' => 'badge-disetrika',
                                    'Selesai' => 'badge-selesai',
                                    'Sudah Diambil' => 'badge-diambil',
                                    default => 'badge-diambil',
                                };
                            @endphp
                            <tr data-row="true">
                                <td class="text-biru text-bold">{{ $trx->id_transaksi }}</td>
                                <td>{{ $trx->jenis_laundry }}</td>
                                <td>{{ number_format($trx->berat, 2, ',', '.') }} Kg</td>
                                <td class="text-right text-bold">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                <td>{{ $trx->tgl_masuk?->format('d/m/Y') ?? '-' }}</td>
                                <td><span class="badge {{ $badgeStatus }}">{{ $trx->status }}</span></td>
                                <td>
                                    @if ($trx->pembayaran)
                                        <span class="badge badge-lunas">Lunas</span>
                                    @else
                                        <span class="badge badge-belum">Belum Lunas</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('transaksi.show', $trx->id_transaksi) }}" class="btn btn-aksen btn-sm">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
