@extends('layout.app')

@section('judul', 'Tambah Layanan')

@section('konten')
    <div class="page-header">
        <div class="page-title">
            <h1>Tambah Master Layanan</h1>
            <p>Tambahkan jenis layanan laundry baru beserta tarif per kilogram</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('layanan.index') }}" class="btn btn-netral">&larr; Kembali</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Form Tambah Layanan</h2>
        </div>

        <form action="{{ route('layanan.store') }}" method="POST">
            @csrf

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="id_layanan">ID Layanan (Otomatis)</label>
                    <input type="text" id="id_layanan" class="form-control" value="{{ $idBaru }}" readonly>
                </div>

                <div class="form-group">
                    <label for="nama_layanan">Nama Layanan <span class="wajib">*</span></label>
                    <input type="text"
                           id="nama_layanan"
                           name="nama_layanan"
                           class="form-control"
                           placeholder="Contoh: Cuci Bedcover"
                           value="{{ old('nama_layanan') }}"
                           required
                           autofocus>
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
                           placeholder="Contoh: 7000"
                           value="{{ old('harga_per_kg') }}"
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
                           value="{{ old('estimasi_hari', 2) }}"
                           required>
                    <span class="form-help">Isi 0 jika selesai di hari yang sama (Express).</span>
                    @error('estimasi_hari') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group col-span-2">
                    <label for="deskripsi">Deskripsi Layanan</label>
                    <textarea id="deskripsi"
                              name="deskripsi"
                              class="form-control"
                              placeholder="Keterangan singkat layanan...">{{ old('deskripsi') }}</textarea>
                    @error('deskripsi') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group col-span-2">
                    <label class="checkbox-row" for="aktif" style="margin-bottom:0;">
                        <input type="checkbox" id="aktif" name="aktif" value="1" {{ old('aktif', true) ? 'checked' : '' }}>
                        <span>Aktif (dapat dipilih saat membuat transaksi baru)</span>
                    </label>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-sukses">@include('komponen.ikon', ['nama' => 'simpan']) Simpan Layanan</button>
                <a href="{{ route('layanan.index') }}" class="btn btn-netral">Batal</a>
            </div>
        </form>
    </div>
@endsection
