<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPengiriman extends Model
{
    protected $table = 'riwayat_pengirimen';

    protected $fillable = [
        'pesanan_id',
        'status_pengiriman',
        'lokasi',
        'keterangan',
    ];

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }
}