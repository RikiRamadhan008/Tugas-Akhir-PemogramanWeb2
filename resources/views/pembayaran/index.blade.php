@extends('layout.app')

@section('judul', 'Pembayaran Laundry')

@section('konten')
    <div class="page-header">
        <div class="page-title">
            <h1>Pembayaran Laundry</h1>
            <p>Proses pembayaran transaksi pelanggan dan cetak struk</p>
        </div>
        @if (session('pembayaran_baru_id'))
            <div class="page-actions">
                <a href="{{ route('pembayaran.struk', session('pembayaran_baru_id')) }}" target="_blank" class="btn btn-primer">
                    @include('komponen.ikon', ['nama' => 'cetak']) Cetak Struk {{ session('pembayaran_baru_id') }}
                </a>
            </div>
        @endif
    </div>

    <div class="split-pembayaran">
        {{-- Kiri: Form Pembayaran (sesuai PembayaranPanel desktop) --}}
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Form Pembayaran</h2>
            </div>

            <form action="{{ route('pembayaran.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="id_pembayaran">ID Pembayaran (Otomatis)</label>
                    <input type="text" id="id_pembayaran" class="form-control" value="{{ $idPembayaranBaru }}" readonly>
                </div>

                <div class="form-group">
                    <label for="id_transaksi">Pilih Transaksi (Belum Bayar) <span class="wajib">*</span></label>
                    <select id="id_transaksi" name="id_transaksi" class="form-control" required>
                        <option value="">-- Pilih Transaksi Belum Bayar --</option>
                        @foreach ($transaksiBelumBayar as $trx)
                            <option value="{{ $trx->id_transaksi }}"
                                    data-nama="{{ $trx->pelanggan?->nama ?? '-' }}"
                                    data-jenis="{{ $trx->jenis_laundry }}"
                                    data-berat="{{ number_format($trx->berat, 2, '.', '') }}"
                                    data-total="{{ $trx->total_harga }}"
                                {{ $transaksiTerpilih === $trx->id_transaksi ? 'selected' : '' }}>
                                {{ $trx->id_transaksi }} | {{ $trx->pelanggan?->nama ?? '-' }} | Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                    @if ($transaksiBelumBayar->isEmpty())
                        <span class="form-help">Semua transaksi saat ini sudah lunas dibayar.</span>
                    @endif
                    @error('id_transaksi') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="nama_pelanggan">Nama Pelanggan</label>
                    <input type="text" id="nama_pelanggan" class="form-control" readonly placeholder="-">
                </div>

                <div class="form-grid-2" style="margin-bottom: 14px;">
                    <div class="form-group">
                        <label for="jenis_laundry">Jenis Layanan</label>
                        <input type="text" id="jenis_laundry" class="form-control" readonly placeholder="-">
                    </div>
                    <div class="form-group">
                        <label for="berat_laundry">Berat</label>
                        <input type="text" id="berat_laundry" class="form-control" readonly placeholder="-">
                    </div>
                </div>

                <div class="login-divider" style="margin: 14px 0;"></div>

                <div class="form-group">
                    <label for="total_tagihan">Total Tagihan</label>
                    <input type="text" id="total_tagihan" class="form-control highlight-tagihan" readonly placeholder="Rp 0">
                </div>

                <div class="form-group">
                    <label for="uang_bayar">Uang Bayar (Rp) <span class="wajib">*</span></label>
                    <input type="number"
                           id="uang_bayar"
                           name="uang_bayar"
                           class="form-control"
                           min="0"
                           step="100"
                           placeholder="Masukkan jumlah uang..."
                           value="{{ old('uang_bayar') }}"
                           required>
                    @error('uang_bayar') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label for="kembalian_preview">Kembalian</label>
                    <input type="text" id="kembalian_preview" class="form-control highlight-kembalian" readonly placeholder="Rp 0">
                </div>

                <div class="form-actions">
                    <button type="submit" id="btnProsesBayar" class="btn btn-sukses" style="flex:1;">@include('komponen.ikon', ['nama' => 'pembayaran']) BAYAR</button>
                    <button type="button" id="btnResetPembayaran" class="btn btn-aksen">@include('komponen.ikon', ['nama' => 'reset']) Reset</button>
                </div>
            </form>
        </div>

        {{-- Kanan: Riwayat Pembayaran --}}
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Riwayat Pembayaran ({{ $riwayatPembayaran->count() }})</h2>
                <input type="text"
                       class="form-control"
                       placeholder="Cari riwayat pembayaran..."
                       data-filter-table="tabelRiwayatPembayaran"
                       style="max-width: 220px; padding: 6px 10px;">
            </div>

            @if ($riwayatPembayaran->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon">@include('komponen.ikon', ['nama' => 'pembayaran', 'ukuran' => 36])</div>
                    <p>Belum ada riwayat pembayaran.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table id="tabelRiwayatPembayaran" class="data-table compact">
                        <thead>
                            <tr>
                                <th class="sortable">ID Bayar / Trx</th>
                                <th class="sortable">Pelanggan</th>
                                <th class="sortable text-right">Total</th>
                                <th class="sortable text-right">Uang / Kembali</th>
                                <th class="sortable">Tgl Bayar</th>
                                <th>Status</th>
                                <th>Struk</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($riwayatPembayaran as $bayar)
                                <tr data-row="true">
                                    <td class="nowrap">
                                        <span class="text-biru text-bold">{{ $bayar->id_pembayaran }}</span>
                                        <span style="font-size:11px; display:block;">
                                            <a href="{{ route('transaksi.show', $bayar->id_transaksi) }}">{{ $bayar->id_transaksi }}</a>
                                        </span>
                                    </td>
                                    <td>
                                        <strong>{{ $bayar->transaksi?->pelanggan?->nama ?? '-' }}</strong>
                                        <span class="text-muted" style="font-size:11px; display:block;">{{ $bayar->transaksi?->jenis_laundry ?? '-' }}</span>
                                    </td>
                                    <td class="text-right text-bold text-kuning nowrap" data-sort="{{ $bayar->total_bayar }}">Rp {{ number_format($bayar->total_bayar, 0, ',', '.') }}</td>
                                    <td class="text-right nowrap" data-sort="{{ $bayar->uang_bayar }}">
                                        Rp {{ number_format($bayar->uang_bayar, 0, ',', '.') }}
                                        <span class="text-sukses" style="font-size:11px; display:block;">Kembali: Rp {{ number_format($bayar->kembalian, 0, ',', '.') }}</span>
                                    </td>
                                    <td class="nowrap">{{ $bayar->tgl_bayar?->format('d/m/Y H:i') ?? '-' }}</td>
                                    <td><span class="badge badge-lunas">{{ $bayar->status_bayar }}</span></td>
                                    <td>
                                        <a href="{{ route('pembayaran.struk', $bayar->id_pembayaran) }}" target="_blank" class="btn btn-primer btn-sm">
                                            @include('komponen.ikon', ['nama' => 'cetak', 'ukuran' => 14]) Struk
                                        </a>
                                    </td>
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
    <script src="{{ asset('js/pembayaran.js') }}"></script>
@endpush
