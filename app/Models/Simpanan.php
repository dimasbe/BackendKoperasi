<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Simpanan extends Model
{
    // Tentukan field yang bisa diisi mass assignment
    protected $fillable = [
        'anggota_id',
        'jenis',
        'jumlah',
        'tanggal',
    ];

    // Relasi ke Anggota
    public function anggota()
    {
        return $this->belongsTo(\App\Models\Anggota::class);
    }
}
