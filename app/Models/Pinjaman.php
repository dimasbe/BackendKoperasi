<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pinjaman extends Model
{
    protected $table = 'pinjaman'; // 👈 pakai 'pinjaman' bukan 'pinjamen'

    protected $fillable = [
        'anggota_id',
        'jumlah',
        'tenor',
        'status',
        'sisa_pinjaman',
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }
}
