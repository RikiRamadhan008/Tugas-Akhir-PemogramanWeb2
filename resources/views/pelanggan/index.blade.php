@extends('layout.app')

@section('judul', 'Data Pelanggan')

@section('konten')
    <div class="page-header">
        <div class="page-title">
            <h1>Data Pelanggan</h1>
            <p>Kelola data pelanggan laundry</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('pelanggan.create') }}" class="btn btn-primer">@include('komponen.ikon', ['nama' => 'tambah']) Tambah Pelanggan</a>
        </div>
    </div>

    <div class="card">
        <form action="{{ route('pelanggan.index') }}" method="GET" class="filter-bar">
            <input type="text"
                   name="cari"
                   class="form-control"
                   placeholder="Cari nama / ID / No. HP..."
                   value="{{ $kataKunci }}"
                   data-filter-table="tabelPelanggan"
                   data-filter-count="jumlahPelanggan"
                   style="min-width: 260px;">
            <button type="submit" class="btn btn-aksen">@include('komponen.ikon', ['nama' => 'cari']) Cari</button>
            @if ($kataKunci !== '')
                <a href="{{ route('pelanggan.index') }}" class="btn btn-netral">@include('komponen.ikon', ['nama' => 'reset']) Reset</a>
            @endif
        </form>

        @if ($daftarPelanggan->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">@include('komponen.ikon', ['nama' => 'pelanggan', 'ukuran' => 36])</div>
                <p>Data pelanggan tidak ditemukan.</p>
            </div>
        @else
            <div class="table-responsive">
                <table id="tabelPelanggan" class="data-table">
                    <thead>
                        <tr>
                            <th class="sortable">ID Pelanggan</th>
                            <th class="sortable">Nama</th>
                            <th class="sortable">No. HP</th>
                            <th class="sortable">Alamat</th>
                            <th class="sortable">Transaksi</th>
                            <th class="sortable">Tgl. Daftar</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($daftarPelanggan as $p)
                            <tr data-row="true">
                                <td class="text-biru text-bold">{{ $p->id_pelanggan }}</td>
                                <td>{{ $p->nama }}</td>
                                <td>{{ $p->no_hp }}</td>
                                <td>{{ $p->alamat }}</td>
                                <td data-sort="{{ $p->transaksi_count }}">{{ $p->transaksi_count }} transaksi</td>
                                <td>{{ $p->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td>
                                    <div class="aksi-grup">
                                        <a href="{{ route('pelanggan.show', $p->id_pelanggan) }}" class="btn btn-aksen btn-sm">Detail</a>
                                        <a href="{{ route('pelanggan.edit', $p->id_pelanggan) }}" class="btn btn-peringatan btn-sm">Edit</a>
                                        @if (auth()->user()->isAdmin())
                                            <form action="{{ route('pelanggan.destroy', $p->id_pelanggan) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-bahaya btn-sm"
                                                        data-judul="Konfirmasi Hapus Pelanggan"
                                                        data-konfirmasi="Apakah Anda yakin ingin menghapus pelanggan {{ $p->nama }} ({{ $p->id_pelanggan }})?">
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
                <div>Total: <strong id="jumlahPelanggan">{{ $daftarPelanggan->count() }}</strong> pelanggan</div>
            </div>
        @endif
    </div>
@endsection
