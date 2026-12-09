<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    protected $table = 'layanan';

    protected $primaryKey = 'id_layanan';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_layanan',
        'nama_layanan',
        'harga_per_kg',
        'estimasi_hari',
        'deskripsi',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'harga_per_kg' => 'float',
            'estimasi_hari' => 'integer',
            'aktif' => 'boolean',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'id_layanan', 'id_layanan');
    }

    public static function generateId(): string
    {
        $max = self::query()
            ->pluck('id_layanan')
            ->map(function (string $id): int {
                return (int) preg_replace('/[^0-9]/', '', substr($id, 4));
            })
            ->max() ?? 0;

        return sprintf('LYN-%03d', $max + 1);
    }
}
