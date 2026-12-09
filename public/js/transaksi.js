/* ============================================================================
   MyLaundry Web — Logika Form Transaksi (Vanilla JS)
   Menghitung preview total harga & auto-fill tarif layanan.
   Catatan: Total harga final tetap dihitung ulang oleh backend Laravel.
   ============================================================================ */

document.addEventListener('DOMContentLoaded', function () {
    const selectLayanan = document.getElementById('id_layanan');
    const inputBerat = document.getElementById('berat');
    const inputHarga = document.getElementById('harga_per_kg');
    const inputTotal = document.getElementById('total_harga_preview');
    const inputTglMasuk = document.getElementById('tgl_masuk');
    const inputTglSelesai = document.getElementById('tgl_selesai');

    function hitungTotalPreview() {
        if (!inputBerat || !inputHarga || !inputTotal) return;
        const berat = parseFloat(String(inputBerat.value).replace(',', '.'));
        const harga = parseFloat(String(inputHarga.value).replace(',', '.'));

        if (!isNaN(berat) && !isNaN(harga) && berat > 0 && harga > 0) {
            inputTotal.value = formatRupiah(Math.round(berat * harga));
        } else {
            inputTotal.value = 'Rp 0';
        }
    }

    function updateEstimasiSelesai() {
        if (!selectLayanan || !inputTglMasuk || !inputTglSelesai) return;
        const opt = selectLayanan.options[selectLayanan.selectedIndex];
        if (!opt || !opt.value) return;
        const estimasi = parseInt(opt.getAttribute('data-estimasi') || '0', 10);
        if (!inputTglMasuk.value) return;

        const tgl = new Date(inputTglMasuk.value + 'T00:00:00');
        if (isNaN(tgl.getTime())) return;
        tgl.setDate(tgl.getDate() + (isNaN(estimasi) ? 0 : estimasi));

        const yyyy = tgl.getFullYear();
        const mm = String(tgl.getMonth() + 1).padStart(2, '0');
        const dd = String(tgl.getDate()).padStart(2, '0');
        inputTglSelesai.value = yyyy + '-' + mm + '-' + dd;
    }

    if (selectLayanan) {
        selectLayanan.addEventListener('change', function () {
            const opt = selectLayanan.options[selectLayanan.selectedIndex];
            if (opt && opt.value && inputHarga) {
                const hargaDefault = opt.getAttribute('data-harga');
                if (hargaDefault) {
                    inputHarga.value = parseInt(hargaDefault, 10);
                }
                updateEstimasiSelesai();
                hitungTotalPreview();
            }
        });
    }

    if (inputTglMasuk) {
        inputTglMasuk.addEventListener('change', updateEstimasiSelesai);
    }

    if (inputBerat) {
        inputBerat.addEventListener('input', hitungTotalPreview);
    }

    if (inputHarga) {
        inputHarga.addEventListener('input', hitungTotalPreview);
    }

    // Inisialisasi awal pada form create jika layanan belum mengisi harga
    if (selectLayanan && inputHarga && !inputHarga.value && selectLayanan.value) {
        const opt = selectLayanan.options[selectLayanan.selectedIndex];
        if (opt && opt.getAttribute('data-harga')) {
            inputHarga.value = parseInt(opt.getAttribute('data-harga'), 10);
            updateEstimasiSelesai();
        }
    }

    hitungTotalPreview();
});
