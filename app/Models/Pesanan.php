<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanans';
    protected $guarded = ['id'];
    
    public function rincian()
    {
        return $this->hasMany(PesananDetail::class);
    }
    public function riwayatPengiriman()
    {
        return $this->hasMany(RiwayatPengiriman::class, 'pesanan_id')->latest();
    }
}