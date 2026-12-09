/* ============================================================================
   MyLaundry Web — JavaScript Murni (Vanilla JS)
   ============================================================================ */

document.addEventListener('DOMContentLoaded', function () {
    initSidebarMobile();
    initJamStatusBar();
    initModalKonfirmasi();
    initAlertClose();
    initTogglePassword();
    initTabelSort();
    initPencarianRealtime();
});

/* 1. Toggle Sidebar di Mobile / Tablet */
function initSidebarMobile() {
    const btn = document.getElementById('btnMenuMobile');
    const sidebar = document.getElementById('sidebarNav');
    const overlay = document.getElementById('sidebarOverlay');

    if (!btn || !sidebar || !overlay) return;

    function tutupSidebar() {
        sidebar.classList.remove('terbuka');
        overlay.classList.remove('tampil');
    }

    btn.addEventListener('click', function () {
        sidebar.classList.toggle('terbuka');
        overlay.classList.toggle('tampil');
    });

    overlay.addEventListener('click', tutupSidebar);
}

/* 2. Jam Real-time di Status Bar (mengikuti MainFrame desktop) */
function initJamStatusBar() {
    const el = document.getElementById('statusJam');
    if (!el) return;

    const namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const namaBulan = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    function pad(n) {
        return n < 10 ? '0' + n : String(n);
    }

    function updateJam() {
        const now = new Date();
        const teks = namaHari[now.getDay()] + ', '
            + pad(now.getDate()) + ' ' + namaBulan[now.getMonth()] + ' ' + now.getFullYear()
            + '  ' + pad(now.getHours()) + ':' + pad(now.getMinutes()) + ':' + pad(now.getSeconds());
        el.textContent = teks;
    }

    updateJam();
    setInterval(updateJam, 1000);
}

/* 3. Modal Konfirmasi untuk Hapus & Logout (pengganti JOptionPane.showConfirmDialog) */
function initModalKonfirmasi() {
    const modal = document.getElementById('modalKonfirmasi');
    const judulEl = document.getElementById('modalKonfirmasiJudul');
    const pesanEl = document.getElementById('modalKonfirmasiPesan');
    const btnYa = document.getElementById('modalKonfirmasiYa');
    const btnBatal = document.getElementById('modalKonfirmasiBatal');

    if (!modal || !btnYa || !btnBatal) return;

    let formTarget = null;

    document.addEventListener('click', function (e) {
        const trigger = e.target.closest('[data-konfirmasi]');
        if (!trigger) return;

        e.preventDefault();
        formTarget = trigger.closest('form');
        judulEl.textContent = trigger.getAttribute('data-judul') || 'Konfirmasi';
        pesanEl.textContent = trigger.getAttribute('data-konfirmasi') || 'Apakah Anda yakin?';
        modal.classList.add('tampil');
        btnYa.focus();
    });

    btnBatal.addEventListener('click', function () {
        modal.classList.remove('tampil');
        formTarget = null;
    });

    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            modal.classList.remove('tampil');
            formTarget = null;
        }
    });

    btnYa.addEventListener('click', function () {
        if (formTarget) {
            formTarget.submit();
        }
        modal.classList.remove('tampil');
    });
}

/* 5. Tutup Alert Notifikasi */
function initAlertClose() {
    document.querySelectorAll('.alert-close').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const alert = btn.closest('.alert');
            if (alert) alert.remove();
        });
    });
}

/* 6. Toggle Tampilkan/Sembunyikan Password di Halaman Login */
function initTogglePassword() {
    const chk = document.getElementById('chkShowPassword');
    const pwd = document.getElementById('password');
    if (!chk || !pwd) return;

    chk.addEventListener('change', function () {
        pwd.type = chk.checked ? 'text' : 'password';
    });
}

/* 7. Sorting Kolom Tabel di Sisi Client (pengganti TableRowSorter Java Swing) */
function initTabelSort() {
    document.querySelectorAll('table.data-table').forEach(function (table) {
        const headers = table.querySelectorAll('thead th.sortable');
        headers.forEach(function (th, colIdx) {
            th.addEventListener('click', function () {
                const tbody = table.querySelector('tbody');
                if (!tbody) return;
                const rows = Array.from(tbody.querySelectorAll('tr[data-row="true"]'));
                if (!rows.length) return;

                const asc = th.getAttribute('data-order') !== 'asc';
                headers.forEach(function (h) {
                    h.removeAttribute('data-order');
                    h.textContent = h.textContent.replace(/ [▲▼]$/, '');
                });
                th.setAttribute('data-order', asc ? 'asc' : 'desc');
                th.textContent = th.textContent + (asc ? ' ▲' : ' ▼');

                rows.sort(function (a, b) {
                    const cellA = (a.children[colIdx]?.getAttribute('data-sort') || a.children[colIdx]?.textContent || '').trim();
                    const cellB = (b.children[colIdx]?.getAttribute('data-sort') || b.children[colIdx]?.textContent || '').trim();
                    const numA = parseFloat(cellA.replace(/[^0-9.-]/g, ''));
                    const numB = parseFloat(cellB.replace(/[^0-9.-]/g, ''));
                    if (!isNaN(numA) && !isNaN(numB) && /^[\d.,Rp\s-]+$/.test(cellA) && /^[\d.,Rp\s-]+$/.test(cellB)) {
                        return asc ? numA - numB : numB - numA;
                    }
                    return asc ? cellA.localeCompare(cellB, 'id') : cellB.localeCompare(cellA, 'id');
                });

                rows.forEach(function (row) {
                    tbody.appendChild(row);
                });
            });
        });
    });
}

/* 8. Filter Baris Real-Time di Tabel (pendamping pencarian server) */
function initPencarianRealtime() {
    document.querySelectorAll('[data-filter-table]').forEach(function (input) {
        const targetId = input.getAttribute('data-filter-table');
        const table = document.getElementById(targetId);
        if (!table) return;

        input.addEventListener('input', function () {
            const kw = input.value.trim().toLowerCase();
            const rows = table.querySelectorAll('tbody tr[data-row="true"]');
            let terlihat = 0;

            rows.forEach(function (row) {
                const match = row.textContent.toLowerCase().includes(kw);
                row.style.display = match ? '' : 'none';
                if (match) terlihat++;
            });

            const counterId = input.getAttribute('data-filter-count');
            if (counterId) {
                const counterEl = document.getElementById(counterId);
                if (counterEl) counterEl.textContent = terlihat;
            }
        });
    });
}

/* Helper Format Rupiah Indonesia */
function formatRupiah(angka) {
    const nilai = Number(angka);
    if (isNaN(nilai)) return 'Rp 0';
    return 'Rp ' + nilai.toLocaleString('id-ID', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    });
}
