<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Transaksi extends Model
{
    public const STATUS_PROSES = 'Proses';
    public const STATUS_DICUCI = 'Dicuci';
    public const STATUS_DISETRIKA = 'Disetrika';
    public const STATUS_SELESAI = 'Selesai';
    public const STATUS_SUDAH_DIAMBIL = 'Sudah Diambil';

    public const DAFTAR_STATUS = [
        self::STATUS_PROSES,
        self::STATUS_DICUCI,
        self::STATUS_DISETRIKA,
        self::STATUS_SELESAI,
        self::STATUS_SUDAH_DIAMBIL,
    ];

    public const STATUS_DALAM_PROSES = [
        self::STATUS_PROSES,
        self::STATUS_DICUCI,
        self::STATUS_DISETRIKA,
    ];

    protected $table = 'transaksi';

    protected $primaryKey = 'id_transaksi';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_transaksi',
        'id_pelanggan',
        'id_layanan',
        'jenis_laundry',
        'berat',
        'harga_per_kg',
        'total_harga',
        'tgl_masuk',
        'tgl_selesai',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'berat' => 'float',
            'harga_per_kg' => 'float',
            'total_harga' => 'float',
            'tgl_masuk' => 'date',
            'tgl_selesai' => 'date',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'id_layanan', 'id_layanan');
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'id_transaksi', 'id_transaksi');
    }

    public static function hitungTotalHarga(float $berat, float $hargaPerKg): float
    {
        return round($berat * $hargaPerKg, 2);
    }

    public static function generateId(?Carbon $tanggal = null): string
    {
        $date = ($tanggal ?? Carbon::now())->format('Ymd');
        $prefix = "TRX-{$date}-";

        $max = self::query()
            ->where('id_transaksi', 'like', $prefix . '%')
            ->pluck('id_transaksi')
            ->map(function (string $id) use ($prefix): int {
                return (int) substr($id, strlen($prefix));
            })
            ->max() ?? 0;

        return $prefix . sprintf('%03d', $max + 1);
    }

    public function getStatusClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PROSES => 'status-proses',
            self::STATUS_DICUCI => 'status-dicuci',
            self::STATUS_DISETRIKA => 'status-disetrika',
            self::STATUS_SELESAI => 'status-selesai',
            self::STATUS_SUDAH_DIAMBIL => 'status-diambil',
            default => 'status-default',
        };
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        $pelanggan = $this->pelanggan;
        if (! $pelanggan || $pelanggan->no_wa === '') {
            return null;
        }

        $statusBayar = $this->pembayaran ? 'LUNAS' : 'BELUM LUNAS';
        $tglSelesai = $this->tgl_selesai ? $this->tgl_selesai->format('d/m/Y') : '-';
        $berat = number_format($this->berat, 2, ',', '.');
        $total = number_format($this->total_harga, 0, ',', '.');

        $penutup = match ($this->status) {
            self::STATUS_SELESAI => 'Cucian Anda sudah SELESAI dan siap diambil di MyLaundry. Terima kasih!',
            self::STATUS_SUDAH_DIAMBIL => 'Terima kasih telah mengambil cucian Anda di MyLaundry!',
            default => 'Kami akan menginformasikan kembali setelah cucian selesai. Terima kasih!',
        };

        $baris = [
            "Halo *{$pelanggan->nama}*,",
            'Berikut informasi nota laundry Anda di *MyLaundry*:',
            '',
            "ID Transaksi : *{$this->id_transaksi}*",
            "Layanan      : {$this->jenis_laundry} ({$berat} Kg)",
            "Total Biaya  : *Rp {$total}*",
            "Status       : *{$this->status}*",
            "Pembayaran   : *{$statusBayar}*",
            "Est. Selesai : {$tglSelesai}",
            '',
            $penutup,
        ];

        return 'https://wa.me/' . $pelanggan->no_wa . '?text=' . rawurlencode(implode("\n", $baris));
    }
}
