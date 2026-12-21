<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;

class RiwayatController extends Controller
{
    public function index()
    {
        $riwayats = DaftarPoli::where('id_pasien', Auth::id())
            ->with([
                'jadwalPeriksa.dokter.poli',
                'periksas.detailPeriksas.obat',
            ])
            ->latest()
            ->get();

        return view('pasien.riwayat.index', compact('riwayats'));
    }

    public function show($id)
    {
        $daftar = DaftarPoli::where('id_pasien', Auth::id())
            ->with([
                'jadwalPeriksa.dokter.poli',
                'periksas.detailPeriksas.obat',
            ])
            ->findOrFail($id);

        $periksa = $daftar->periksas->first();

        return view('pasien.riwayat.show', compact('daftar', 'periksa'));
    }
}
