<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class LaporanController extends Controller
{
    public const DAFTAR_BULAN = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    public function index(Request $request): View
    {
        $payload = $this->bangunDataLaporan($request);

        return view('laporan.index', $payload);
    }

    public function cetak(Request $request): View
    {
        $payload = $this->bangunDataLaporan($request);
        $payload['modeCetak'] = true;

        return view('laporan.pdf', $payload);
    }

    public function exportPdf(Request $request): Response
    {
        $payload = $this->bangunDataLaporan($request);
        $payload['modeCetak'] = false;

        $orientasi = $payload['jenis'] === 'pelanggan' ? 'portrait' : 'landscape';

        $pdf = Pdf::loadView('laporan.pdf', $payload)
            ->setPaper('a4', $orientasi);

        $namaFile = 'Laporan_' . ucfirst($payload['jenis']) . '_MyLaundry_' . now()->format('Ymd_His') . '.pdf';

        return $pdf->download($namaFile);
    }

    /**
     * @return array<string, mixed>
     */
    private function bangunDataLaporan(Request $request): array
    {
        $jenis = (string) $request->query('jenis', 'transaksi');
        if (! in_array($jenis, ['transaksi', 'pendapatan', 'pembayaran', 'pelanggan'], true)) {
            $jenis = 'transaksi';
        }

        $bulan = (int) $request->query('bulan', now()->month);
        if ($bulan < 1 || $bulan > 12) {
            $bulan = now()->month;
        }

        $tahunSekarang = (int) now()->year;
        $tahun = (int) $request->query('tahun', $tahunSekarang);
        $daftarTahun = range($tahunSekarang, $tahunSekarang - 5);

        $tglDari = trim((string) $request->query('tgl_dari', ''));
        $tglSampai = trim((string) $request->query('tgl_sampai', ''));
        $status = trim((string) $request->query('status', 'Semua'));

        $judulLaporan = '';
        $ringkasan = '';
        $grandTotal = 0.0;
        $data = collect();

        if ($jenis === 'transaksi') {
            $query = Transaksi::with(['pelanggan', 'pembayaran']);

            if ($tglDari !== '') {
                $query->whereDate('tgl_masuk', '>=', $tglDari);
            }
            if ($tglSampai !== '') {
                $query->whereDate('tgl_masuk', '<=', $tglSampai);
            }
            if ($status !== '' && $status !== 'Semua' && in_array($status, Transaksi::DAFTAR_STATUS, true)) {
                $query->where('status', $status);
            }

            $data = $query->orderByDesc('tgl_masuk')->orderByDesc('id_transaksi')->get();
            $grandTotal = (float) $data->sum('total_harga');
            $judulLaporan = 'LAPORAN TRANSAKSI LAUNDRY';
            $ringkasan = 'Total: ' . $data->count() . ' transaksi | Total Nilai: Rp ' . number_format($grandTotal, 0, ',', '.');
        } elseif ($jenis === 'pendapatan') {
            $data = Transaksi::with(['pelanggan', 'pembayaran'])
                ->whereYear('tgl_masuk', $tahun)
                ->whereMonth('tgl_masuk', $bulan)
                ->orderByDesc('tgl_masuk')
                ->orderByDesc('id_transaksi')
                ->get();

            $pendapatanLunas = (float) Pembayaran::whereYear('tgl_bayar', $tahun)
                ->whereMonth('tgl_bayar', $bulan)
                ->where('status_bayar', 'Lunas')
                ->sum('total_bayar');

            $grandTotal = $pendapatanLunas;
            $namaBulan = self::DAFTAR_BULAN[$bulan];
            $judulLaporan = 'LAPORAN PENDAPATAN BULAN ' . strtoupper($namaBulan) . ' ' . $tahun;
            $ringkasan = "{$namaBulan} {$tahun} | {$data->count()} transaksi | Pendapatan Lunas: Rp " . number_format($pendapatanLunas, 0, ',', '.');
        } elseif ($jenis === 'pembayaran') {
            $query = Pembayaran::with(['transaksi.pelanggan']);

            if ($tglDari !== '') {
                $query->whereDate('tgl_bayar', '>=', $tglDari);
            }
            if ($tglSampai !== '') {
                $query->whereDate('tgl_bayar', '<=', $tglSampai);
            }

            $data = $query->orderByDesc('tgl_bayar')->orderByDesc('id_pembayaran')->get();
            $grandTotal = (float) $data->sum('total_bayar');
            $judulLaporan = 'LAPORAN PEMBAYARAN LAUNDRY';
            $ringkasan = 'Total: ' . $data->count() . ' pembayaran | Total Diterima: Rp ' . number_format($grandTotal, 0, ',', '.');
        } else {
            $data = Pelanggan::withCount('transaksi')->orderBy('id_pelanggan')->get();
            $judulLaporan = 'LAPORAN DATA PELANGGAN';
            $ringkasan = 'Total: ' . $data->count() . ' pelanggan terdaftar';
        }

        return [
            'jenis' => $jenis,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'tglDari' => $tglDari,
            'tglSampai' => $tglSampai,
            'status' => $status,
            'daftarBulan' => self::DAFTAR_BULAN,
            'daftarTahun' => $daftarTahun,
            'daftarStatus' => Transaksi::DAFTAR_STATUS,
            'judulLaporan' => $judulLaporan,
            'ringkasan' => $ringkasan,
            'grandTotal' => $grandTotal,
            'data' => $data,
        ];
    }
}
