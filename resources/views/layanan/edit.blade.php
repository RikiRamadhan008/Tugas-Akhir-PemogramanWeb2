@extends('layout.app')

@section('judul', 'Edit Layanan')

@section('konten')
    <div class="page-header">
        <div class="page-title">
            <h1>Edit Master Layanan</h1>
            <p>Perbarui tarif atau keterangan layanan {{ $layanan->id_layanan }}</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('layanan.index') }}" class="btn btn-netral">&larr; Kembali</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Form Edit Layanan</h2>
        </div>

        <form action="{{ route('layanan.update', $layanan->id_layanan) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="id_layanan">ID Layanan</label>
                    <input type="text" id="id_layanan" class="form-control" value="{{ $layanan->id_layanan }}" readonly>
                </div>

                <div class="form-group">
                    <label for="nama_layanan">Nama Layanan <span class="wajib">*</span></label>
                    <input type="text"
                           id="nama_layanan"
                           name="nama_layanan"
                           class="form-control"
                           value="{{ old('nama_layanan', $layanan->nama_layanan) }}"
                           required>
                    @error('nama_layanan') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="harga_per_kg">Harga per Kg (Rp) <span class="wajib">*</span></label>
                    <input type="number"
                           id="harga_per_kg"
                           name="harga_per_kg"
                           class="form-control"
                           min="100"
                           step="100"
                           value="{{ old('harga_per_kg', (int) $layanan->harga_per_kg) }}"
                           required>
                    @error('harga_per_kg') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="estimasi_hari">Estimasi Pengerjaan (Hari) <span class="wajib">*</span></label>
                    <input type="number"
                           id="estimasi_hari"
                           name="estimasi_hari"
                           class="form-control"
                           min="0"
                           max="30"
                           value="{{ old('estimasi_hari', $layanan->estimasi_hari) }}"
                           required>
                    @error('estimasi_hari') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group col-span-2">
                    <label for="deskripsi">Deskripsi Layanan</label>
                    <textarea id="deskripsi"
                              name="deskripsi"
                              class="form-control">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
                    @error('deskripsi') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group col-span-2">
                    <label class="checkbox-row" for="aktif" style="margin-bottom:0;">
                        <input type="checkbox" id="aktif" name="aktif" value="1" {{ old('aktif', $layanan->aktif) ? 'checked' : '' }}>
                        <span>Aktif (dapat dipilih saat membuat transaksi baru)</span>
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-sukses">@include('komponen.ikon', ['nama' => 'simpan']) Simpan Perubahan</button>
                <a href="{{ route('layanan.index') }}" class="btn btn-netral">Batal</a>
            </div>
        </form>
    </div>
@endsection
