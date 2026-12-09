@extends('layout.app')

@section('judul', 'Transaksi Baru')

@section('konten')
    <div class="page-header">
        <div class="page-title">
            <h1>Buat Transaksi Laundry</h1>
            <p>Input pesanan laundry pelanggan dan hitung total harga otomatis</p>
        </div>
        <div class="page-actions">
            <a href="{{ route('transaksi.index') }}" class="btn btn-netral">&larr; Kembali</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Form Transaksi Laundry</h2>
        </div>

        @if ($daftarPelanggan->isEmpty() || $daftarLayanan->isEmpty())
            <div class="alert alert-info">
                <div>
                    Pastikan sudah tersedia minimal 1 data <strong>Pelanggan</strong> dan 1 <strong>Layanan aktif</strong> sebelum membuat transaksi.
                </div>
            </div>
        @endif

        <form action="{{ route('transaksi.store') }}" method="POST">
            @csrf

            <div class="form-grid">
                <div class="form-group">
                    <label for="id_transaksi">ID Transaksi (Otomatis)</label>
                    <input type="text" id="id_transaksi" class="form-control" value="{{ $idBaru }}" readonly>
                </div>

                <div class="form-group">
                    <label for="id_pelanggan">Pelanggan <span class="wajib">*</span></label>
                    <select id="id_pelanggan" name="id_pelanggan" class="form-control" required>
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach ($daftarPelanggan as $p)
                            <option value="{{ $p->id_pelanggan }}"
                                {{ old('id_pelanggan', $pelangganTerpilih) === $p->id_pelanggan ? 'selected' : '' }}>
                                {{ $p->id_pelanggan }} - {{ $p->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('id_pelanggan') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="status">Status Laundry <span class="wajib">*</span></label>
                    <select id="status" name="status" class="form-control" required>
                        @foreach ($daftarStatus as $st)
                            <option value="{{ $st }}" {{ old('status', 'Proses') === $st ? 'selected' : '' }}>{{ $st }}</option>
                        @endforeach
                    </select>
                    @error('status') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="id_layanan">Jenis Layanan <span class="wajib">*</span></label>
                    <select id="id_layanan" name="id_layanan" class="form-control" required>
                        <option value="">-- Pilih Layanan --</option>
                        @foreach ($daftarLayanan as $lay)
                            <option value="{{ $lay->id_layanan }}"
                                    data-harga="{{ (int) $lay->harga_per_kg }}"
                                    data-estimasi="{{ $lay->estimasi_hari }}"
                                {{ old('id_layanan') === $lay->id_layanan ? 'selected' : '' }}>
                                {{ $lay->nama_layanan }} (Rp {{ number_format($lay->harga_per_kg, 0, ',', '.') }}/Kg)
                            </option>
                        @endforeach
                    </select>
                    @error('id_layanan') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="berat">Berat (Kg) <span class="wajib">*</span></label>
                    <input type="number"
                           id="berat"
                           name="berat"
                           class="form-control"
                           step="0.01"
                           min="0.1"
                           placeholder="Contoh: 2.5"
                           value="{{ old('berat') }}"
                           required>
                    @error('berat') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="harga_per_kg">Harga/Kg (Rp) <span class="wajib">*</span></label>
                    <input type="number"
                           id="harga_per_kg"
                           name="harga_per_kg"
                           class="form-control"
                           min="100"
                           step="100"
                           placeholder="Otomatis dari layanan"
                           value="{{ old('harga_per_kg') }}"
                           required>
                    @error('harga_per_kg') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="total_harga_preview">Total Harga (Otomatis)</label>
                    <input type="text"
                           id="total_harga_preview"
                           class="form-control highlight-total"
                           value="Rp 0"
                           readonly>
                    <span class="form-help">Dihitung ulang secara otomatis oleh server saat disimpan.</span>
                </div>

                <div class="form-group">
                    <label for="tgl_masuk">Tanggal Masuk <span class="wajib">*</span></label>
                    <input type="date"
                           id="tgl_masuk"
                           name="tgl_masuk"
                           class="form-control"
                           value="{{ old('tgl_masuk', date('Y-m-d')) }}"
                           required>
                    @error('tgl_masuk') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="tgl_selesai">Perkiraan Tanggal Selesai</label>
                    <input type="date"
                           id="tgl_selesai"
                           name="tgl_selesai"
                           class="form-control"
                           value="{{ old('tgl_selesai', date('Y-m-d')) }}">
                    @error('tgl_selesai') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group col-span-3">
                    <label for="catatan">Catatan Tambahan</label>
                    <textarea id="catatan"
                              name="catatan"
                              class="form-control"
                              placeholder="Contoh: Pakaian putih dipisah, jemput antar, dll.">{{ old('catatan') }}</textarea>
                    @error('catatan') <span class="field-error">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-sukses">@include('komponen.ikon', ['nama' => 'simpan']) Simpan Transaksi</button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-netral">Batal</a>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/transaksi.js') }}"></script>
@endpush
