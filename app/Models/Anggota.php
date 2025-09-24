<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    // Tambahkan ini:
    protected $fillable = [
        'nama',
        'alamat',
        'no_hp',
        'simpanan_pokok',
        'simpanan_wajib',
    ];
}
