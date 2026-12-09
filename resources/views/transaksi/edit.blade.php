@extends('layout.app')

@section('judul', 'Edit Transaksi')

@section('konten')
    <div class="page-header">
        <div class="page-title">
            <h1>Edit Transaksi</h1>
            <p>Perbarui data transaksi {{ $transaksi->id_transaksi }}</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('transaksi.show', $transaksi->id_transaksi) }}" class="btn btn-aksen">Lihat Detail</a>
            <a href="{{ route('transaksi.index') }}" class="btn btn-netral">&larr; Kembali</a>
        </div>
    </div>

    @if ($sudahDibayar)
        <div class="alert alert-info">
            <div>
                <strong>Transaksi Sudah Lunas:</strong> Data pelanggan, layanan, berat, dan harga dikunci agar tetap sinkron dengan catatan pembayaran. Anda tetap dapat mengubah <strong>Status Laundry</strong>, <strong>Tanggal Selesai</strong>, dan <strong>Catatan</strong>.
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Form Edit Transaksi</h2>
        </div>

        <form action="{{ route('transaksi.update', $transaksi->id_transaksi) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <div class="form-group">
                    <label for="id_transaksi">ID Transaksi</label>
                    <input type="text" id="id_transaksi" class="form-control" value="{{ $transaksi->id_transaksi }}" readonly>
                </div>

                <div class="form-group">
                    <label for="id_pelanggan">Pelanggan <span class="wajib">*</span></label>
                    <select id="id_pelanggan" name="id_pelanggan" class="form-control" {{ $sudahDibayar ? 'disabled' : 'required' }}>
                        @foreach ($daftarPelanggan as $p)
                            <option value="{{ $p->id_pelanggan }}"
                                {{ old('id_pelanggan', $transaksi->id_pelanggan) === $p->id_pelanggan ? 'selected' : '' }}>
                                {{ $p->id_pelanggan }} - {{ $p->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="status">Status Laundry <span class="wajib">*</span></label>
                    <select id="status" name="status" class="form-control" required>
                        @foreach ($daftarStatus as $st)
                            <option value="{{ $st }}" {{ old('status', $transaksi->status) === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="id_layanan">Jenis Layanan <span class="wajib">*</span></label>
                    <select id="id_layanan" name="id_layanan" class="form-control" {{ $sudahDibayar ? 'disabled' : 'required' }}>
                        @foreach ($daftarLayanan as $lay)
                            <option value="{{ $lay->id_layanan }}"
                                    data-harga="{{ (int) $lay->harga_per_kg }}"
                                    data-estimasi="{{ $lay->estimasi_hari }}"
                                {{ old('id_layanan', $transaksi->id_layanan) === $lay->id_layanan ? 'selected' : '' }}>
                                {{ $lay->nama_layanan }} (Rp {{ number_format($lay->harga_per_kg, 0, ',', '.') }}/Kg)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="berat">Berat (Kg) <span class="wajib">*</span></label>
                    <input type="number"
                           id="berat"
                           name="berat"
                           class="form-control"
                           step="0.01"
                           min="0.1"
                           value="{{ old('berat', $transaksi->berat) }}"
                           {{ $sudahDibayar ? 'readonly' : 'required' }}>
                </div>

                <div class="form-group">
                    <label for="harga_per_kg">Harga/Kg (Rp) <span class="wajib">*</span></label>
                    <input type="number"
                           id="harga_per_kg"
                           name="harga_per_kg"
                           class="form-control"
                           min="100"
                           step="100"
                           value="{{ old('harga_per_kg', (int) $transaksi->harga_per_kg) }}"
                           {{ $sudahDibayar ? 'readonly' : 'required' }}>
                </div>

                <div class="form-group">
                    <label for="total_harga_preview">Total Harga</label>
                    <input type="text"
                           id="total_harga_preview"
                           class="form-control highlight-total"
                           value="Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}"
                           readonly>
                </div>

                <div class="form-group">
                    <label for="tgl_masuk">Tanggal Masuk <span class="wajib">*</span></label>
                    <input type="date"
                           id="tgl_masuk"
                           name="tgl_masuk"
                           class="form-control"
                           value="{{ old('tgl_masuk', $transaksi->tgl_masuk?->format('Y-m-d')) }}"
                           {{ $sudahDibayar ? 'readonly' : 'required' }}>
                </div>

                <div class="form-group">
                    <label for="tgl_selesai">Perkiraan Tanggal Selesai</label>
                    <input type="date"
                           id="tgl_selesai"
                           name="tgl_selesai"
                           class="form-control"
                           value="{{ old('tgl_selesai', $transaksi->tgl_selesai?->format('Y-m-d')) }}">
                </div>

                <div class="form-group col-span-3">
                    <label for="catatan">Catatan</label>
                    <textarea id="catatan"
                              name="catatan"
                              class="form-control">{{ old('catatan', $transaksi->catatan) }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-sukses">@include('komponen.ikon', ['nama' => 'simpan']) Simpan Perubahan</button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-netral">Batal</a>
            </div>
        </form>
    </div>
@endsection

@if (! $sudahDibayar)
    @push('scripts')
        <script src="{{ asset('js/transaksi.js') }}"></script>
    @endpush
@endif
