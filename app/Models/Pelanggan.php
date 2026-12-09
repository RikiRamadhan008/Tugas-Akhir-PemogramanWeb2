<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';

    protected $primaryKey = 'id_pelanggan';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_pelanggan',
        'nama',
        'no_hp',
        'alamat',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function getNoWaAttribute(): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $this->no_hp) ?? '';

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    public function getWhatsappChatUrlAttribute(): ?string
    {
        $noWa = $this->no_wa;
        if ($noWa === '') {
            return null;
        }

        $pesan = "Halo {$this->nama}, ini dari MyLaundry. Ada yang bisa kami bantu?";

        return 'https://wa.me/' . $noWa . '?text=' . rawurlencode($pesan);
    }

    public static function generateId(): string
    {
        $max = self::query()
            ->pluck('id_pelanggan')
            ->map(function (string $id): int {
                return (int) preg_replace('/[^0-9]/', '', substr($id, 4));
            })
            ->max() ?? 0;

        return sprintf('PLG-%03d', $max + 1);
    }
}
