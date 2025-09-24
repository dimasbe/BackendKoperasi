<?php

namespace App\Contracts\Interfaces;

use App\Contracts\Interfaces\Eloquent\GetInterface;

interface AnggotaInterface extends GetInterface
{
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id);
}
