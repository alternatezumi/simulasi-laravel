<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuditLogger
{
    /**
     * Mencatat aktivitas user ke log_audit.
     */
    public static function log(
        string $aksi,
        string $objek,
        array|string|null $detail = null
    ): void {
        DB::table('log_audit')->insert([
            'user_id' => Auth::id(),
            'aksi' => $aksi,
            'objek' => $objek,
            'detail_perubahan' => is_array($detail)
                ? json_encode($detail, JSON_UNESCAPED_UNICODE)
                : $detail,
        ]);
    }
}