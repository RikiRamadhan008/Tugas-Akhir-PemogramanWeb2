<?php

namespace Tests\Feature;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Transaksi;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MyLaundryFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_diarahkan_ke_login_dan_tidak_bisa_akses_halaman_terproteksi(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/pelanggan')->assertRedirect(route('login'));
        $this->get('/layanan')->assertRedirect(route('login'));
        $this->get('/transaksi')->assertRedirect(route('login'));
        $this->get('/pembayaran')->assertRedirect(route('login'));
        $this->get('/laporan')->assertRedirect(route('login'));
    }

    public function test_login_berhasil_dan_gagal_serta_logout(): void
    {
        // Login gagal
        $this->post('/login', [
            'username' => 'admin',
            'password' => 'salah123',
        ])->assertSessionHasErrors('login');
        $this->assertGuest();

        // Login admin berhasil
        $this->post('/login', [
            'username' => 'admin',
            'password' => 'admin123',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertEquals('admin', auth()->user()->username);

        // Logout berhasil
        $this->post('/logout')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_dashboard_menampilkan_statistik_aktual_dari_database(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $response = $this->actingAs($admin)->get('/dashboard');
        $response->assertOk()
            ->assertSee('Total Pelanggan')
            ->assertSee('Total Transaksi')
            ->assertSee('Total Pendapatan')
            ->assertSee('TRX-20260620-001')
            ->assertSee('Cuci Setrika');
    }

    public function test_crud_pelanggan_dan_validasi_relasi(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        // Validasi No HP gagal
        $this->actingAs($admin)->post('/pelanggan', [
            'nama' => 'Pelanggan Uji',
            'no_hp' => 'abc123',
            'alamat' => 'Jl. Uji Coba No. 1',
        ])->assertSessionHasErrors('no_hp');

        // Tambah pelanggan sukses
        $this->actingAs($admin)->post('/pelanggan', [
            'nama' => 'Rina Kartika',
            'no_hp' => '081998877665',
            'alamat' => 'Jl. Merdeka No. 10, Bandung',
        ])->assertRedirect(route('pelanggan.index'));

        $pelanggan = Pelanggan::where('nama', 'Rina Kartika')->first();
        $this->assertNotNull($pelanggan);
        $this->assertEquals('PLG-006', $pelanggan->id_pelanggan);

        // Pencarian dan detail pelanggan
        $this->actingAs($admin)->get('/pelanggan?cari=Rina')
            ->assertOk()
            ->assertSee('Rina Kartika');

        $this->actingAs($admin)->get('/pelanggan/' . $pelanggan->id_pelanggan)
            ->assertOk()
            ->assertSee('081998877665');

        // Edit pelanggan
        $this->actingAs($admin)->put('/pelanggan/' . $pelanggan->id_pelanggan, [
            'nama' => 'Rina Kartika Putri',
            'no_hp' => '081998877669',
            'alamat' => 'Jl. Asia Afrika No. 20, Bandung',
        ])->assertRedirect(route('pelanggan.index'));

        $this->assertDatabaseHas('pelanggan', [
            'id_pelanggan' => 'PLG-006',
            'nama' => 'Rina Kartika Putri',
        ]);

        // Hapus pelanggan tanpa transaksi berhasil
        $this->actingAs($admin)->delete('/pelanggan/' . $pelanggan->id_pelanggan)
            ->assertRedirect(route('pelanggan.index'));
        $this->assertDatabaseMissing('pelanggan', ['id_pelanggan' => 'PLG-006']);

        // Pelanggan yang masih punya transaksi tidak boleh terhapus
        $this->actingAs($admin)->delete('/pelanggan/PLG-001')
            ->assertRedirect(route('pelanggan.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('pelanggan', ['id_pelanggan' => 'PLG-001']);
    }

    public function test_crud_master_layanan_oleh_admin(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        $this->actingAs($admin)->post('/layanan', [
            'nama_layanan' => 'Cuci Bedcover',
            'harga_per_kg' => 12000,
            'estimasi_hari' => 3,
            'deskripsi' => 'Khusus bedcover dan selimut tebal',
            'aktif' => 1,
        ])->assertRedirect(route('layanan.index'));

        $layanan = Layanan::where('nama_layanan', 'Cuci Bedcover')->first();
        $this->assertNotNull($layanan);
        $this->assertEquals('LYN-005', $layanan->id_layanan);

        // Update layanan
        $this->actingAs($admin)->put('/layanan/' . $layanan->id_layanan, [
            'nama_layanan' => 'Cuci Bedcover Jumbo',
            'harga_per_kg' => 14000,
            'estimasi_hari' => 3,
            'deskripsi' => 'Bedcover ukuran king',
            'aktif' => 1,
        ])->assertRedirect(route('layanan.index'));

        $this->assertDatabaseHas('layanan', [
            'id_layanan' => 'LYN-005',
            'nama_layanan' => 'Cuci Bedcover Jumbo',
            'harga_per_kg' => 14000,
        ]);

        // Hapus layanan yang belum dipakai
        $this->actingAs($admin)->delete('/layanan/' . $layanan->id_layanan)
            ->assertRedirect(route('layanan.index'));
        $this->assertDatabaseMissing('layanan', ['id_layanan' => 'LYN-005']);

        // Layanan yang sudah dipakai transaksi tidak boleh dihapus
        $this->actingAs($admin)->delete('/layanan/LYN-001')
            ->assertRedirect(route('layanan.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('layanan', ['id_layanan' => 'LYN-001']);
    }

    public function test_transaksi_menghitung_ulang_total_di_backend_ubah_status_dan_cetak_nota(): void
    {
        $kasir = User::where('username', 'kasir')->firstOrFail();

        // Kirim transaksi baru (bahkan jika menyertakan total_harga palsu, backend wajib menghitung ulang)
        $response = $this->actingAs($kasir)->post('/transaksi', [
            'id_pelanggan' => 'PLG-001',
            'id_layanan' => 'LYN-002', // Cuci Setrika Rp 7.000
            'berat' => 4.5,
            'harga_per_kg' => 7000,
            'total_harga' => 1, // nilai manipulatif harus diabaikan backend
            'tgl_masuk' => '2026-07-01',
            'tgl_selesai' => '2026-07-03',
            'status' => Transaksi::STATUS_PROSES,
            'catatan' => 'Jangan pakai pewangi kuat',
        ]);

        $transaksi = Transaksi::where('catatan', 'Jangan pakai pewangi kuat')->first();
        $this->assertNotNull($transaksi);
        $this->assertEquals(31500.0, $transaksi->total_harga); // 4.5 * 7000
        $this->assertEquals('Cuci Setrika', $transaksi->jenis_laundry);
        $response->assertRedirect(route('transaksi.show', $transaksi->id_transaksi));

        // Ubah status laundry
        $this->actingAs($kasir)->patch('/transaksi/' . $transaksi->id_transaksi . '/status', [
            'status' => Transaksi::STATUS_DISETRIKA,
        ])->assertRedirect();

        $this->assertEquals(Transaksi::STATUS_DISETRIKA, $transaksi->fresh()->status);

        // Filter status & cetak nota
        $this->actingAs($kasir)->get('/transaksi?status=Disetrika')
            ->assertOk()
            ->assertSee($transaksi->id_transaksi);

        $this->actingAs($kasir)->get('/transaksi/' . $transaksi->id_transaksi . '/nota')
            ->assertOk()
            ->assertSee('Nota Tanda Terima Laundry')
            ->assertSee($transaksi->id_transaksi);
    }

    public function test_pembayaran_validasi_kurang_bayar_simpan_otomatis_selesai_dan_cetak_struk(): void
    {
        $kasir = User::where('username', 'kasir')->firstOrFail();

        // TRX-20260620-001 belum bayar, total Rp 24.500, status Proses
        // 1. Uji uang bayar kurang
        $this->actingAs($kasir)->post('/pembayaran', [
            'id_transaksi' => 'TRX-20260620-001',
            'uang_bayar' => 20000,
        ])->assertSessionHas('error');

        $this->assertDatabaseMissing('pembayaran', ['id_transaksi' => 'TRX-20260620-001']);

        // 2. Uji bayar valid Rp 30.000 -> kembalian Rp 5.500 & status otomatis Selesai
        $this->actingAs($kasir)->post('/pembayaran', [
            'id_transaksi' => 'TRX-20260620-001',
            'uang_bayar' => 30000,
        ])->assertRedirect(route('pembayaran.index'))
            ->assertSessionHas('sukses');

        $pembayaran = Pembayaran::where('id_transaksi', 'TRX-20260620-001')->first();
        $this->assertNotNull($pembayaran);
        $this->assertEquals(24500.0, $pembayaran->total_bayar);
        $this->assertEquals(30000.0, $pembayaran->uang_bayar);
        $this->assertEquals(5500.0, $pembayaran->kembalian);
        $this->assertEquals('Lunas', $pembayaran->status_bayar);

        $this->assertEquals(
            Transaksi::STATUS_SELESAI,
            Transaksi::find('TRX-20260620-001')->status
        );

        // 3. Cegah pembayaran ganda
        $this->actingAs($kasir)->post('/pembayaran', [
            'id_transaksi' => 'TRX-20260620-001',
            'uang_bayar' => 30000,
        ])->assertSessionHas('error');

        // 4. Cetak struk pembayaran
        $this->actingAs($kasir)->get('/pembayaran/' . $pembayaran->id_pembayaran . '/struk')
            ->assertOk()
            ->assertSee('Struk Pembayaran Laundry')
            ->assertSee($pembayaran->id_pembayaran);
    }

    public function test_laporan_dan_export_pdf_dompdf_oleh_admin(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();

        // Preview 4 jenis laporan
        $this->actingAs($admin)->get('/laporan?jenis=transaksi')->assertOk()->assertSee('LAPORAN TRANSAKSI LAUNDRY');
        $this->actingAs($admin)->get('/laporan?jenis=pendapatan&bulan=6&tahun=2026')->assertOk()->assertSee('LAPORAN PENDAPATAN BULAN JUNI 2026');
        $this->actingAs($admin)->get('/laporan?jenis=pembayaran')->assertOk()->assertSee('LAPORAN PEMBAYARAN LAUNDRY');
        $this->actingAs($admin)->get('/laporan?jenis=pelanggan')->assertOk()->assertSee('LAPORAN DATA PELANGGAN');

        // Cetak laporan
        $this->actingAs($admin)->get('/laporan/cetak?jenis=transaksi')->assertOk()->assertSee('Cetak Laporan');

        // Export PDF DomPDF
        $pdfResponse = $this->actingAs($admin)->get('/laporan/pdf?jenis=transaksi');
        $pdfResponse->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
        $this->assertStringStartsWith('%PDF', $pdfResponse->getContent());

        $pdfPelanggan = $this->actingAs($admin)->get('/laporan/pdf?jenis=pelanggan');
        $pdfPelanggan->assertOk();
        $this->assertStringStartsWith('%PDF', $pdfPelanggan->getContent());
    }

    public function test_pemisahan_hak_akses_kasir_tidak_bisa_akses_fitur_khusus_admin(): void
    {
        $kasir = User::where('username', 'kasir')->firstOrFail();

        // Kasir BOLEH akses operasional harian
        $this->actingAs($kasir)->get('/dashboard')->assertOk();
        $this->actingAs($kasir)->get('/pelanggan')->assertOk();
        $this->actingAs($kasir)->get('/layanan')->assertOk(); // read-only
        $this->actingAs($kasir)->get('/transaksi')->assertOk();
        $this->actingAs($kasir)->get('/pembayaran')->assertOk();

        // Kasir DILARANG (403 Forbidden) akses fitur khusus Admin
        $this->actingAs($kasir)->get('/laporan')->assertForbidden();
        $this->actingAs($kasir)->get('/laporan/pdf?jenis=transaksi')->assertForbidden();
        $this->actingAs($kasir)->get('/laporan/cetak?jenis=transaksi')->assertForbidden();
        $this->actingAs($kasir)->get('/layanan/tambah')->assertForbidden();
        $this->actingAs($kasir)->post('/layanan', ['nama_layanan' => 'Tes', 'harga_per_kg' => 5000, 'estimasi_hari' => 1])->assertForbidden();
        $this->actingAs($kasir)->delete('/layanan/LYN-001')->assertForbidden();
        $this->actingAs($kasir)->delete('/pelanggan/PLG-001')->assertForbidden();
        $this->actingAs($kasir)->delete('/transaksi/TRX-20260620-001')->assertForbidden();
    }

    public function test_tautan_notifikasi_whatsapp_pelanggan_dan_transaksi(): void
    {
        $kasir = User::where('username', 'kasir')->firstOrFail();

        $pelanggan = Pelanggan::findOrFail('PLG-001');
        $this->assertEquals('6281234567890', $pelanggan->no_wa);
        $this->assertStringStartsWith('https://wa.me/6281234567890?text=', (string) $pelanggan->whatsapp_chat_url);

        $trx = Transaksi::with(['pelanggan', 'pembayaran'])->findOrFail('TRX-20260620-002');
        $waUrl = (string) $trx->whatsapp_url;
        $this->assertStringStartsWith('https://wa.me/6282345678901?text=', $waUrl);
        $this->assertStringContainsString('TRX-20260620-002', urldecode($waUrl));
        $this->assertStringContainsString('SELESAI', urldecode($waUrl));

        $this->actingAs($kasir)->get('/transaksi/TRX-20260620-002')
            ->assertOk()
            ->assertSee('https://wa.me/6282345678901', false)
            ->assertSee('Kirim WhatsApp');

        $this->actingAs($kasir)->get('/transaksi/TRX-20260620-002/nota')
            ->assertOk()
            ->assertSee('https://wa.me/6282345678901', false);

        $this->actingAs($kasir)->get('/pelanggan/PLG-001')
            ->assertOk()
            ->assertSee('https://wa.me/6281234567890', false);
    }
}
