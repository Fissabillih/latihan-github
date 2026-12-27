<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pasien</title>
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
        .footer { margin-top: 14px; font-size: 10px; color: #64748b; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Data Pasien</h2>
        <p>Poliklinik &bull; Dicetak pada {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 30px;">No</th>
                <th>Nama Pasien</th>
                <th>Email</th>
                <th>No. KTP</th>
                <th>No. HP</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pasiens as $index => $pasien)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $pasien->nama }}</td>
                <td>{{ $pasien->email }}</td>
                <td>{{ $pasien->no_ktp ?? '-' }}</td>
                <td>{{ $pasien->no_hp ?? '-' }}</td>
                <td>{{ $pasien->alamat ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center">Belum ada data pasien.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Total Pasien: {{ $pasiens->count() }}
    </div>
</body>
</html>
