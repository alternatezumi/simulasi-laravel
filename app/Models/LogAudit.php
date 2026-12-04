<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'aksi', 'objek', 'detail_perubahan'])]
class LogAudit extends Model
{
    protected $table = 'log_audit';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
