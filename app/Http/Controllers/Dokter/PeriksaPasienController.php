<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PeriksaPasienController extends Controller
{
    public function index()
    {
        $dokterId = Auth::id();

        $daftarPasien = DaftarPoli::with(['pasien', 'jadwalPeriksa', 'periksas'])
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId) {
                $query->where('id_dokter', $dokterId);
            })
            ->orderBy('no_antrian')
            ->get();

        return view('dokter.periksa-pasien.index', compact('daftarPasien'));
    }

    public function create($id)
    {
        $obats = Obat::orderBy('nama_obat')->get();

        return view('dokter.periksa-pasien.create', compact('obats', 'id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_daftar_poli' => 'required|exists:daftar_poli,id',
            'obat_json' => 'required|string',
            'catatan' => 'nullable|string',
            'biaya_periksa' => 'required|integer|min:0',
        ]);

        $decoded = json_decode($request->obat_json, true);

        if (!is_array($decoded) || count($decoded) === 0) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Pilih minimal satu obat sebelum menyimpan.');
        }

        // Mendukung format array ID ([1, 2]) maupun array objek ([{id: 1, qty: 2}])
        $obatQty = [];
        foreach ($decoded as $item) {
            if (is_array($item)) {
                $idObat = (int) ($item['id'] ?? 0);
                $qty = max(1, (int) ($item['qty'] ?? 1));
            } else {
                $idObat = (int) $item;
                $qty = 1;
            }

            if ($idObat <= 0) {
                continue;
            }

            $obatQty[$idObat] = ($obatQty[$idObat] ?? 0) + $qty;
        }

        if (count($obatQty) === 0) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Data obat yang dipilih tidak valid.');
        }

        try {
            DB::transaction(function () use ($request, $obatQty) {
                $obats = Obat::whereIn('id', array_keys($obatQty))
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $totalHargaObat = 0;

                foreach ($obatQty as $idObat => $qty) {
                    $obat = $obats->get($idObat);

                    if (!$obat) {
                        throw ValidationException::withMessages([
                            'obat_json' => 'Salah satu obat yang dipilih tidak ditemukan.',
                        ]);
                    }

                    if ($obat->stok < $qty) {
                        throw ValidationException::withMessages([
                            'obat_json' => "Stok obat {$obat->nama_obat} tidak mencukupi (tersedia: {$obat->stok}, dibutuhkan: {$qty}).",
                        ]);
                    }

                    $totalHargaObat += $obat->harga * $qty;
                }

                $periksa = Periksa::create([
                    'id_daftar_poli' => $request->id_daftar_poli,
                    'tgl_periksa' => now(),
                    'catatan' => $request->catatan,
                    'biaya_periksa' => $totalHargaObat + 150000,
                ]);

                foreach ($obatQty as $idObat => $qty) {
                    $obat = $obats->get($idObat);

                    for ($i = 0; $i < $qty; $i++) {
                        DetailPeriksa::create([
                            'id_periksa' => $periksa->id,
                            'id_obat' => $obat->id,
                        ]);
                    }

                    $obat->decrement('stok', $qty);
                }
            });
        } catch (ValidationException $e) {
            $pesan = collect($e->errors())->flatten()->first() ?? 'Stok obat tidak mencukupi.';

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $pesan);
        }

        return redirect()
            ->route('periksa-pasien.index')
            ->with('success', 'Data periksa pasien berhasil disimpan.');
    }
}
