<?php

namespace App\Contracts\Interfaces\Eloquent;

interface GetInterface
{
    public function all();
    public function findById(int $id);
}
