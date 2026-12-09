@extends('layout.app')

@section('judul', 'Detail Transaksi')

@section('konten')
    <div class="page-header">
        <div class="page-title">
            <h1>Detail Transaksi {{ $transaksi->id_transaksi }}</h1>
            <p>Informasi pesanan laundry, status pengerjaan, dan status pembayaran</p>
        </div>
        <div class="page-actions">
            @if ($transaksi->whatsapp_url)
                <a href="{{ $transaksi->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-wa">@include('komponen.ikon', ['nama' => 'wa']) Kirim WhatsApp</a>
            @endif
            <a href="{{ route('transaksi.nota', $transaksi->id_transaksi) }}" target="_blank" class="btn btn-cyan">@include('komponen.ikon', ['nama' => 'cetak']) Cetak Nota</a>
            @if ($transaksi->pembayaran)
                <a href="{{ route('pembayaran.struk', $transaksi->pembayaran->id_pembayaran) }}" target="_blank" class="btn btn-primer">@include('komponen.ikon', ['nama' => 'transaksi']) Cetak Struk Bayar</a>
            @else
                <a href="{{ route('pembayaran.index', ['id_transaksi' => $transaksi->id_transaksi]) }}" class="btn btn-sukses">@include('komponen.ikon', ['nama' => 'pembayaran']) Proses Pembayaran</a>
            @endif
            <a href="{{ route('transaksi.edit', $transaksi->id_transaksi) }}" class="btn btn-peringatan">Edit</a>
            <a href="{{ route('transaksi.index') }}" class="btn btn-netral">&larr; Kembali</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Ringkasan Transaksi</h2>
            <form action="{{ route('transaksi.status', $transaksi->id_transaksi) }}" method="POST" style="display:flex; gap:8px; align-items:center;">
                @csrf
                @method('PATCH')
                <label for="status_cepat" style="margin:0; font-size:12.5px; color:#9E9E9E;">Status Laundry:</label>
                <select id="status_cepat" name="status" class="form-control" style="width:auto; padding:6px 10px;">
                    @foreach ($daftarStatus as $st)
                        <option value="{{ $st }}" {{ $transaksi->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primer btn-sm">Perbarui Status</button>
            </form>
        </div>

        <div class="detail-grid">
            <div class="detail-item">
                <div class="detail-label">ID Transaksi</div>
                <div class="detail-value text-biru">{{ $transaksi->id_transaksi }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Pelanggan</div>
                <div class="detail-value">
                    @if ($transaksi->pelanggan)
                        <a href="{{ route('pelanggan.show', $transaksi->pelanggan->id_pelanggan) }}">
                            {{ $transaksi->pelanggan->id_pelanggan }} - {{ $transaksi->pelanggan->nama }}
                        </a>
                        <span class="text-muted" style="font-size:12px; display:block;">{{ $transaksi->pelanggan->no_hp }}</span>
                    @else
                        -
                    @endif
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Jenis Layanan</div>
                <div class="detail-value">{{ $transaksi->jenis_laundry }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Berat &amp; Tarif</div>
                <div class="detail-value">
                    {{ number_format($transaksi->berat, 2, ',', '.') }} Kg &times; Rp {{ number_format($transaksi->harga_per_kg, 0, ',', '.') }}/Kg
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Total Harga</div>
                <div class="detail-value text-kuning" style="font-size:20px;">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Status Pembayaran</div>
                <div class="detail-value">
                    @if ($transaksi->pembayaran)
                        <span class="badge badge-lunas">Lunas ({{ $transaksi->pembayaran->id_pembayaran }})</span>
                    @else
                        <span class="badge badge-belum">Belum Lunas</span>
                    @endif
                </div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Tanggal Masuk</div>
                <div class="detail-value">{{ $transaksi->tgl_masuk?->format('d/m/Y') ?? '-' }}</div>
            </div>
            <div class="detail-item">
                <div class="detail-label">Perkiraan Tanggal Selesai</div>
                <div class="detail-value">{{ $transaksi->tgl_selesai?->format('d/m/Y') ?? '-' }}</div>
            </div>
            <div class="detail-item" style="grid-column: span 2;">
                <div class="detail-label">Catatan</div>
                <div class="detail-value">{{ $transaksi->catatan ?: '-' }}</div>
            </div>
        </div>
    </div>

    @if ($transaksi->pembayaran)
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Detail Pembayaran</h2>
            </div>
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="detail-label">ID Pembayaran</div>
                    <div class="detail-value text-biru">{{ $transaksi->pembayaran->id_pembayaran }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Tanggal Bayar</div>
                    <div class="detail-value">{{ $transaksi->pembayaran->tgl_bayar?->format('d/m/Y H:i') ?? '-' }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Uang Bayar</div>
                    <div class="detail-value">Rp {{ number_format($transaksi->pembayaran->uang_bayar, 0, ',', '.') }}</div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Kembalian</div>
                    <div class="detail-value text-sukses">Rp {{ number_format($transaksi->pembayaran->kembalian, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    @endif
@endsection
