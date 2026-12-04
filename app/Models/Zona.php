<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_ruas', 'kecamatan', 'status_zona', 'jam_mulai', 'jam_selesai', 'tarif_retribusi'])]
class Zona extends Model
{
    protected $table = 'zona';

    public function titikParkir(): HasMany
    {
        return $this->hasMany(TitikParkir::class);
    }
}
