/* ============================================================================
   MyLaundry Web — Logika Form Pembayaran (Vanilla JS)
   Auto-fill detail transaksi belum bayar & perhitungan kembalian real-time.
   ============================================================================ */

document.addEventListener('DOMContentLoaded', function () {
    const selectTrx = document.getElementById('id_transaksi');
    const txtNama = document.getElementById('nama_pelanggan');
    const txtJenis = document.getElementById('jenis_laundry');
    const txtBerat = document.getElementById('berat_laundry');
    const txtTagihan = document.getElementById('total_tagihan');
    const txtUang = document.getElementById('uang_bayar');
    const txtKembalian = document.getElementById('kembalian_preview');
    const btnBayar = document.getElementById('btnProsesBayar');
    const btnReset = document.getElementById('btnResetPembayaran');

    let tagihanSaatIni = 0;

    function isiDetailTransaksi() {
        if (!selectTrx) return;
        const opt = selectTrx.options[selectTrx.selectedIndex];
        if (!opt || !opt.value) {
            tagihanSaatIni = 0;
            if (txtNama) txtNama.value = '';
            if (txtJenis) txtJenis.value = '';
            if (txtBerat) txtBerat.value = '';
            if (txtTagihan) txtTagihan.value = '';
            if (txtKembalian) {
                txtKembalian.value = '';
                txtKembalian.classList.remove('highlight-kurang');
                txtKembalian.classList.add('highlight-kembalian');
            }
            if (btnBayar) btnBayar.disabled = true;
            return;
        }

        tagihanSaatIni = parseFloat(opt.getAttribute('data-total') || '0');
        if (txtNama) txtNama.value = opt.getAttribute('data-nama') || '';
        if (txtJenis) txtJenis.value = opt.getAttribute('data-jenis') || '';
        if (txtBerat) txtBerat.value = (opt.getAttribute('data-berat') || '0') + ' Kg';
        if (txtTagihan) txtTagihan.value = formatRupiah(tagihanSaatIni);
        if (btnBayar) btnBayar.disabled = false;

        hitungKembalian();
    }

    function hitungKembalian() {
        if (!txtUang || !txtKembalian) return;
        const raw = String(txtUang.value).trim();
        if (raw === '' || tagihanSaatIni <= 0) {
            txtKembalian.value = '';
            txtKembalian.classList.remove('highlight-kurang');
            txtKembalian.classList.add('highlight-kembalian');
            return;
        }

        const uang = parseFloat(raw.replace(',', '.'));
        if (isNaN(uang)) {
            txtKembalian.value = '';
            return;
        }

        const selisih = uang - tagihanSaatIni;
        if (selisih >= 0) {
            txtKembalian.value = formatRupiah(selisih);
            txtKembalian.classList.remove('highlight-kurang');
            txtKembalian.classList.add('highlight-kembalian');
        } else {
            txtKembalian.value = 'Kurang: ' + formatRupiah(Math.abs(selisih));
            txtKembalian.classList.remove('highlight-kembalian');
            txtKembalian.classList.add('highlight-kurang');
        }
    }

    if (selectTrx) {
        selectTrx.addEventListener('change', function () {
            if (txtUang) txtUang.value = '';
            isiDetailTransaksi();
            if (selectTrx.value && txtUang) {
                txtUang.focus();
            }
        });
    }

    if (txtUang) {
        txtUang.addEventListener('input', hitungKembalian);
    }

    if (btnReset) {
        btnReset.addEventListener('click', function () {
            if (selectTrx) selectTrx.value = '';
            if (txtUang) txtUang.value = '';
            isiDetailTransaksi();
        });
    }

    isiDetailTransaksi();
});
