<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Contracts\Interfaces\PinjamanInterface;
use Illuminate\Http\Request;

class PinjamanController extends Controller
{
    protected $pinjaman;

    public function __construct(PinjamanInterface $pinjaman)
    {
        $this->pinjaman = $pinjaman;
    }

    public function index()
    {
        return response()->json($this->pinjaman->all());
    }

    public function show($id)
    {
        return response()->json($this->pinjaman->findById($id));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id' => 'required|exists:anggotas,id',
            'jumlah' => 'required|numeric',
            'tenor' => 'required|integer|min:1',
        ]);

        return response()->json($this->pinjaman->store($data));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'jumlah' => 'nullable|numeric',
            'tenor' => 'nullable|integer|min:1',
            'status' => 'nullable|in:pending,approved,rejected',
        ]);

        return response()->json($this->pinjaman->update($id, $data));
    }

    public function destroy($id)
    {
        return response()->json(['deleted' => $this->pinjaman->delete($id)]);
    }

    public function approve($id)
    {
        return response()->json($this->pinjaman->approve($id));
    }

    public function reject($id)
    {
        return response()->json($this->pinjaman->reject($id));
    }

    public function angsuran(Request $request, $id)
    {
        $data = $request->validate([
            'jumlah' => 'required|numeric|min:1',
        ]);

        return response()->json($this->pinjaman->bayarAngsuran($id, $data['jumlah']));
    }
}
