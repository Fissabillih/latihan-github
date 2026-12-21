<x-layouts.app title="Data Obat">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Data Obat</h2>

        <div class="flex items-center gap-2">
            <a href="{{ route('obat.export.excel') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-green-600 hover:bg-green-700 text-white text-sm font-semibold rounded-xl transition">
                <i class="fas fa-file-excel text-xs"></i>
                Excel
            </a>
            <a href="{{ route('obat.export.pdf') }}"
                class="inline-flex items-center gap-2 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-xl transition">
                <i class="fas fa-file-pdf text-xs"></i>
                PDF
            </a>
            <a href="{{ route('obat.create') }}"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#2d4499] hover:bg-[#1e2d6b] text-white text-sm font-semibold rounded-xl transition">
                <i class="fas fa-plus text-xs"></i>
                Tambah Obat
            </a>
        </div>
    </div>

    {{-- Peringatan Stok Menipis --}}
    @php $stokMenipis = $obats->where('stok', '<', 10)->where('stok', '>', 0); @endphp
    @php $stokHabis   = $obats->where('stok', 0); @endphp

    @if ($stokHabis->count() > 0)
    <div class="alert mb-4 rounded-xl shadow-sm text-sm"
        style="background:#fef2f2; border:1px solid #fca5a5; color:#991b1b;">
        <i class="fas fa-circle-xmark"></i>
        <span>
            <strong>Stok Habis!</strong>
            {{ $stokHabis->pluck('nama_obat')->implode(', ') }} — segera lakukan restock.
        </span>
    </div>
    @endif

    @if ($stokMenipis->count() > 0)
    <div class="alert mb-4 rounded-xl shadow-sm text-sm"
        style="background:#fffbeb; border:1px solid #fcd34d; color:#92400e;">
        <i class="fas fa-triangle-exclamation"></i>
        <span>
            <strong>Stok Hampir Habis!</strong>
            {{ $stokMenipis->pluck('nama_obat')->implode(', ') }} — stok kurang dari 10.
        </span>
    </div>
    @endif

    {{-- Flash Message --}}
    @if (session('message'))
    <div class="alert alert-{{ session('type', 'success') }} mb-4 rounded-xl shadow-sm">
        <i class="fas fa-circle-check"></i>
        <span>{{ session('message') }}</span>
    </div>
    @endif

    {{-- Card --}}
    <div class="card bg-base-100 shadow-md rounded-2xl border">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table w-full">
                    <thead class="bg-slate-50 text-slate-500 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Nama Obat</th>
                            <th class="px-6 py-4">Kemasan</th>
                            <th class="px-6 py-4">Harga</th>
                            <th class="px-6 py-4">Stok</th>
                            <th class="px-6 py-4">Status Stok</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-slate-700">
                        @forelse($obats as $obat)
                        <tr class="border-t border-slate-100 hover:bg-slate-50 transition">

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $obat->nama_obat }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-600">
                                    {{ $obat->kemasan ?? '-' }}
                                </span>
                            </td>

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                Rp {{ number_format($obat->harga, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 font-bold
                                {{ $obat->stok == 0 ? 'text-red-600' : ($obat->stok < 10 ? 'text-amber-600' : 'text-slate-800') }}">
                                {{ $obat->stok }}
                            </td>

                            <td class="px-6 py-4">
                                @if ($obat->stok == 0)
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700 border border-red-200">
                                        <i class="fas fa-circle-xmark text-[10px]"></i>
                                        Habis — Restock!
                                    </span>
                                @elseif ($obat->stok < 10)
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700 border border-amber-200">
                                        <i class="fas fa-triangle-exclamation text-[10px]"></i>
                                        Hampir Habis
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700 border border-green-200">
                                        <i class="fas fa-circle-check text-[10px]"></i>
                                        Aman
                                    </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('obat.edit', $obat->id) }}"
                                        class="inline-flex items-center gap-1 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-lg transition">
                                        <i class="fas fa-pen text-xs"></i>
                                        Edit
                                    </a>
                                    <form action="{{ route('obat.destroy', $obat->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            onclick="return confirm('Yakin ingin menghapus obat ini?')"
                                            class="inline-flex items-center gap-1 px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-xs font-semibold rounded-lg transition">
                                            <i class="fas fa-trash text-xs"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-400">
                                <i class="fas fa-inbox text-3xl mb-3 block"></i>
                                Belum ada data obat
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-layouts.app>
