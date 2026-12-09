@extends('layout.app')

@section('judul', 'Tambah Pelanggan')

@section('konten')
    <div class="page-header">
        <div class="page-title">
            <h1>Tambah Pelanggan Baru</h1>
            <p>Lengkapi data pelanggan untuk pendaftaran laundry</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('pelanggan.index') }}" class="btn btn-netral">&larr; Kembali</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Form Data Pelanggan</h2>
        </div>

        <form action="{{ route('pelanggan.store') }}" method="POST">
            @csrf

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="id_pelanggan">ID Pelanggan (Otomatis)</label>
                    <input type="text" id="id_pelanggan" class="form-control" value="{{ $idBaru }}" readonly>
                </div>

                <div class="form-group">
                    <label for="no_hp">Nomor HP <span class="wajib">*</span></label>
                    <input type="text"
                           id="no_hp"
                           name="no_hp"
                           class="form-control"
                           placeholder="08xxxxxxxxxx"
                           value="{{ old('no_hp') }}"
                           required>
                    <span class="form-help">Hanya angka, 8–15 digit.</span>
                    @error('no_hp') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="nama">Nama Pelanggan <span class="wajib">*</span></label>
                    <input type="text"
                           id="nama"
                           name="nama"
                           class="form-control"
                           placeholder="Nama lengkap pelanggan"
                           value="{{ old('nama') }}"
                           required
                           autofocus>
                    @error('nama') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat <span class="wajib">*</span></label>
                    <textarea id="alamat"
                              name="alamat"
                              class="form-control"
                              placeholder="Alamat lengkap pelanggan"
                              required>{{ old('alamat') }}</textarea>
                    @error('alamat') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-sukses">@include('komponen.ikon', ['nama' => 'simpan']) Simpan Pelanggan</button>
                <a href="{{ route('pelanggan.index') }}" class="btn btn-netral">Batal</a>
            </div>
        </form>
    </div>
@endsection
