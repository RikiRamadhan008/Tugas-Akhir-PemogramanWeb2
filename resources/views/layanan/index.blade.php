@extends('layout.app')

@section('judul', 'Master Layanan')

@section('konten')
    <div class="page-header">
        <div class="page-title">
            <h1>Master Layanan Laundry</h1>
            <p>
                @if (auth()->user()->isAdmin())
                    Kelola jenis layanan, tarif per kilogram, dan estimasi pengerjaan
                @else
                    Daftar tarif layanan laundry aktif (hanya Admin yang dapat mengubah master layanan)
                @endif
            </p>
        </div>
        @if (auth()->user()->isAdmin())
            <div class="page-actions">
                <a href="{{ route('layanan.create') }}" class="btn btn-primer">@include('komponen.ikon', ['nama' => 'tambah']) Tambah Layanan</a>
            </div>
        @endif
    </div>

    <div class="card">
        <form action="{{ route('layanan.index') }}" method="GET" class="filter-bar">
            <input type="text"
                   name="cari"
                   class="form-control"
                   placeholder="Cari nama layanan / ID..."
                   value="{{ $kataKunci }}"
                   data-filter-table="tabelLayanan"
                   data-filter-count="jumlahLayanan"
                   style="min-width: 260px;">
            <button type="submit" class="btn btn-aksen">@include('komponen.ikon', ['nama' => 'cari']) Cari</button>
            @if ($kataKunci !== '')
                <a href="{{ route('layanan.index') }}" class="btn btn-netral">@include('komponen.ikon', ['nama' => 'reset']) Reset</a>
            @endif
        </form>

        @if ($daftarLayanan->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">@include('komponen.ikon', ['nama' => 'layanan', 'ukuran' => 36])</div>
                <p>Data layanan tidak ditemukan.</p>
            </div>
        @else
            <div class="table-responsive">
                <table id="tabelLayanan" class="data-table">
                    <thead>
                        <tr>
                            <th class="sortable">ID Layanan</th>
                            <th class="sortable">Nama Layanan</th>
                            <th class="sortable text-right">Harga / Kg</th>
                            <th class="sortable">Estimasi</th>
                            <th>Deskripsi</th>
                            <th class="sortable">Status</th>
                            <th class="sortable">Dipakai</th>
                            @if (auth()->user()->isAdmin())
                                <th>Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarLayanan as $item)
                            <tr data-row="true">
                                <td class="text-biru text-bold">{{ $item->id_layanan }}</td>
                                <td class="text-bold">{{ $item->nama_layanan }}</td>
                                <td class="text-right text-kuning text-bold" data-sort="{{ $item->harga_per_kg }}">
                                    Rp {{ number_format($item->harga_per_kg, 0, ',', '.') }}
                                </td>
                                <td data-sort="{{ $item->estimasi_hari }}">
                                    {{ $item->estimasi_hari === 0 ? 'Hari yang sama' : $item->estimasi_hari . ' hari' }}
                                </td>
                                <td class="text-muted">{{ $item->deskripsi ?: '-' }}</td>
                                <td>
                                    @if ($item->aktif)
                                        <span class="badge badge-lunas">Aktif</span>
                                    @else
                                        <span class="badge badge-diambil">Nonaktif</span>
                                    @endif
                                </td>
                                <td data-sort="{{ $item->transaksi_count }}">{{ $item->transaksi_count }}x</td>
                                @if (auth()->user()->isAdmin())
                                    <td>
                                        <div class="aksi-grup">
                                            <a href="{{ route('layanan.edit', $item->id_layanan) }}" class="btn btn-peringatan btn-sm">Edit</a>
                                            <form action="{{ route('layanan.destroy', $item->id_layanan) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-bahaya btn-sm"
                                                        data-judul="Konfirmasi Hapus Layanan"
                                                        data-konfirmasi="Hapus layanan {{ $item->nama_layanan }} ({{ $item->id_layanan }})?">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div>Total: <strong id="jumlahLayanan">{{ $daftarLayanan->count() }}</strong> layanan</div>
            </div>
        @endif
    </div>
@endsection
