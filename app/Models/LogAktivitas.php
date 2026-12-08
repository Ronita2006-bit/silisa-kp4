<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';

    protected $fillable = ['user_id', 'aksi'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Catat satu aktivitas. Contoh:
     *   LogAktivitas::catat('Menonaktifkan akun: budi@silisa.test');
     */
    public static function catat(string $aksi): void
    {
        static::create([
            'user_id' => auth()->id(),
            'aksi' => mb_substr($aksi, 0, 255),
        ]);
    }
}
