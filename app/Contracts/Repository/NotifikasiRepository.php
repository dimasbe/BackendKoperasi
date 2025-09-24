<?php

namespace App\Contracts\Repository;

use App\Models\Notifikasi;
use App\Contracts\Interfaces\NotifikasiInterface;

class NotifikasiRepository implements NotifikasiInterface
{
    protected $model;

    public function __construct(Notifikasi $notifikasi)
    {
        $this->model = $notifikasi;
    }

    // BaseInterface
    public function all()
    {
        return $this->model->latest()->get();
    }

    public function findById(int $id)
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data)
    {
        $notif = $this->findById($id);
        $notif->update($data);
        return $notif;
    }

    public function delete(int $id)
    {
        $notif = $this->findById($id);
        return $notif->delete();
    }

    // NotifikasiEloquentInterface
    public function findByUser(int $userId)
    {
        return $this->model->where('user_id', $userId)->latest()->get();
    }

    public function markAsRead(int $id)
    {
        $notif = $this->findById($id);
        $notif->is_read = true;
        $notif->save();
        return $notif;
    }

    public function unreadCount(int $userId)
    {
        return $this->model->where('user_id', $userId)->where('is_read', false)->count();
    }
}
