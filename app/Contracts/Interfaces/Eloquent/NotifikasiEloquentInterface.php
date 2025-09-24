<?php

namespace App\Contracts\Interfaces\Eloquent;

interface NotifikasiEloquentInterface
{
    public function findByUser(int $userId);
    public function markAsRead(int $id);
    public function unreadCount(int $userId);
}
