@extends('layout.app')

@section('judul', 'Laporan')

@section('konten')
    @php
        $queryExport = request()->only(['jenis', 'bulan', 'tahun', 'tgl_dari', 'tgl_sampai', 'status']);
        $queryExport['jenis'] = $jenis;
    @endphp

    <div class="page-header">
        <div class="page-title">
            <h1>Laporan</h1>
            <p>Buat, filter, cetak, dan ekspor laporan data laundry ke PDF</p>
        </div>
    </div>

    <div class="split-laporan">
        {{-- Panel Pengaturan Laporan (sesuai LaporanPanel desktop) --}}
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Pengaturan Laporan</h2>
            </div>

            <form action="{{ route('laporan.index') }}" method="GET">
                <div class="form-group">
                    <label for="jenisLaporan">Jenis Laporan</label>
                    <select id="jenisLaporan" name="jenis" class="form-control">
                        <option value="transaksi" {{ $jenis === 'transaksi' ? 'selected' : '' }}>Laporan Semua Transaksi</option>
                        <option value="pendapatan" {{ $jenis === 'pendapatan' ? 'selected' : '' }}>Laporan Pendapatan per Bulan</option>
                        <option value="pembayaran" {{ $jenis === 'pembayaran' ? 'selected' : '' }}>Laporan Pembayaran</option>
                        <option value="pelanggan" {{ $jenis === 'pelanggan' ? 'selected' : '' }}>Laporan Data Pelanggan</option>
                    </select>
                </div>

                {{-- Filter Bulan & Tahun (khusus Pendapatan) --}}
                <div id="grupBulanTahun">
                    <div class="form-group">
                        <label for="bulan">Bulan</label>
                        <select id="bulan" name="bulan" class="form-control">
                            @foreach ($daftarBulan as $num => $nama)
                                <option value="{{ $num }}" {{ $bulan === $num ? 'selected' : '' }}>{{ $nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="tahun">Tahun</label>
                        <select id="tahun" name="tahun" class="form-control">
                            @foreach ($daftarTahun as $th)
                                <option value="{{ $th }}" {{ $tahun === $th ? 'selected' : '' }}>{{ $th }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Filter Rentang Tanggal (Transaksi & Pembayaran) --}}
                <div id="grupRentangTanggal">
                    <div class="form-group">
                        <label for="tgl_dari">Dari Tanggal</label>
                        <input type="date" id="tgl_dari" name="tgl_dari" class="form-control" value="{{ $tglDari }}">
                    </div>
                    <div class="form-group">
                        <label for="tgl_sampai">Sampai Tanggal</label>
                        <input type="date" id="tgl_sampai" name="tgl_sampai" class="form-control" value="{{ $tglSampai }}">
                    </div>
                </div>

                {{-- Filter Status Laundry (khusus Transaksi) --}}
                <div id="grupStatus">
                    <div class="form-group">
                        <label for="status">Filter Status Laundry</label>
                        <select id="status" name="status" class="form-control">
                            <option value="Semua" {{ $status === 'Semua' ? 'selected' : '' }}>Semua Status</option>
                            @foreach ($daftarStatus as $st)
                                <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="login-divider" style="margin: 16px 0;"></div>

                <div style="display:flex; flex-direction:column; gap:10px;">
                    <button type="submit" class="btn btn-primer btn-block">@include('komponen.ikon', ['nama' => 'laporan']) Buat Laporan</button>
                    <a href="{{ route('laporan.pdf', $queryExport) }}" class="btn btn-bahaya btn-block">@include('komponen.ikon', ['nama' => 'pdf']) Export PDF</a>
                    <a href="{{ route('laporan.cetak', $queryExport) }}" target="_blank" class="btn btn-netral btn-block">@include('komponen.ikon', ['nama' => 'cetak']) Print Laporan</a>
                </div>
            </form>
        </div>

        {{-- Panel Preview Laporan --}}
        <div class="card">
            <div class="card-header">
                <div>
                    <h2 class="card-title">{{ $judulLaporan }}</h2>
                    <span class="text-muted" style="font-size:12.5px;">{{ $ringkasan }}</span>
                </div>
            </div>

            @if ($data->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon">@include('komponen.ikon', ['nama' => 'laporan', 'ukuran' => 36])</div>
                    <p>Tidak ada data untuk filter laporan yang dipilih.</p>
                </div>
            @elseif ($jenis === 'transaksi')
                <div class="table-responsive">
                    <table class="data-table compact">
                        <thead>
                            <tr>
                                <th>ID Transaksi</th>
                                <th>Pelanggan</th>
                                <th>Layanan</th>
                                <th class="text-right">Berat</th>
                                <th class="text-right">Total</th>
                                <th>Tgl Masuk</th>
                                <th>Status</th>
                                <th>Bayar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $trx)
                                <tr data-row="true">
                                    <td class="text-biru text-bold nowrap">{{ $trx->id_transaksi }}</td>
                                    <td>{{ $trx->pelanggan?->nama ?? '-' }}</td>
                                    <td class="nowrap">{{ $trx->jenis_laundry }}</td>
                                    <td class="text-right nowrap">{{ number_format($trx->berat, 2, ',', '.') }} Kg</td>
                                    <td class="text-right text-bold text-kuning nowrap">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                    <td class="nowrap">{{ $trx->tgl_masuk?->format('d/m/Y') ?? '-' }}</td>
                                    <td class="nowrap">{{ $trx->status }}</td>
                                    <td>
                                        @if ($trx->pembayaran)
                                            <span class="badge badge-lunas">Lunas</span>
                                        @else
                                            <span class="badge badge-belum">Belum Lunas</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @elseif ($jenis === 'pendapatan')
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID Transaksi</th>
                                <th>Pelanggan</th>
                                <th>Jenis Layanan</th>
                                <th class="text-right">Berat (Kg)</th>
                                <th class="text-right">Total Harga</th>
                                <th>Tgl Masuk</th>
                                <th>Status Laundry</th>
                                <th>Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $trx)
                                <tr data-row="true">
                                    <td class="text-biru text-bold">{{ $trx->id_transaksi }}</td>
                                    <td>{{ $trx->pelanggan?->nama ?? '-' }}</td>
                                    <td>{{ $trx->jenis_laundry }}</td>
                                    <td class="text-right">{{ number_format($trx->berat, 2, ',', '.') }}</td>
                                    <td class="text-right text-bold text-kuning">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                    <td>{{ $trx->tgl_masuk?->format('d/m/Y') ?? '-' }}</td>
                                    <td>{{ $trx->status }}</td>
                                    <td>
                                        @if ($trx->pembayaran)
                                            <span class="badge badge-lunas">Lunas</span>
                                        @else
                                            <span class="badge badge-belum">Belum Lunas</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @elseif ($jenis === 'pembayaran')
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID Pembayaran</th>
                                <th>ID Transaksi</th>
                                <th>Pelanggan</th>
                                <th>Jenis Layanan</th>
                                <th class="text-right">Total Bayar</th>
                                <th class="text-right">Uang Bayar</th>
                                <th class="text-right">Kembalian</th>
                                <th>Tgl Bayar</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $p)
                                <tr data-row="true">
                                    <td class="text-biru text-bold">{{ $p->id_pembayaran }}</td>
                                    <td>{{ $p->id_transaksi }}</td>
                                    <td>{{ $p->transaksi?->pelanggan?->nama ?? '-' }}</td>
                                    <td>{{ $p->transaksi?->jenis_laundry ?? '-' }}</td>
                                    <td class="text-right text-bold text-kuning">Rp {{ number_format($p->total_bayar, 0, ',', '.') }}</td>
                                    <td class="text-right">Rp {{ number_format($p->uang_bayar, 0, ',', '.') }}</td>
                                    <td class="text-right text-sukses">Rp {{ number_format($p->kembalian, 0, ',', '.') }}</td>
                                    <td>{{ $p->tgl_bayar?->format('d/m/Y H:i') ?? '-' }}</td>
                                    <td><span class="badge badge-lunas">{{ $p->status_bayar }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID Pelanggan</th>
                                <th>Nama Pelanggan</th>
                                <th>No. HP</th>
                                <th>Alamat</th>
                                <th class="text-right">Jumlah Transaksi</th>
                                <th>Tgl Daftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $plg)
                                <tr data-row="true">
                                    <td class="text-biru text-bold">{{ $plg->id_pelanggan }}</td>
                                    <td>{{ $plg->nama }}</td>
                                    <td>{{ $plg->no_hp }}</td>
                                    <td>{{ $plg->alamat }}</td>
                                    <td class="text-right">{{ $plg->transaksi_count }}</td>
                                    <td>{{ $plg->created_at?->format('d/m/Y') ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/laporan.js') }}"></script>
@endpush
