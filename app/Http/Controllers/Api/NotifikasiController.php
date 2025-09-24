<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Contracts\Interfaces\NotifikasiInterface;

class NotifikasiController extends Controller
{
    protected $notifikasi;

    public function __construct(NotifikasiInterface $notifikasi)
    {
        $this->notifikasi = $notifikasi;
    }

    public function index()
    {
        return response()->json($this->notifikasi->all());
    }

    public function userNotifications($userId)
    {
        return response()->json($this->notifikasi->findByUser($userId));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|exists:users,id',
            'judul'   => 'required|string|max:255',
            'pesan'   => 'required|string',
            'tipe'    => 'in:setoran,angsuran,informasi',
        ]);

        $data['dikirim_pada'] = now();

        return response()->json($this->notifikasi->create($data), 201);
    }

    public function markAsRead($id)
    {
        return response()->json($this->notifikasi->markAsRead($id));
    }

    public function unreadCount($userId)
    {
        return response()->json([
            'unread' => $this->notifikasi->unreadCount($userId)
        ]);
    }

    public function destroy($id)
    {
        $this->notifikasi->delete($id);
        return response()->json(['message' => 'Notifikasi dihapus']);
    }
}
