<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Obat</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .header { text-align: center; margin-bottom: 18px; border-bottom: 2px solid #334155; padding-bottom: 10px; }
        .header h2 { margin: 0; font-size: 18px; color: #0f172a; }
        .header p { margin: 4px 0 0; font-size: 11px; color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 7px 8px; text-align: left; }
        th { background-color: #f1f5f9; font-weight: bold; font-size: 10px; text-transform: uppercase; color: #334155; }
        tr:nth-child(even) td { background-color: #f8fafc; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .footer { margin-top: 14px; font-size: 10px; color: #64748b; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Data Obat</h2>
        <p>Poliklinik &bull; Dicetak pada {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th>Nama Obat</th>
                <th>Kemasan</th>
                <th class="text-center">Stok</th>
                <th>Status Stok</th>
                <th class="text-right">Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse($obats as $index => $obat)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $obat->nama_obat }}</td>
                <td>{{ $obat->kemasan ?? '-' }}</td>
                <td class="text-center">{{ $obat->stok ?? 0 }}</td>
                <td>{{ $obat->status_stok }}</td>
                <td class="text-right">Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada data obat.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Jenis Obat: {{ $obats->count() }}
    </div>
</body>
</html>
