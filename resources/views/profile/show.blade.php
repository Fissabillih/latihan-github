<x-layouts.app title="Profile">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Profile</h2>
        <p class="text-sm text-slate-500 mt-1">Kelola informasi akun Anda</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        {{-- Info Akun --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">Informasi Akun</h3>
                </div>
                <div class="px-6 py-5 flex flex-col gap-4 text-sm">

                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-full bg-gradient-to-br from-[#2d4499] to-[#1e2d6b] flex items-center justify-center text-white text-2xl font-bold">
                            {{ strtoupper(substr($user->nama, 0, 1)) }}
                        </div>
                        <div>
                            <div class="font-bold text-slate-800 text-base">{{ $user->nama }}</div>
                            <div class="text-slate-400 text-xs capitalize">{{ $user->role }}</div>
                        </div>
                    </div>

                    <div class="divider my-0"></div>

                    <div class="flex justify-between">
                        <span class="text-slate-500">Email</span>
                        <span class="font-semibold text-slate-800">{{ $user->email }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">No. HP</span>
                        <span class="font-semibold text-slate-800">{{ $user->no_hp ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Alamat</span>
                        <span class="font-semibold text-slate-800 text-right max-w-[180px]">{{ $user->alamat ?? '-' }}</span>
                    </div>
                    @if ($user->role === 'pasien')
                    <div class="flex justify-between">
                        <span class="text-slate-500">No. RM</span>
                        <span class="font-semibold text-slate-800">{{ $user->no_rm ?? '-' }}</span>
                    </div>
                    @endif
                    @if ($user->role === 'dokter')
                    <div class="flex justify-between">
                        <span class="text-slate-500">Poli</span>
                        <span class="font-semibold text-slate-800">{{ optional($user->poli)->nama_poli ?? '-' }}</span>
                    </div>
                    @endif

                </div>
            </div>
        </div>

        {{-- Ganti Password --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">Ganti Password</h3>
                </div>
                <div class="px-6 py-5">

                    {{-- Sukses --}}
                    @if (session('success'))
                    <div class="alert alert-success mb-5 rounded-xl text-sm">
                        <i class="fas fa-circle-check"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                    @endif

                    <form action="{{ route('profile.password') }}" method="POST" class="flex flex-col gap-4">
                        @csrf
                        @method('PUT')

                        {{-- Password Lama --}}
                        <div class="form-control">
                            <label class="label pb-1">
                                <span class="text-[0.82rem] font-semibold text-gray-700">Password Lama</span>
                            </label>
                            <label class="input input-bordered flex items-center gap-3 rounded-[10px] border-slate-200 bg-slate-50 {{ $errors->has('password_lama') ? 'border-red-400' : '' }}">
                                <i class="fas fa-lock text-slate-400 text-[0.82rem]"></i>
                                <input type="password" name="password_lama" id="pass_lama"
                                    placeholder="Masukkan password lama..."
                                    class="grow bg-transparent text-slate-800 text-[0.88rem]">
                                <i class="fas fa-eye text-slate-400 text-[0.82rem] cursor-pointer"
                                    onclick="togglePassword('pass_lama', this)"></i>
                            </label>
                            @error('password_lama')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Password Baru --}}
                        <div class="form-control">
                            <label class="label pb-1">
                                <span class="text-[0.82rem] font-semibold text-gray-700">Password Baru</span>
                            </label>
                            <label class="input input-bordered flex items-center gap-3 rounded-[10px] border-slate-200 bg-slate-50 {{ $errors->has('password_baru') ? 'border-red-400' : '' }}">
                                <i class="fas fa-lock text-slate-400 text-[0.82rem]"></i>
                                <input type="password" name="password_baru" id="pass_baru"
                                    placeholder="Masukkan password baru..."
                                    class="grow bg-transparent text-slate-800 text-[0.88rem]">
                                <i class="fas fa-eye text-slate-400 text-[0.82rem] cursor-pointer"
                                    onclick="togglePassword('pass_baru', this)"></i>
                            </label>
                            @error('password_baru')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Konfirmasi Password Baru --}}
                        <div class="form-control">
                            <label class="label pb-1">
                                <span class="text-[0.82rem] font-semibold text-gray-700">Konfirmasi Password Baru</span>
                            </label>
                            <label class="input input-bordered flex items-center gap-3 rounded-[10px] border-slate-200 bg-slate-50 {{ $errors->has('password_baru_confirmation') ? 'border-red-400' : '' }}">
                                <i class="fas fa-lock text-slate-400 text-[0.82rem]"></i>
                                <input type="password" name="password_baru_confirmation" id="pass_konfirm"
                                    placeholder="Ulangi password baru..."
                                    class="grow bg-transparent text-slate-800 text-[0.88rem]">
                                <i class="fas fa-eye text-slate-400 text-[0.82rem] cursor-pointer"
                                    onclick="togglePassword('pass_konfirm', this)"></i>
                            </label>
                            @error('password_baru_confirmation')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                            class="mt-2 w-full flex items-center justify-center gap-2 py-2.5 rounded-xl bg-[#2d4499] hover:bg-[#1e2d6b] text-white text-sm font-semibold transition">
                            <i class="fas fa-key"></i>
                            Simpan Password Baru
                        </button>

                    </form>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
    @endpush

</x-layouts.app>
