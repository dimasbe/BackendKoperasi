<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Simpanan;
use App\Models\Pinjaman;

class LaporanController extends Controller
{
    public function bulanan(Request $request)
    {
        $bulan = $request->query('bulan', now()->month);
        $tahun = $request->query('tahun', now()->year);

        $simpanan = Simpanan::whereMonth('created_at', $bulan)
                            ->whereYear('created_at', $tahun)
                            ->sum('jumlah');

        $pinjaman = Pinjaman::whereMonth('created_at', $bulan)
                            ->whereYear('created_at', $tahun)
                            ->sum('jumlah');

        return response()->json([
            'bulan'     => $bulan,
            'tahun'     => $tahun,
            'simpanan'  => $simpanan,
            'pinjaman'  => $pinjaman,
        ]);
    }

    public function tahunan(Request $request)
    {
        $tahun = $request->query('tahun', now()->year);

        $simpanan = Simpanan::whereYear('created_at', $tahun)->sum('jumlah');
        $pinjaman = Pinjaman::whereYear('created_at', $tahun)->sum('jumlah');

        return response()->json([
            'tahun'     => $tahun,
            'simpanan'  => $simpanan,
            'pinjaman'  => $pinjaman,
        ]);
    }
}
