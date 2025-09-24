<?php

namespace App\Contracts\Repository;

use App\Models\Simpanan;
use App\Contracts\Interfaces\SimpananInterface;

class SimpananRepository implements SimpananInterface
{
    public function all()
    {
        return Simpanan::with('anggota')->get();
    }

    public function findById(int $id)
    {
        return Simpanan::with('anggota')->findOrFail($id);
    }

    public function create(array $data)
    {
        return Simpanan::create($data);
    }

    public function update(int $id, array $data)
    {
        $simpanan = Simpanan::findOrFail($id);
        $simpanan->update($data);
        return $simpanan;
    }

    public function delete(int $id)
    {
        $simpanan = Simpanan::findOrFail($id);
        return $simpanan->delete();
    }

    public function getByAnggota(int $anggotaId)
    {
        return Simpanan::where('anggota_id', $anggotaId)->orderBy('tanggal', 'desc')->get();
    }
}
