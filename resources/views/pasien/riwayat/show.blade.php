<x-layouts.app title="Detail Pemeriksaan">

    {{-- Header --}}
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('pasien.riwayat.index') }}"
            class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 transition">
            <i class="fas fa-arrow-left text-sm"></i>
        </a>
        <h2 class="text-2xl font-bold text-slate-800">Detail Pemeriksaan</h2>
    </div>

    <div class="flex flex-col gap-5">

        {{-- Info Pendaftaran --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">Informasi Pendaftaran</h3>
                </div>
                <div class="px-6 py-5 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div class="flex flex-col gap-1">
                        <span class="text-slate-400 text-xs uppercase tracking-wide">Nama Poli</span>
                        <span class="font-semibold text-slate-800">
                            {{ optional($daftar->jadwalPeriksa->dokter->poli)->nama_poli ?? '-' }}
                        </span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="text-slate-400 text-xs uppercase tracking-wide">Nama Dokter</span>
                        <span class="font-semibold text-slate-800">
                            {{ optional($daftar->jadwalPeriksa->dokter)->nama ?? '-' }}
                        </span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="text-slate-400 text-xs uppercase tracking-wide">Hari &amp; Jam</span>
                        <span class="font-semibold text-slate-800">
                            {{ $daftar->jadwalPeriksa->hari ?? '-' }},
                            {{ $daftar->jadwalPeriksa->jam_mulai
                                ? \Carbon\Carbon::parse($daftar->jadwalPeriksa->jam_mulai)->format('H:i')
                                : '-' }}
                            –
                            {{ $daftar->jadwalPeriksa->jam_selesai
                                ? \Carbon\Carbon::parse($daftar->jadwalPeriksa->jam_selesai)->format('H:i')
                                : '-' }}
                        </span>
                    </div>
                    <div class="flex flex-col gap-1">
                        <span class="text-slate-400 text-xs uppercase tracking-wide">No. Antrian</span>
                        <span class="font-semibold text-slate-800">{{ $daftar->no_antrian }}</span>
                    </div>
                    <div class="flex flex-col gap-1 md:col-span-2">
                        <span class="text-slate-400 text-xs uppercase tracking-wide">Keluhan</span>
                        <span class="text-slate-700">{{ $daftar->keluhan ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        @if ($periksa)

        {{-- Hasil Pemeriksaan --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">Hasil Pemeriksaan</h3>
                </div>
                <div class="px-6 py-5 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div class="flex flex-col gap-1">
                        <span class="text-slate-400 text-xs uppercase tracking-wide">Tanggal Periksa</span>
                        <span class="font-semibold text-slate-800">
                            {{ \Carbon\Carbon::parse($periksa->tgl_periksa)->format('d/m/Y H:i') }}
                        </span>
                    </div>
                    <div class="flex flex-col gap-1 md:col-span-2">
                        <span class="text-slate-400 text-xs uppercase tracking-wide">Catatan Dokter</span>
                        <span class="text-slate-700">{{ $periksa->catatan ?: 'Tidak ada catatan' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Obat yang Diresepkan --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">Obat yang Diresepkan</h3>
                </div>
                @if ($periksa->detailPeriksas && $periksa->detailPeriksas->count() > 0)
                <table class="table table-zebra w-full text-sm">
                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">#</th>
                            <th class="px-6 py-4">Nama Obat</th>
                            <th class="px-6 py-4">Kemasan</th>
                            <th class="px-6 py-4">Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($periksa->detailPeriksas as $i => $detail)
                        <tr>
                            <td class="px-6 py-4 text-slate-500">{{ $i + 1 }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-800">{{ $detail->obat->nama_obat }}</td>
                            <td class="px-6 py-4 text-slate-500">{{ $detail->obat->kemasan ?? '-' }}</td>
                            <td class="px-6 py-4 text-slate-500">Rp {{ number_format($detail->obat->harga, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="px-6 py-5 text-sm text-slate-400">Tidak ada obat yang diresepkan.</div>
                @endif
            </div>
        </div>

        {{-- Total Biaya --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body px-6 py-5 flex items-center justify-between">
                <span class="font-bold text-slate-700">Total Biaya Periksa</span>
                <span class="text-2xl font-bold text-[#2d4499]">
                    Rp {{ number_format($periksa->biaya_periksa, 0, ',', '.') }}
                </span>
            </div>
        </div>

        @endif

    </div>

</x-layouts.app>
