<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';

    protected $fillable = ['tanggal', 'jenis_limbah_id', 'pembeli_id', 'jumlah', 'harga_per_ton'];

    protected $casts = ['tanggal' => 'date'];

    public function jenisLimbah()
    {
        return $this->belongsTo(JenisLimbah::class);
    }

    public function pembeli()
    {
        return $this->belongsTo(Pembeli::class);
    }
}