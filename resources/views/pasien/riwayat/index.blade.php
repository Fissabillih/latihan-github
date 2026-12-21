<x-layouts.app title="Riwayat Pendaftaran Poli">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Riwayat Pendaftaran Poli
        </h2>
    </div>

    {{-- Card --}}
    <div class="card bg-base-100 shadow-md rounded-2xl border">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">#</th>
                            <th class="px-6 py-4">Nama Poli</th>
                            <th class="px-6 py-4">Nama Dokter</th>
                            <th class="px-6 py-4">Hari / Jam</th>
                            <th class="px-6 py-4">No. Antrian</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayats as $i => $riwayat)
                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-6 py-4 text-slate-500">{{ $i + 1 }}</td>

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ optional($riwayat->jadwalPeriksa->dokter->poli)->nama_poli ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-700">
                                {{ optional($riwayat->jadwalPeriksa->dokter)->nama ?? '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-500">
                                {{ $riwayat->jadwalPeriksa->hari ?? '-' }},
                                {{ $riwayat->jadwalPeriksa->jam_mulai
                                    ? \Carbon\Carbon::parse($riwayat->jadwalPeriksa->jam_mulai)->format('H:i')
                                    : '-' }}
                                –
                                {{ $riwayat->jadwalPeriksa->jam_selesai
                                    ? \Carbon\Carbon::parse($riwayat->jadwalPeriksa->jam_selesai)->format('H:i')
                                    : '-' }}
                            </td>

                            <td class="px-6 py-4 text-slate-500">
                                {{ $riwayat->no_antrian }}
                            </td>

                            <td class="px-6 py-4">
                                @if ($riwayat->periksas->isNotEmpty())
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700 border border-green-200">
                                        <i class="fas fa-circle-check text-[10px]"></i>
                                        Sudah Diperiksa
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700 border border-amber-200">
                                        <i class="fas fa-clock text-[10px]"></i>
                                        Menunggu
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right">
                                @if ($riwayat->periksas->isNotEmpty())
                                    <a href="{{ route('pasien.riwayat.show', $riwayat->id) }}"
                                        class="inline-flex items-center gap-1 px-4 py-2 bg-[#2d4499] hover:bg-[#1e2d6b] text-white text-xs font-semibold rounded-lg transition">
                                        <i class="fas fa-eye text-xs"></i>
                                        Detail
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">—</span>
                                @endif
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-14 text-slate-400">
                                <div class="flex flex-col items-center gap-2">
                                    <i class="fas fa-inbox text-3xl"></i>
                                    <span>Belum ada riwayat pendaftaran</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-layouts.app>
