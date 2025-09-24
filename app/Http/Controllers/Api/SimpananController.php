<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Contracts\Interfaces\SimpananInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SimpananController extends Controller
{
    protected $simpanan;

    public function __construct(SimpananInterface $simpanan)
    {
        $this->simpanan = $simpanan;
    }

    // Admin → input simpanan
    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'jenis'      => 'required|in:pokok,wajib,sukarela',
            'jumlah'     => 'required|numeric|min:0',
            'tanggal'    => 'nullable|date', // nullable supaya bisa kosong
        ]);

        // Jika tanggal tidak dikirim, pakai tanggal hari ini
        if (empty($data['tanggal'])) {
            $data['tanggal'] = now()->format('Y-m-d');
        }

        return response()->json($this->simpanan->create($data), 201);
    }

    // Admin → update simpanan
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'jenis' => 'required|in:pokok,wajib,sukarela',
            'jumlah' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
        ]);

        return response()->json($this->simpanan->update($id, $data));
    }

    // Admin → hapus simpanan
    public function destroy($id)
    {
        $this->simpanan->delete($id);
        return response()->json(['message' => 'Simpanan deleted successfully']);
    }

    // Anggota → lihat riwayat simpanan miliknya
    public function riwayat()
    {
        $anggotaId = Auth::id(); // jika user login = anggota
        return response()->json($this->simpanan->getByAnggota($anggotaId));
    }
}
