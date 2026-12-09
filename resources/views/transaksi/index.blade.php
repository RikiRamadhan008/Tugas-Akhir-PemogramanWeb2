@extends('layout.app')

@section('judul', 'Transaksi Laundry')

@section('konten')
    <div class="page-header">
        <div class="page-title">
            <h1>Transaksi Laundry</h1>
            <p>Kelola transaksi laundry, status pengerjaan, dan pencetakan nota</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('transaksi.create') }}" class="btn btn-primer">@include('komponen.ikon', ['nama' => 'tambah']) Transaksi Baru</a>
        </div>
    </div>

    <div class="card">
        <form action="{{ route('transaksi.index') }}" method="GET" class="filter-bar">
            <select name="status" class="form-control" aria-label="Filter Status">
                <option value="Semua" {{ $filterStatus === 'Semua' ? 'selected' : '' }}>Semua Status</option>
                @foreach ($daftarStatus as $st)
                    <option value="{{ $st }}" {{ $filterStatus === $st ? 'selected' : '' }}>{{ $st }}</option>
                @endforeach
            </select>

            <input type="text"
                   name="cari"
                   class="form-control"
                   placeholder="Cari nama pelanggan / ID transaksi..."
                   value="{{ $kataKunci }}"
                   data-filter-table="tabelTransaksi"
                   data-filter-count="jumlahTransaksi"
                   style="min-width: 240px;">

            <button type="submit" class="btn btn-aksen">@include('komponen.ikon', ['nama' => 'cari']) Filter</button>

            @if ($kataKunci !== '' || $filterStatus !== 'Semua')
                <a href="{{ route('transaksi.index') }}" class="btn btn-netral">@include('komponen.ikon', ['nama' => 'reset']) Reset</a>
            @endif
        </form>

        @if ($daftarTransaksi->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">@include('komponen.ikon', ['nama' => 'transaksi', 'ukuran' => 36])</div>
                <p>Tidak ada data transaksi yang sesuai dengan filter.</p>
            </div>
        @else
            <div class="table-responsive">
                <table id="tabelTransaksi" class="data-table compact">
                    <thead>
                        <tr>
                            <th class="sortable">ID Transaksi</th>
                            <th class="sortable">Pelanggan</th>
                            <th class="sortable">Layanan</th>
                            <th class="sortable text-right">Berat &amp; Tarif</th>
                            <th class="sortable text-right">Total</th>
                            <th class="sortable">Masuk / Selesai</th>
                            <th class="sortable">Status Laundry</th>
                            <th class="sortable">Bayar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarTransaksi as $trx)
                            @php
                                $rowClass = match($trx->status) {
                                    'Proses' => 'row-status-proses',
                                    'Dicuci' => 'row-status-dicuci',
                                    'Disetrika' => 'row-status-disetrika',
                                    'Selesai' => 'row-status-selesai',
                                    'Sudah Diambil' => 'row-status-diambil',
                                    default => '',
                                };
                            @endphp
                            <tr data-row="true" class="{{ $rowClass }}">
                                <td class="text-biru text-bold nowrap">{{ $trx->id_transaksi }}</td>
                                <td>{{ $trx->pelanggan?->nama ?? '-' }}</td>
                                <td class="nowrap">{{ $trx->jenis_laundry }}</td>
                                <td class="text-right nowrap" data-sort="{{ $trx->berat }}">
                                    <strong>{{ number_format($trx->berat, 2, ',', '.') }} Kg</strong>
                                    <span class="text-muted" style="font-size:11px; display:block;">@ Rp {{ number_format($trx->harga_per_kg, 0, ',', '.') }}</span>
                                </td>
                                <td class="text-right text-bold text-kuning nowrap" data-sort="{{ $trx->total_harga }}">Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                                <td class="nowrap" style="font-size:12px;">
                                    {{ $trx->tgl_masuk?->format('d/m/Y') ?? '-' }}
                                    <span class="text-muted" style="font-size:11px; display:block;">Est: {{ $trx->tgl_selesai?->format('d/m/Y') ?? '-' }}</span>
                                </td>
                                <td>
                                    <form action="{{ route('transaksi.status', $trx->id_transaksi) }}" method="POST" style="display:inline-flex; gap:4px; align-items:center;">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status"
                                                class="form-control"
                                                style="padding:4px 6px; font-size:12px; width:auto;"
                                                onchange="this.form.submit()"
                                                aria-label="Ubah status {{ $trx->id_transaksi }}">
                                            @foreach ($daftarStatus as $st)
                                                <option value="{{ $st }}" {{ $trx->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    @if ($trx->pembayaran)
                                        <span class="badge badge-lunas">Lunas</span>
                                    @else
                                        <a href="{{ route('pembayaran.index', ['id_transaksi' => $trx->id_transaksi]) }}" class="badge badge-belum" title="Klik untuk memproses pembayaran">Belum Lunas</a>
                                    @endif
                                </td>
                                <td>
                                    <div class="aksi-grup">
                                        <a href="{{ route('transaksi.show', $trx->id_transaksi) }}" class="btn btn-aksen btn-sm">Detail</a>
                                        <a href="{{ route('transaksi.edit', $trx->id_transaksi) }}" class="btn btn-peringatan btn-sm">Edit</a>
                                        <a href="{{ route('transaksi.nota', $trx->id_transaksi) }}" target="_blank" class="btn btn-cyan btn-sm">Nota</a>
                                        @if ($trx->whatsapp_url)
                                            <a href="{{ $trx->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-wa btn-sm" title="Kirim notifikasi/nota via WhatsApp">WA</a>
                                        @endif
                                        @if (auth()->user()->isAdmin())
                                            <form action="{{ route('transaksi.destroy', $trx->id_transaksi) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-bahaya btn-sm"
                                                        data-judul="Konfirmasi Hapus Transaksi"
                                                        data-konfirmasi="Hapus transaksi {{ $trx->id_transaksi }}?">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div>Total: <strong id="jumlahTransaksi">{{ $daftarTransaksi->count() }}</strong> transaksi</div>
            </div>
        @endif
    </div>
@endsection
