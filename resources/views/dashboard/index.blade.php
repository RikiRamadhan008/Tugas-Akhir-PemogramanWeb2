@extends('layout.app')

@section('judul', 'Dashboard')

@section('konten')
    <div class="page-header">
        <div class="page-title">
            <h1>Dashboard</h1>
            <p>Ringkasan data aktual MyLaundry</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('dashboard') }}" class="btn btn-aksen">@include('komponen.ikon', ['nama' => 'refresh']) Refresh</a>
        </div>
    </div>

    {{-- 6 Kartu Statistik Utama (sesuai DashboardPanel desktop) --}}
    <section class="stats-grid">
        <a href="{{ route('pelanggan.index') }}" class="stat-card stat-blue clickable" title="Klik untuk kelola pelanggan">
            <div class="stat-top">
                <span class="stat-icon">@include('komponen.ikon', ['nama' => 'pelanggan', 'ukuran' => 20])</span>
                <span>Total Pelanggan</span>
            </div>
            <div class="stat-value">{{ number_format($totalPelanggan, 0, ',', '.') }}</div>
            <div class="stat-desc">Klik untuk kelola pelanggan</div>
        </a>

        <a href="{{ route('transaksi.index') }}" class="stat-card stat-cyan clickable" title="Klik untuk lihat transaksi">
            <div class="stat-top">
                <span class="stat-icon">@include('komponen.ikon', ['nama' => 'transaksi', 'ukuran' => 20])</span>
                <span>Total Transaksi</span>
            </div>
            <div class="stat-value">{{ number_format($totalTransaksi, 0, ',', '.') }}</div>
            <div class="stat-desc">Klik untuk lihat transaksi</div>
        </a>

        <div class="stat-card stat-green" title="Total dari seluruh transaksi">
            <div class="stat-top">
                <span class="stat-icon">@include('komponen.ikon', ['nama' => 'pendapatan', 'ukuran' => 20])</span>
                <span>Total Pendapatan</span>
            </div>
            <div class="stat-value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            <div class="stat-desc">Sudah dibayar (Lunas): Rp {{ number_format($totalPembayaranLunas, 0, ',', '.') }}</div>
        </div>

        <a href="{{ route('transaksi.index', ['status' => 'Proses']) }}" class="stat-card stat-orange clickable">
            <div class="stat-top">
                <span class="stat-icon">@include('komponen.ikon', ['nama' => 'proses', 'ukuran' => 20])</span>
                <span>Sedang Diproses</span>
            </div>
            <div class="stat-value">{{ number_format($jumlahProses, 0, ',', '.') }}</div>
            <div class="stat-desc">Status Proses / Dicuci / Disetrika</div>
        </a>

        <a href="{{ route('transaksi.index', ['status' => 'Selesai']) }}" class="stat-card stat-purple clickable">
            <div class="stat-top">
                <span class="stat-icon">@include('komponen.ikon', ['nama' => 'selesai', 'ukuran' => 20])</span>
                <span>Selesai</span>
            </div>
            <div class="stat-value">{{ number_format($jumlahSelesai, 0, ',', '.') }}</div>
            <div class="stat-desc">Laundry siap diambil</div>
        </a>

        <a href="{{ route('transaksi.index', ['status' => 'Sudah Diambil']) }}" class="stat-card stat-slate clickable">
            <div class="stat-top">
                <span class="stat-icon">@include('komponen.ikon', ['nama' => 'diambil', 'ukuran' => 20])</span>
                <span>Sudah Diambil</span>
            </div>
            <div class="stat-value">{{ number_format($jumlahSudahDiambil, 0, ',', '.') }}</div>
            <div class="stat-desc">Laundry yang sudah diambil pelanggan</div>
        </a>
    </section>

    {{-- Baris Informasi Harga & Akses Cepat --}}
    <section class="dashboard-grid-2">
        <div class="card" style="margin-bottom:0;">
            <div class="card-header">
                <h2 class="card-title">Informasi Harga Laundry</h2>
                <a href="{{ route('layanan.index') }}" class="btn btn-aksen btn-sm">Lihat Semua</a>
            </div>
            @if ($daftarLayanan->isEmpty())
                <p class="text-muted">Belum ada layanan aktif terdaftar.</p>
            @else
                <table class="tarif-list">
                    <tbody>
                        @foreach ($daftarLayanan as $layanan)
                            <tr>
                                <td>
                                    <strong>{{ $layanan->nama_layanan }}</strong>
                                    <span class="text-muted" style="font-size:11.5px; display:block;">
                                        Estimasi: {{ $layanan->estimasi_hari === 0 ? 'Selesai hari sama' : $layanan->estimasi_hari . ' hari' }}
                                    </span>
                                </td>
                                <td class="tarif-harga">
                                    Rp {{ number_format($layanan->harga_per_kg, 0, ',', '.') }}/Kg
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <div class="card" style="margin-bottom:0;">
            <div class="card-header">
                <h2 class="card-title">Akses Cepat</h2>
            </div>
            <div class="quick-actions-grid">
                <a href="{{ route('pelanggan.create') }}" class="quick-btn quick-blue">@include('komponen.ikon', ['nama' => 'tambah', 'ukuran' => 17]) Pelanggan Baru</a>
                <a href="{{ route('transaksi.create') }}" class="quick-btn quick-cyan">@include('komponen.ikon', ['nama' => 'transaksi', 'ukuran' => 17]) Transaksi Baru</a>
                <a href="{{ route('pembayaran.index') }}" class="quick-btn quick-green">@include('komponen.ikon', ['nama' => 'pembayaran', 'ukuran' => 17]) Pembayaran</a>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('laporan.index') }}" class="quick-btn quick-purple">@include('komponen.ikon', ['nama' => 'laporan', 'ukuran' => 17]) Laporan</a>
                @else
                    <a href="{{ route('layanan.index') }}" class="quick-btn quick-purple">@include('komponen.ikon', ['nama' => 'layanan', 'ukuran' => 17]) Daftar Tarif</a>
                @endif
            </div>
        </div>
    </section>

    {{-- Daftar Transaksi Terbaru --}}
    <section class="card">
        <div class="card-header">
            <h2 class="card-title">Transaksi Terbaru</h2>
            <a href="{{ route('transaksi.index') }}" class="btn btn-aksen btn-sm">Lihat Semua Transaksi</a>
        </div>

        @if ($transaksiTerbaru->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">@include('komponen.ikon', ['nama' => 'transaksi', 'ukuran' => 36])</div>
                <p>Belum ada data transaksi laundry.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID Transaksi</th>
                            <th>Pelanggan</th>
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
                        @foreach ($transaksiTerbaru as $trx)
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
                                <td>{{ $trx->pelanggan?->nama ?? '-' }}</td>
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
    </section>
@endsection
