<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DokterExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        $rows = [];
        $dokters = User::where('role', 'dokter')->with('poli')->get();

        foreach ($dokters as $i => $d) {
            $rows[] = [
                $i + 1,
                $d->nama,
                $d->email,
                $d->no_hp  ?? '-',
                $d->no_ktp ?? '-',
                optional($d->poli)->nama_poli ?? '-',
                $d->alamat ?? '-',
            ];
        }

        return $rows;
    }

    public function headings(): array
    {
        return ['No', 'Nama', 'Email', 'No. HP', 'No. KTP', 'Poli', 'Alamat'];
    }
}
