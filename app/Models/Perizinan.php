<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'titik_parkir_id',
    'status',
    'pemeriksa_id',
    'catatan',
    'masa_berlaku',
    'verified_at',
])]
class Perizinan extends Model
{
    protected $table = 'perizinan';

    protected function casts(): array
    {
        return [
            'masa_berlaku' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    public function titikParkir(): BelongsTo
    {
        return $this->belongsTo(TitikParkir::class);
    }

    public function pemeriksa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pemeriksa_id');
    }
}
