<?php

namespace Database\Seeders;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'password' => Hash::make('admin123'),
                'nama_lengkap' => 'Administrator',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['username' => 'kasir'],
            [
                'password' => Hash::make('kasir123'),
                'nama_lengkap' => 'Kasir Utama',
                'role' => 'kasir',
            ]
        );

        
        $daftarLayanan = [
            [
                'id_layanan' => 'LYN-001',
                'nama_layanan' => 'Cuci Kering',
                'harga_per_kg' => 5000,
                'estimasi_hari' => 1,
                'deskripsi' => 'Layanan cuci bersih dan pengeringan tanpa setrika.',
                'aktif' => true,
            ],
            [
                'id_layanan' => 'LYN-002',
                'nama_layanan' => 'Cuci Setrika',
                'harga_per_kg' => 7000,
                'estimasi_hari' => 2,
                'deskripsi' => 'Layanan lengkap cuci bersih, pengeringan, dan setrika rapi.',
                'aktif' => true,
            ],
            [
                'id_layanan' => 'LYN-003',
                'nama_layanan' => 'Setrika Saja',
                'harga_per_kg' => 4000,
                'estimasi_hari' => 1,
                'deskripsi' => 'Layanan khusus setrika uap dan pelipatan rapi.',
                'aktif' => true,
            ],
            [
                'id_layanan' => 'LYN-004',
                'nama_layanan' => 'Express',
                'harga_per_kg' => 15000,
                'estimasi_hari' => 0,
                'deskripsi' => 'Layanan kilat selesai di hari yang sama (cuci + setrika).',
                'aktif' => true,
            ],
        ];

        foreach ($daftarLayanan as $item) {
            Layanan::updateOrCreate(['id_layanan' => $item['id_layanan']], $item);
        }

        
        $daftarPelanggan = [
            [
                'id_pelanggan' => 'PLG-001',
                'nama' => 'Ahmad Fauzi',
                'no_hp' => '081234567890',
                'alamat' => 'Jl. Mawar No. 12, Kel. Menteng, Jakarta Pusat',
            ],
            [
                'id_pelanggan' => 'PLG-002',
                'nama' => 'Siti Nurhasanah',
                'no_hp' => '082345678901',
                'alamat' => 'Jl. Melati No. 5, Kel. Harapan, Bekasi Utara',
            ],
            [
                'id_pelanggan' => 'PLG-003',
                'nama' => 'Rahmat',
                'no_hp' => '083456789012',
                'alamat' => 'Jl. Anggrek No. 8, Kel. Cipondoh, Tangerang',
            ],
            [
                'id_pelanggan' => 'PLG-004',
                'nama' => 'Dewi Lestari',
                'no_hp' => '084567890123',
                'alamat' => 'Jl. Kenanga No. 3, Kel. Pasar Minggu, Jakarta Selatan',
            ],
            [
                'id_pelanggan' => 'PLG-005',
                'nama' => 'Eko Prasetyo',
                'no_hp' => '085678901234',
                'alamat' => 'Jl. Dahlia No. 15, Kel. Cilincing, Jakarta Utara',
            ],
        ];

        foreach ($daftarPelanggan as $pelanggan) {
            Pelanggan::updateOrCreate(['id_pelanggan' => $pelanggan['id_pelanggan']], $pelanggan);
        }

        
        $daftarTransaksi = [
            [
                'id_transaksi' => 'TRX-20260620-001',
                'id_pelanggan' => 'PLG-001',
                'id_layanan' => 'LYN-002',
                'jenis_laundry' => 'Cuci Setrika',
                'berat' => 3.50,
                'harga_per_kg' => 7000,
                'total_harga' => 24500,
                'tgl_masuk' => '2026-06-20',
                'tgl_selesai' => '2026-06-22',
                'status' => Transaksi::STATUS_PROSES,
                'catatan' => 'Pakaian putih dipisah',
            ],
            [
                'id_transaksi' => 'TRX-20260620-002',
                'id_pelanggan' => 'PLG-002',
                'id_layanan' => 'LYN-001',
                'jenis_laundry' => 'Cuci Kering',
                'berat' => 2.00,
                'harga_per_kg' => 5000,
                'total_harga' => 10000,
                'tgl_masuk' => '2026-06-20',
                'tgl_selesai' => '2026-06-21',
                'status' => Transaksi::STATUS_SELESAI,
                'catatan' => null,
            ],
            [
                'id_transaksi' => 'TRX-20260620-003',
                'id_pelanggan' => 'PLG-003',
                'id_layanan' => 'LYN-004',
                'jenis_laundry' => 'Express',
                'berat' => 1.50,
                'harga_per_kg' => 15000,
                'total_harga' => 22500,
                'tgl_masuk' => '2026-06-20',
                'tgl_selesai' => '2026-06-20',
                'status' => Transaksi::STATUS_SUDAH_DIAMBIL,
                'catatan' => null,
            ],
            [
                'id_transaksi' => 'TRX-20260619-001',
                'id_pelanggan' => 'PLG-004',
                'id_layanan' => 'LYN-003',
                'jenis_laundry' => 'Setrika Saja',
                'berat' => 4.00,
                'harga_per_kg' => 4000,
                'total_harga' => 16000,
                'tgl_masuk' => '2026-06-19',
                'tgl_selesai' => '2026-06-20',
                'status' => Transaksi::STATUS_SELESAI,
                'catatan' => null,
            ],
            [
                'id_transaksi' => 'TRX-20260619-002',
                'id_pelanggan' => 'PLG-005',
                'id_layanan' => 'LYN-002',
                'jenis_laundry' => 'Cuci Setrika',
                'berat' => 5.50,
                'harga_per_kg' => 7000,
                'total_harga' => 38500,
                'tgl_masuk' => '2026-06-19',
                'tgl_selesai' => '2026-06-21',
                'status' => Transaksi::STATUS_DICUCI,
                'catatan' => 'Jemput antar',
            ],
        ];

        foreach ($daftarTransaksi as $transaksi) {
            Transaksi::updateOrCreate(['id_transaksi' => $transaksi['id_transaksi']], $transaksi);
        }

       
        $daftarPembayaran = [
            [
                'id_pembayaran' => 'PAY-20260620-001',
                'id_transaksi' => 'TRX-20260620-002',
                'total_bayar' => 10000,
                'uang_bayar' => 10000,
                'kembalian' => 0,
                'tgl_bayar' => '2026-06-20 14:30:00',
                'status_bayar' => 'Lunas',
            ],
            [
                'id_pembayaran' => 'PAY-20260620-002',
                'id_transaksi' => 'TRX-20260620-003',
                'total_bayar' => 22500,
                'uang_bayar' => 25000,
                'kembalian' => 2500,
                'tgl_bayar' => '2026-06-20 17:15:00',
                'status_bayar' => 'Lunas',
            ],
            [
                'id_pembayaran' => 'PAY-20260619-001',
                'id_transaksi' => 'TRX-20260619-001',
                'total_bayar' => 16000,
                'uang_bayar' => 20000,
                'kembalian' => 4000,
                'tgl_bayar' => '2026-06-19 16:00:00',
                'status_bayar' => 'Lunas',
            ],
        ];

        foreach ($daftarPembayaran as $pembayaran) {
            Pembayaran::updateOrCreate(['id_pembayaran' => $pembayaran['id_pembayaran']], $pembayaran);
        }
    }
}
