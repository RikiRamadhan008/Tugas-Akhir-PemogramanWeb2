<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    public const CREATED_AT = 'tgl_bayar';
    public const UPDATED_AT = 'updated_at';

    protected $table = 'pembayaran';

    protected $primaryKey = 'id_pembayaran';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_pembayaran',
        'id_transaksi',
        'total_bayar',
        'uang_bayar',
        'kembalian',
        'tgl_bayar',
        'status_bayar',
    ];

    protected function casts(): array
    {
        return [
            'total_bayar' => 'float',
            'uang_bayar' => 'float',
            'kembalian' => 'float',
            'tgl_bayar' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_transaksi');
    }

    public static function generateId(?Carbon $tanggal = null): string
    {
        $date = ($tanggal ?? Carbon::now())->format('Ymd');
        $prefix = "PAY-{$date}-";

        $max = self::query()
            ->where('id_pembayaran', 'like', $prefix . '%')
            ->pluck('id_pembayaran')
            ->map(function (string $id) use ($prefix): int {
                return (int) substr($id, strlen($prefix));
            })
            ->max() ?? 0;

        return $prefix . sprintf('%03d', $max + 1);
    }
}
