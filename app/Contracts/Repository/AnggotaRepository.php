<?php

namespace App\Contracts\Repository;

use App\Models\Anggota;
use App\Contracts\Interfaces\AnggotaInterface;

class AnggotaRepository implements AnggotaInterface
{
    public function all()
    {
        return Anggota::all();
    }

    public function findById(int $id)
    {
        return Anggota::findOrFail($id);
    }

    public function create(array $data)
    {
        return Anggota::create($data);
    }

    public function update(int $id, array $data)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->update($data);
        return $anggota;
    }

    public function delete(int $id)
    {
        $anggota = Anggota::findOrFail($id);
        return $anggota->delete();
    }
}
