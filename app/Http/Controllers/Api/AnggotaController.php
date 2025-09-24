<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Contracts\Interfaces\AnggotaInterface;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    protected $anggota;

    public function __construct(AnggotaInterface $anggota)
    {
        $this->anggota = $anggota;
    }

    public function index()
    {
        return response()->json($this->anggota->all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|unique:anggotas',
            'simpanan_pokok' => 'nullable|numeric',
            'simpanan_wajib' => 'nullable|numeric',
        ]);

        return response()->json($this->anggota->create($data), 201);
    }

    public function show($id)
    {
        return response()->json($this->anggota->findById($id));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|unique:anggotas,no_hp,' . $id,
            'simpanan_pokok' => 'nullable|numeric',
            'simpanan_wajib' => 'nullable|numeric',
        ]);

        return response()->json($this->anggota->update($id, $data));
    }

    public function destroy($id)
    {
        $this->anggota->delete($id);
        return response()->json(['message' => 'Anggota deleted successfully']);
    }
}
