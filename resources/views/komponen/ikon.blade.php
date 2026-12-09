@php
    $size = $ukuran ?? 16;
@endphp
<svg class="ikon-svg" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
@switch($nama)
    @case('dashboard')
        <path d="M3 10.5L12 3l9 7.5"/>
        <path d="M5 9.5V20h14V9.5"/>
        <path d="M9.5 20v-6h5v6"/>
        @break
    @case('pelanggan')
        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
        <circle cx="9" cy="7" r="4"/>
        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        @break
    @case('layanan')
        <path d="M5 10h14l-1.5 9a2 2 0 0 1-2 1.7H8.5a2 2 0 0 1-2-1.7L5 10z"/>
        <path d="M3 10h18"/>
        <path d="M9 10l2-5M15 10l-2-5"/>
        <path d="M10 14v3M14 14v3"/>
        @break
    @case('transaksi')
        <path d="M6 2h12v20l-3-2-3 2-3-2-3 2V2z"/>
        <path d="M9 7h6M9 11h6M9 15h4"/>
        @break
    @case('pembayaran')
        <rect x="2" y="5" width="20" height="14" rx="2"/>
        <path d="M2 10h20"/>
        <path d="M6 15h4"/>
        @break
    @case('laporan')
        <path d="M4 20h16"/>
        <rect x="6" y="12" width="3" height="8"/>
        <rect x="10.5" y="7" width="3" height="13"/>
        <rect x="15" y="4" width="3" height="16"/>
        @break
    @case('pendapatan')
        <circle cx="12" cy="12" r="9"/>
        <path d="M15 9.5a2.5 2.5 0 0 0-2.5-2h-1a2.5 2.5 0 0 0 0 5h1a2.5 2.5 0 0 1 0 5h-1a2.5 2.5 0 0 1-2.5-2"/>
        <path d="M12 5.5v13"/>
        @break
    @case('proses')
        <path d="M6 2h12M6 22h12"/>
        <path d="M7 2v4.5a5 5 0 0 0 2.5 4.3L12 12l2.5-1.2A5 5 0 0 0 17 6.5V2"/>
        <path d="M7 22v-4.5a5 5 0 0 1 2.5-4.3L12 12l2.5 1.2a5 5 0 0 1 2.5 4.3V22"/>
        @break
    @case('selesai')
        <circle cx="12" cy="12" r="9"/>
        <path d="M8.5 12.5l2.3 2.3 4.7-5.3"/>
        @break
    @case('diambil')
        <path d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/>
        <path d="M12 12l8-4.5M12 12v9M12 12L4 7.5"/>
        @break
    @case('tambah')
        <path d="M12 5v14M5 12h14"/>
        @break
    @case('simpan')
        <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
        <path d="M17 21v-8H7v8M7 3v5h8"/>
        @break
    @case('cari')
        <circle cx="11" cy="11" r="7"/>
        <path d="M21 21l-4.35-4.35"/>
        @break
    @case('reset')
    @case('refresh')
        <path d="M3 12a9 9 0 1 0 3-6.7L3 8"/>
        <path d="M3 3v5h5"/>
        @break
    @case('cetak')
        <path d="M6 9V3h12v6"/>
        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
        <rect x="6" y="14" width="12" height="7"/>
        @break
    @case('pdf')
        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
        <path d="M14 2v6h6M9 13h6M9 17h4"/>
        @break
    @case('wa')
        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
        @break
    @case('kunci')
        <rect x="5" y="11" width="14" height="10" rx="2"/>
        <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
        @break
    @case('peringatan')
        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
        <path d="M12 9v4M12 17h.01"/>
        @break
@endswitch
</svg>
