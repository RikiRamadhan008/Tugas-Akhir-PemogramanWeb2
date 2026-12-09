<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPelanggan = Pelanggan::count();
        $totalTransaksi = Transaksi::count();
        $totalPendapatan = (float) Transaksi::sum('total_harga');
        $totalPembayaranLunas = (float) Pembayaran::where('status_bayar', 'Lunas')->sum('total_bayar');

        $jumlahProses = Transaksi::whereIn('status', Transaksi::STATUS_DALAM_PROSES)->count();
        $jumlahSelesai = Transaksi::where('status', Transaksi::STATUS_SELESAI)->count();
        $jumlahSudahDiambil = Transaksi::where('status', Transaksi::STATUS_SUDAH_DIAMBIL)->count();

        $daftarLayanan = Layanan::where('aktif', true)
            ->orderBy('id_layanan')
            ->get();

        $transaksiTerbaru = Transaksi::with(['pelanggan', 'pembayaran'])
            ->orderByDesc('created_at')
            ->orderByDesc('id_transaksi')
            ->limit(6)
            ->get();

        return view('dashboard.index', compact(
            'totalPelanggan',
            'totalTransaksi',
            'totalPendapatan',
            'totalPembayaranLunas',
            'jumlahProses',
            'jumlahSelesai',
            'jumlahSudahDiambil',
            'daftarLayanan',
            'transaksiTerbaru'
        ));
    }
}
