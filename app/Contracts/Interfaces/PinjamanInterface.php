<?php

namespace App\Contracts\Interfaces;

use Illuminate\Database\Eloquent\Collection;

interface PinjamanInterface
{
    public function all(): Collection;
    public function findById(int $id);
    public function store(array $data);
    public function update(int $id, array $data);
    public function delete(int $id): bool;
    public function approve(int $id);
    public function reject(int $id);
    public function bayarAngsuran(int $id, float $jumlah);
}
