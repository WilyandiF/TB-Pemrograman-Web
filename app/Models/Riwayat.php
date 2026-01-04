<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Riwayat extends Model
{
    protected $fillable = ['donasi_id', 'nama_donatur', 'nominal'];

    // Relasi ke Campaign Donasi
    public function donasi()
    {
        return $this->belongsTo(Donasi::class);
    }
}