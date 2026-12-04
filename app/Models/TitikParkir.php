<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'user_id',
    'korwil_id',
    'zona_id',
    'nama_titik',
    'jenis_kendaraan',
    'kapasitas',
    'latitude',
    'longitude',
    'foto_titik',
    'jam_operasional',
    'status_peta',
])]
class TitikParkir extends Model
{
    protected $table = 'titik_parkir';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function korwil(): BelongsTo
    {
        return $this->belongsTo(Korwil::class);
    }

    public function zona(): BelongsTo
    {
        return $this->belongsTo(Zona::class);
    }

    public function perizinan(): HasOne
    {
        return $this->hasOne(Perizinan::class);
    }

    public function tagihanRetribusi(): HasMany
    {
        return $this->hasMany(TagihanRetribusi::class);
    }
}
