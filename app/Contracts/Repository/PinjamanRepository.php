<?php

namespace App\Contracts\Repository;

use App\Contracts\Interfaces\PinjamanInterface;
use App\Models\Pinjaman;
use Illuminate\Database\Eloquent\Collection;

class PinjamanRepository implements PinjamanInterface
{
    public function all(): Collection
    {
        return Pinjaman::with('anggota')->get();
    }

    public function findById(int $id)
    {
        return Pinjaman::with('anggota')->findOrFail($id);
    }

    public function store(array $data)
    {
        $pinjaman = Pinjaman::create($data);
        $pinjaman->sisa_pinjaman = $pinjaman->jumlah;
        $pinjaman->save();
        return $pinjaman;
    }

    public function update(int $id, array $data)
    {
        $pinjaman = Pinjaman::findOrFail($id);
        $pinjaman->update($data);
        return $pinjaman;
    }

    public function delete(int $id): bool
    {
        return Pinjaman::destroy($id) > 0;
    }

    public function approve(int $id)
    {
        $pinjaman = Pinjaman::findOrFail($id);
        $pinjaman->status = 'approved';
        $pinjaman->save();
        return $pinjaman;
    }

    public function reject(int $id)
    {
        $pinjaman = Pinjaman::findOrFail($id);
        $pinjaman->status = 'rejected';
        $pinjaman->save();
        return $pinjaman;
    }

    public function bayarAngsuran(int $id, float $jumlah)
    {
        $pinjaman = Pinjaman::findOrFail($id);
        $pinjaman->sisa_pinjaman -= $jumlah;
        if ($pinjaman->sisa_pinjaman < 0) {
            $pinjaman->sisa_pinjaman = 0;
        }
        $pinjaman->save();
        return $pinjaman;
    }
}
