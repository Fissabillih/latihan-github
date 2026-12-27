<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    public const BATAS_STOK_MENIPIS = 10;

    protected $table = 'obat';

    protected $fillable = [
        'nama_obat',
        'kemasan',
        'harga',
        'stok',
    ];

    public function detailPeriksas()
    {
        return $this->hasMany(DetailPeriksa::class, 'id_obat');
    }

    public function isStokMenipis(): bool
    {
        return $this->stok < self::BATAS_STOK_MENIPIS;
    }

    public function getStatusStokAttribute(): string
    {
        if ($this->stok <= 0) {
            return 'Habis - Perlu Restock';
        }

        if ($this->stok < self::BATAS_STOK_MENIPIS) {
            return 'Hampir Habis - Perlu Restock';
        }

        return 'Tersedia';
    }
}