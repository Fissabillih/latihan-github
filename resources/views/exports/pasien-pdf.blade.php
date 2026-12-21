<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Data Pasien</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #1e293b; }
        h2 { text-align: center; color: #1e2d6b; margin-bottom: 4px; }
        p.sub { text-align: center; color: #64748b; margin: 0 0 16px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        thead tr { background-color: #1e2d6b; color: #fff; }
        th, td { border: 1px solid #cbd5e1; padding: 7px 10px; text-align: left; }
        tbody tr:nth-child(even) { background-color: #f1f5f9; }
    </style>
</head>
<body>
    <h2>Data Pasien — Poliklinik</h2>
    <p class="sub">Dicetak pada {{ \Carbon\Carbon::now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>No</th><th>Nama</th><th>Email</th>
                <th>No. HP</th><th>No. KTP</th><th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pasiens as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->email }}</td>
                <td>{{ $p->no_hp }}</td>
                <td>{{ $p->no_ktp }}</td>
                <td>{{ $p->alamat }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
