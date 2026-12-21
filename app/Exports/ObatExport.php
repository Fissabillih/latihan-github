<?php

namespace App\Exports;

use App\Models\Obat;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ObatExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        $rows = [];
        $obats = Obat::all();

        foreach ($obats as $i => $o) {
            $rows[] = [
                $i + 1,
                $o->nama_obat,
                $o->kemasan ?? '-',
                $o->harga,
                $o->stok ?? 0,
            ];
        }

        return $rows;
    }

    public function headings(): array
    {
        return ['No', 'Nama Obat', 'Kemasan', 'Harga (Rp)', 'Stok'];
    }
}
