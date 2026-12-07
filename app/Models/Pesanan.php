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
<<<<<<< HEAD
    public function riwayatPengiriman()
    {
        return $this->hasMany(RiwayatPengiriman::class, 'pesanan_id')->latest();
    }
=======
>>>>>>> 8cd93427a668ba8bacc5ae448910737a6754a4fd
}