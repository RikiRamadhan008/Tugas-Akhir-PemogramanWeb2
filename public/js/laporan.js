/* ============================================================================
   MyLaundry Web — Pengaturan Filter Halaman Laporan (Vanilla JS)
   ============================================================================ */

document.addEventListener('DOMContentLoaded', function () {
    const selectJenis = document.getElementById('jenisLaporan');
    const grupBulanTahun = document.getElementById('grupBulanTahun');
    const grupRentangTanggal = document.getElementById('grupRentangTanggal');
    const grupStatus = document.getElementById('grupStatus');

    if (!selectJenis) return;

    function perbaruiFilterTampilan() {
        const jenis = selectJenis.value;

        if (grupBulanTahun) {
            grupBulanTahun.style.display = jenis === 'pendapatan' ? 'block' : 'none';
        }
        if (grupRentangTanggal) {
            grupRentangTanggal.style.display = (jenis === 'transaksi' || jenis === 'pembayaran') ? 'block' : 'none';
        }
        if (grupStatus) {
            grupStatus.style.display = jenis === 'transaksi' ? 'block' : 'none';
        }
    }

    selectJenis.addEventListener('change', perbaruiFilterTampilan);
    perbaruiFilterTampilan();
});
