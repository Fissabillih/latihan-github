<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ObatExport;
use App\Http\Controllers\Controller;
use App\Models\Obat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::orderBy('nama_obat')->get();

        return view('admin.obat.index', compact('obats'));
    }

    public function create()
    {
        return view('admin.obat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_obat' => 'required|string',
            'kemasan' => 'required|string',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        Obat::create([
            'nama_obat' => $request->nama_obat,
            'kemasan' => $request->kemasan,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        return redirect()
            ->route('obat.index')
            ->with('message', 'Data Obat Berhasil dibuat')
            ->with('type', 'success');
    }

    public function edit(string $id)
    {
        $obat = Obat::findOrFail($id);
        return view('admin.obat.edit')->with([
            'obat' => $obat
        ]);
    }
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_obat' => 'required|string',
            'kemasan' => 'nullable|string',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $obat = Obat::findOrFail($id);
        $obat->update([
            'nama_obat' => $request->nama_obat,
            'kemasan' => $request->kemasan,
            'harga' => $request->harga,
            'stok' => $request->stok,
        ]);

        return redirect()
            ->route('obat.index')
            ->with('message', 'Data Obat berhasil di edit')
            ->with('type', 'success');
    }

    public function destroy(string $id)
    {
        $obat = Obat::findOrFail($id);
        $obat->delete();

        return redirect()
            ->route('obat.index')
            ->with('message', 'Data Obat berhasil di Hapus')
            ->with('type', 'success');
    }

    public function exportExcel()
    {
        return Excel::download(new ObatExport(), 'data-obat.xlsx');
    }

    public function exportPdf()
    {
        $obats = Obat::orderBy('nama_obat')->get();
        $pdf = Pdf::loadView('admin.exports.obat-pdf', compact('obats'))->setPaper('a4', 'portrait');
        return $pdf->download('data-obat.pdf');
    }

    public function restock(Request $request, string $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ], [
            'jumlah.required' => 'Jumlah restock wajib diisi.',
            'jumlah.integer' => 'Jumlah restock harus berupa angka.',
            'jumlah.min' => 'Jumlah restock minimal 1.',
        ]);

        $obat = Obat::findOrFail($id);
        $stokAwal = $obat->stok;
        $jumlah = (int) $request->jumlah;
        $obat->increment('stok', $jumlah);
        $stokAkhir = $obat->fresh()->stok;

        return redirect()
            ->route('obat.index')
            ->with('success', "Stok {$obat->nama_obat} berhasil ditambah {$jumlah} (sebelumnya: {$stokAwal}, sekarang: {$stokAkhir}).");
    }
}