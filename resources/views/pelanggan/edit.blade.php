@extends('layout.app')

@section('judul', 'Edit Pelanggan')

@section('konten')
    <div class="page-header">
        <div class="page-title">
            <h1>Edit Pelanggan</h1>
            <p>Perbarui data pelanggan {{ $pelanggan->id_pelanggan }}</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('pelanggan.index') }}" class="btn btn-netral">&larr; Kembali</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Form Edit Pelanggan</h2>
        </div>

        <form action="{{ route('pelanggan.update', $pelanggan->id_pelanggan) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="id_pelanggan">ID Pelanggan</label>
                    <input type="text" id="id_pelanggan" class="form-control" value="{{ $pelanggan->id_pelanggan }}" readonly>
                </div>

                <div class="form-group">
                    <label for="no_hp">Nomor HP <span class="wajib">*</span></label>
                    <input type="text"
                           id="no_hp"
                           name="no_hp"
                           class="form-control"
                           value="{{ old('no_hp', $pelanggan->no_hp) }}"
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
                           value="{{ old('nama', $pelanggan->nama) }}"
                           required>
                    @error('nama') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat <span class="wajib">*</span></label>
                    <textarea id="alamat"
                              name="alamat"
                              class="form-control"
                              required>{{ old('alamat', $pelanggan->alamat) }}</textarea>
                    @error('alamat') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-sukses">@include('komponen.ikon', ['nama' => 'simpan']) Simpan Perubahan</button>
                <a href="{{ route('pelanggan.index') }}" class="btn btn-netral">Batal</a>
            </div>
        </form>
    </div>
@endsection
