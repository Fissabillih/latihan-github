<x-layouts.app title="Data Obat">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Data Obat
        </h2>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('obat.export.excel') }}" class="inline-flex items-center gap-2 px-4 py-2.5 
                      bg-emerald-600 hover:bg-emerald-700 
                      text-white text-sm font-semibold 
                      rounded-xl transition">
                <i class="fas fa-file-excel text-sm"></i>
                Export Excel
            </a>

            <a href="{{ route('obat.export.pdf') }}" class="inline-flex items-center gap-2 px-4 py-2.5 
                      bg-rose-600 hover:bg-rose-700 
                      text-white text-sm font-semibold 
                      rounded-xl transition">
                <i class="fas fa-file-pdf text-sm"></i>
                Export PDF
            </a>

            <a href="{{ route('obat.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 
                      bg-primary hover:bg-primary/90 
                      text-white text-sm font-semibold 
                      rounded-xl transition">
                <i class="fas fa-plus text-xs"></i>
                Tambah Obat
            </a>
        </div>
    </div>

    {{-- Flash message dari tambah/edit/hapus --}}
    @if(session('message'))
    <div class="alert alert-success mb-4 rounded-xl shadow-sm">
        <i class="fas fa-check-circle"></i>
        <span>{{ session('message') }}</span>
    </div>
    @endif

    {{-- Error validasi restock --}}
    @error('jumlah')
    <div class="alert alert-error mb-4 rounded-xl shadow-sm">
        <i class="fas fa-circle-xmark"></i>
        <span>{{ $message }}</span>
    </div>
    @enderror

    {{-- Card --}}
    <div class="card bg-base-100 shadow-md rounded-2 border">
        <div class="card-body p-0">

            <div class="overflow-x-auto">
                <table class="table w-full">

                    {{-- Table Head --}}
                    <thead class="bg-slate-50 text-slate-500 uppercase text-xs tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Nama Obat</th>
                            <th class="px-6 py-4">Kemasan</th>
                            <th class="px-6 py-4">Stok</th>
                            <th class="px-6 py-4">Status Stok</th>
                            <th class="px-6 py-4">Harga</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    {{-- Table Body --}}
                    <tbody class="text-sm text-slate-700">
                        @forelse($obats as $obat)
                        <tr class="border-t border-slate-100 hover:bg-slate-50 transition">

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $obat->nama_obat }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-block px-3 py-1 text-xs font-semibold 
                                             rounded-full bg-slate-100 text-slate-700">
                                    {{ $obat->kemasan ?? '-' }}
                                </span>
                            </td>

                            <td class="px-6 py-4 font-bold {{ $obat->stok <= 0 ? 'text-red-600' : ($obat->isStokMenipis() ? 'text-amber-600' : 'text-slate-800') }}">
                                {{ $obat->stok ?? 0 }}
                            </td>

                            <td class="px-6 py-4">
                                @if($obat->stok <= 0)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                                    <i class="fas fa-circle-xmark"></i>
                                    {{ $obat->status_stok }}
                                </span>
                                @elseif($obat->isStokMenipis())
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-full bg-amber-100 text-amber-800">
                                    <i class="fas fa-triangle-exclamation"></i>
                                    {{ $obat->status_stok }}
                                </span>
                                @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                    <i class="fas fa-circle-check"></i>
                                    {{ $obat->status_stok }}
                                </span>
                                @endif
                            </td>

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                Rp {{ number_format($obat->harga, 0, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">

                                    {{-- Restock --}}
                                    <button type="button"
                                        onclick="document.getElementById('restock-modal-{{ $obat->id }}').showModal()"
                                        class="inline-flex items-center gap-1 px-3 py-2
                                               bg-emerald-600 hover:bg-emerald-700
                                               text-white text-xs font-semibold
                                               rounded-lg transition">
                                        <i class="fas fa-boxes-stacked text-xs"></i>
                                        Restock
                                    </button>

                                    {{-- Edit --}}
                                    <a href="{{ route('obat.edit', $obat->id) }}" class="inline-flex items-center gap-1 px-3 py-2 
                                              bg-amber-500 hover:bg-amber-600 
                                              text-white text-xs font-semibold 
                                              rounded-lg transition">
                                        <i class="fas fa-pen text-xs"></i>
                                        Edit
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('obat.destroy', $obat->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            onclick="return confirm('Yakin ingin menghapus obat ini?')" class="inline-flex items-center gap-1 px-3 py-2 
                                                   bg-red-500 hover:bg-red-600 
                                                   text-white text-xs font-semibold 
                                                   rounded-lg transition">
                                            <i class="fas fa-trash text-xs"></i>
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                        {{-- Modal Restock --}}
                        <dialog id="restock-modal-{{ $obat->id }}" class="modal">
                            <div class="modal-box max-w-sm rounded-2xl">
                                <h3 class="font-bold text-lg text-slate-800">
                                    Restock {{ $obat->nama_obat }}
                                </h3>
                                <p class="text-sm text-slate-500 mt-1">
                                    Stok saat ini: <span class="font-bold text-slate-800">{{ $obat->stok ?? 0 }}</span>
                                    ({{ $obat->status_stok }})
                                </p>

                                <form action="{{ route('obat.restock', $obat->id) }}" method="POST" class="mt-4 space-y-4">
                                    @csrf
                                    <div>
                                        <label class="block text-sm font-semibold text-slate-700 mb-1">
                                            Jumlah Tambah Stok <span class="text-red-500">*</span>
                                        </label>
                                        <input type="number" name="jumlah" min="1" step="1" value="10"
                                            class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none"
                                            required>
                                    </div>

                                    <div class="flex justify-end gap-2">
                                        <button type="button"
                                            onclick="document.getElementById('restock-modal-{{ $obat->id }}').close()"
                                            class="px-4 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 text-sm font-semibold">
                                            Batal
                                        </button>
                                        <button type="submit"
                                            class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                                            <i class="fas fa-plus mr-1"></i>
                                            Tambah Stok
                                        </button>
                                    </div>
                                </form>
                            </div>
                            <form method="dialog" class="modal-backdrop">
                                <button>close</button>
                            </form>
                        </dialog>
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
