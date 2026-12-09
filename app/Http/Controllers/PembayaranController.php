<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Transaksi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PembayaranController extends Controller
{
    public function index(Request $request): View
    {
        $idPembayaranBaru = Pembayaran::generateId();

        $transaksiBelumBayar = Transaksi::with('pelanggan')
            ->whereDoesntHave('pembayaran')
            ->orderByDesc('tgl_masuk')
            ->orderByDesc('id_transaksi')
            ->get();

        $riwayatPembayaran = Pembayaran::with(['transaksi.pelanggan'])
            ->orderByDesc('tgl_bayar')
            ->orderByDesc('id_pembayaran')
            ->get();

        $transaksiTerpilih = (string) $request->query('id_transaksi', old('id_transaksi', ''));

        return view('pembayaran.index', compact(
            'idPembayaranBaru',
            'transaksiBelumBayar',
            'riwayatPembayaran',
            'transaksiTerpilih'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_transaksi' => ['required', 'string', 'exists:transaksi,id_transaksi'],
            'uang_bayar' => ['required', 'numeric', 'min:0'],
        ], [
            'id_transaksi.required' => 'Pilih transaksi yang akan dibayar!',
            'id_transaksi.exists' => 'Data transaksi tidak ditemukan!',
            'uang_bayar.required' => 'Uang bayar tidak boleh kosong!',
            'uang_bayar.numeric' => 'Uang bayar harus berupa angka!',
        ]);

        $idTransaksi = trim($data['id_transaksi']);
        $uangBayar = round((float) $data['uang_bayar'], 2);

        $hasil = DB::transaction(function () use ($idTransaksi, $uangBayar): array {
            $transaksi = Transaksi::where('id_transaksi', $idTransaksi)
                ->lockForUpdate()
                ->first();

            if (! $transaksi) {
                return ['error' => 'Data transaksi tidak ditemukan!'];
            }

            if (Pembayaran::where('id_transaksi', $idTransaksi)->exists()) {
                return ['error' => 'Transaksi ini sudah dibayar sebelumnya!'];
            }

            // Total tagihan wajib diambil langsung dari database
            $totalBayar = round((float) $transaksi->total_harga, 2);

            if ($uangBayar < $totalBayar) {
                return [
                    'error' => sprintf(
                        'Uang bayar kurang! Total tagihan: Rp %s, Uang: Rp %s.',
                        number_format($totalBayar, 0, ',', '.'),
                        number_format($uangBayar, 0, ',', '.')
                    ),
                ];
            }

            $kembalian = round($uangBayar - $totalBayar, 2);

            $pembayaran = Pembayaran::create([
                'id_pembayaran' => Pembayaran::generateId(),
                'id_transaksi' => $transaksi->id_transaksi,
                'total_bayar' => $totalBayar,
                'uang_bayar' => $uangBayar,
                'kembalian' => $kembalian,
                'status_bayar' => 'Lunas',
            ]);

            // Aturan bisnis desktop: otomatis ubah status transaksi menjadi Selesai jika belum Selesai / Sudah Diambil
            if (! in_array($transaksi->status, [Transaksi::STATUS_SELESAI, Transaksi::STATUS_SUDAH_DIAMBIL], true)) {
                $transaksi->update(['status' => Transaksi::STATUS_SELESAI]);
            }

            return ['pembayaran' => $pembayaran];
        });

        if (isset($hasil['error'])) {
            return redirect()->route('pembayaran.index', ['id_transaksi' => $idTransaksi])
                ->with('error', $hasil['error'])
                ->withInput();
        }

        /** @var Pembayaran $pembayaran */
        $pembayaran = $hasil['pembayaran'];

        return redirect()->route('pembayaran.index')
            ->with('sukses', 'Pembayaran ' . $pembayaran->id_pembayaran . ' berhasil disimpan! Kembalian: Rp ' . number_format($pembayaran->kembalian, 0, ',', '.'))
            ->with('pembayaran_baru_id', $pembayaran->id_pembayaran);
    }

    public function struk(Pembayaran $pembayaran): View
    {
        $pembayaran->load(['transaksi.pelanggan']);

        return view('pembayaran.struk', compact('pembayaran'));
    }
}
