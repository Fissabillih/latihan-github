<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PasienExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        $rows = [];
        $pasiens = User::where('role', 'pasien')->get();

        foreach ($pasiens as $i => $p) {
            $rows[] = [
                $i + 1,
                $p->nama,
                $p->email,
                $p->no_hp  ?? '-',
                $p->no_ktp ?? '-',
                $p->alamat ?? '-',
            ];
        }

        return $rows;
    }

    public function headings(): array
    {
        return ['No', 'Nama', 'Email', 'No. HP', 'No. KTP', 'Alamat'];
    }
}
