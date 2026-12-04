<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'titik_parkir_id',
    'kode_referensi',
    'periode',
    'nominal',
    'status',
    'petugas_id',
    'tanggal_bayar',
])]
class TagihanRetribusi extends Model
{
    protected $table = 'tagihan_retribusi';

    protected function casts(): array
    {
        return [
            'tanggal_bayar' => 'datetime',
        ];
    }

    public function titikParkir(): BelongsTo
    {
        return $this->belongsTo(TitikParkir::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
