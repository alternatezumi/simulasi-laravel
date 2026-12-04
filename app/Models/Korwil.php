<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_korwil', 'kawasan'])]
class Korwil extends Model
{
    protected $table = 'korwil';

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function titikParkir(): HasMany
    {
        return $this->hasMany(TitikParkir::class);
    }
}
