<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TransaksiController extends Controller
{
    public function index(Request $request): View
    {
        $kataKunci = trim((string) $request->query('cari', ''));
        $filterStatus = trim((string) $request->query('status', 'Semua'));

        $query = Transaksi::with(['pelanggan', 'layanan', 'pembayaran']);

        if ($kataKunci !== '') {
            $query->where(function ($q) use ($kataKunci) {
                $q->where('id_transaksi', 'like', "%{$kataKunci}%")
                    ->orWhere('jenis_laundry', 'like', "%{$kataKunci}%")
                    ->orWhereHas('pelanggan', function ($pq) use ($kataKunci) {
                        $pq->where('nama', 'like', "%{$kataKunci}%")
                            ->orWhere('id_pelanggan', 'like', "%{$kataKunci}%");
                    });
            });
        }

        if ($filterStatus !== '' && $filterStatus !== 'Semua' && in_array($filterStatus, Transaksi::DAFTAR_STATUS, true)) {
            $query->where('status', $filterStatus);
        }

        $daftarTransaksi = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id_transaksi')
            ->get();

        $daftarStatus = Transaksi::DAFTAR_STATUS;

        return view('transaksi.index', compact(
            'daftarTransaksi',
            'daftarStatus',
            'kataKunci',
            'filterStatus'
        ));
    }

    public function create(Request $request): View
    {
        $idBaru = Transaksi::generateId();
        $daftarPelanggan = Pelanggan::orderBy('id_pelanggan')->get();
        $daftarLayanan = Layanan::where('aktif', true)->orderBy('id_layanan')->get();
        $daftarStatus = Transaksi::DAFTAR_STATUS;
        $pelangganTerpilih = (string) $request->query('id_pelanggan', '');

        return view('transaksi.create', compact(
            'idBaru',
            'daftarPelanggan',
            'daftarLayanan',
            'daftarStatus',
            'pelangganTerpilih'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_pelanggan' => ['required', 'exists:pelanggan,id_pelanggan'],
            'id_layanan' => ['required', 'exists:layanan,id_layanan'],
            'berat' => ['required', 'numeric', 'gt:0', 'max:999.99'],
            'harga_per_kg' => ['required', 'numeric', 'gt:0', 'max:9999999'],
            'tgl_masuk' => ['required', 'date'],
            'tgl_selesai' => ['nullable', 'date', 'after_or_equal:tgl_masuk'],
            'status' => ['required', Rule::in(Transaksi::DAFTAR_STATUS)],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [
            'id_pelanggan.required' => 'Pelanggan harus dipilih!',
            'id_layanan.required' => 'Jenis layanan harus dipilih!',
            'berat.required' => 'Berat tidak boleh kosong!',
            'berat.numeric' => 'Berat harus berupa angka (contoh: 2.5)!',
            'berat.gt' => 'Berat harus lebih dari 0 Kg!',
            'harga_per_kg.required' => 'Harga per Kg tidak boleh kosong!',
            'harga_per_kg.numeric' => 'Harga per Kg harus berupa angka!',
            'harga_per_kg.gt' => 'Harga per Kg harus lebih dari 0!',
            'tgl_masuk.required' => 'Tanggal masuk harus diisi!',
            'tgl_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal masuk!',
        ]);

        $layanan = Layanan::findOrFail($data['id_layanan']);

        
        $berat = round((float) $data['berat'], 2);
        $hargaPerKg = round((float) $data['harga_per_kg'], 2);
        $totalHarga = Transaksi::hitungTotalHarga($berat, $hargaPerKg);

        $tglMasuk = Carbon::parse($data['tgl_masuk']);
        $tglSelesai = ! empty($data['tgl_selesai'])
            ? Carbon::parse($data['tgl_selesai'])
            : $tglMasuk->copy()->addDays($layanan->estimasi_hari);

        $transaksi = Transaksi::create([
            'id_transaksi' => Transaksi::generateId(),
            'id_pelanggan' => $data['id_pelanggan'],
            'id_layanan' => $layanan->id_layanan,
            'jenis_laundry' => $layanan->nama_layanan,
            'berat' => $berat,
            'harga_per_kg' => $hargaPerKg,
            'total_harga' => $totalHarga,
            'tgl_masuk' => $tglMasuk->toDateString(),
            'tgl_selesai' => $tglSelesai->toDateString(),
            'status' => $data['status'],
            'catatan' => isset($data['catatan']) && trim((string) $data['catatan']) !== '' ? trim((string) $data['catatan']) : null,
        ]);

        return redirect()->route('transaksi.show', $transaksi->id_transaksi)
            ->with('sukses', 'Transaksi ' . $transaksi->id_transaksi . ' berhasil disimpan! Total: Rp ' . number_format($totalHarga, 0, ',', '.'));
    }

    public function show(Transaksi $transaksi): View
    {
        $transaksi->load(['pelanggan', 'layanan', 'pembayaran']);
        $daftarStatus = Transaksi::DAFTAR_STATUS;

        return view('transaksi.show', compact('transaksi', 'daftarStatus'));
    }

    public function edit(Transaksi $transaksi): View
    {
        $transaksi->load(['pelanggan', 'layanan', 'pembayaran']);
        $daftarPelanggan = Pelanggan::orderBy('id_pelanggan')->get();
        $daftarLayanan = Layanan::where('aktif', true)
            ->orWhere('id_layanan', $transaksi->id_layanan)
            ->orderBy('id_layanan')
            ->get();
        $daftarStatus = Transaksi::DAFTAR_STATUS;
        $sudahDibayar = $transaksi->pembayaran !== null;

        return view('transaksi.edit', compact(
            'transaksi',
            'daftarPelanggan',
            'daftarLayanan',
            'daftarStatus',
            'sudahDibayar'
        ));
    }

    public function update(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $sudahDibayar = $transaksi->pembayaran()->exists();

        if ($sudahDibayar) {
            
            $data = $request->validate([
                'tgl_selesai' => ['nullable', 'date', 'after_or_equal:' . $transaksi->tgl_masuk->toDateString()],
                'status' => ['required', Rule::in(Transaksi::DAFTAR_STATUS)],
                'catatan' => ['nullable', 'string', 'max:1000'],
            ], [
                'tgl_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal masuk!',
            ]);

            $transaksi->update([
                'tgl_selesai' => $data['tgl_selesai'] ?? $transaksi->tgl_selesai,
                'status' => $data['status'],
                'catatan' => isset($data['catatan']) && trim((string) $data['catatan']) !== '' ? trim((string) $data['catatan']) : null,
            ]);

            return redirect()->route('transaksi.show', $transaksi->id_transaksi)
                ->with('sukses', 'Status dan keterangan transaksi berhasil diperbarui.');
        }

        $data = $request->validate([
            'id_pelanggan' => ['required', 'exists:pelanggan,id_pelanggan'],
            'id_layanan' => ['required', 'exists:layanan,id_layanan'],
            'berat' => ['required', 'numeric', 'gt:0', 'max:999.99'],
            'harga_per_kg' => ['required', 'numeric', 'gt:0', 'max:9999999'],
            'tgl_masuk' => ['required', 'date'],
            'tgl_selesai' => ['nullable', 'date', 'after_or_equal:tgl_masuk'],
            'status' => ['required', Rule::in(Transaksi::DAFTAR_STATUS)],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ], [
            'id_pelanggan.required' => 'Pelanggan harus dipilih!',
            'id_layanan.required' => 'Jenis layanan harus dipilih!',
            'berat.required' => 'Berat tidak boleh kosong!',
            'berat.gt' => 'Berat harus lebih dari 0 Kg!',
            'harga_per_kg.required' => 'Harga per Kg tidak boleh kosong!',
            'harga_per_kg.gt' => 'Harga per Kg harus lebih dari 0!',
            'tgl_masuk.required' => 'Tanggal masuk harus diisi!',
            'tgl_selesai.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal masuk!',
        ]);

        $layanan = Layanan::findOrFail($data['id_layanan']);

        
        $berat = round((float) $data['berat'], 2);
        $hargaPerKg = round((float) $data['harga_per_kg'], 2);
        $totalHarga = Transaksi::hitungTotalHarga($berat, $hargaPerKg);

        $transaksi->update([
            'id_pelanggan' => $data['id_pelanggan'],
            'id_layanan' => $layanan->id_layanan,
            'jenis_laundry' => $layanan->nama_layanan,
            'berat' => $berat,
            'harga_per_kg' => $hargaPerKg,
            'total_harga' => $totalHarga,
            'tgl_masuk' => $data['tgl_masuk'],
            'tgl_selesai' => $data['tgl_selesai'] ?? null,
            'status' => $data['status'],
            'catatan' => isset($data['catatan']) && trim((string) $data['catatan']) !== '' ? trim((string) $data['catatan']) : null,
        ]);

        return redirect()->route('transaksi.show', $transaksi->id_transaksi)
            ->with('sukses', 'Transaksi berhasil diperbarui!');
    }

    public function updateStatus(Request $request, Transaksi $transaksi): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Transaksi::DAFTAR_STATUS)],
        ]);

        $transaksi->update(['status' => $data['status']]);

        return back()->with('sukses', 'Status laundry ' . $transaksi->id_transaksi . ' diperbarui menjadi "' . $data['status'] . '".');
    }

    public function nota(Transaksi $transaksi): View
    {
        $transaksi->load(['pelanggan', 'layanan', 'pembayaran']);

        return view('transaksi.nota', compact('transaksi'));
    }

    public function destroy(Transaksi $transaksi): RedirectResponse
    {
        if ($transaksi->pembayaran()->exists()) {
            return redirect()->route('transaksi.index')
                ->with('error', 'Gagal menghapus transaksi! Transaksi ini sudah memiliki data pembayaran.');
        }

        try {
            $transaksi->delete();
        } catch (QueryException) {
            return redirect()->route('transaksi.index')
                ->with('error', 'Gagal menghapus transaksi! Mungkin sudah memiliki data pembayaran.');
        }

        return redirect()->route('transaksi.index')
            ->with('sukses', 'Transaksi berhasil dihapus!');
    }
}
