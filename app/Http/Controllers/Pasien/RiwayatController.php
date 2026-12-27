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
                'periksas',
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pasien.riwayat.index', compact('riwayats'));
    }

    public function show($id)
    {
        $daftarPoli = DaftarPoli::where('id_pasien', Auth::id())
            ->with([
                'pasien',
                'jadwalPeriksa.dokter.poli',
                'periksas.detailPeriksas.obat',
            ])
            ->findOrFail($id);

        $periksa = $daftarPoli->periksas->first();

        if (!$periksa) {
            return redirect()
                ->route('pasien.riwayat')
                ->with('error', 'Pendaftaran ini belum diperiksa oleh dokter.');
        }

        return view('pasien.riwayat.show', compact('daftarPoli', 'periksa'));
    }
}
