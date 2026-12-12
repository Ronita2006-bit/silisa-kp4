<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pembeli extends Model
{
    protected $table = 'pembeli';

    protected $fillable = ['nama', 'kontak'];

    public function penjualan(): HasMany
    {
        return $this->hasMany(Penjualan::class);
    }
}
