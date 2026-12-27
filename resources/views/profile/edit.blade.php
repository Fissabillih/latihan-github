<x-layouts.app title="Reset Sandi">

    <div class="max-w-lg mx-auto">

        {{-- Header --}}
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-800">
                Reset Sandi
            </h2>
        </div>

        {{-- Form Reset Sandi --}}
        <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
            <div class="card-body p-6">

                <form action="{{ route('profile.password.update') }}" method="POST" novalidate class="space-y-4">
                    @csrf
                    @method('PUT')

                    {{-- Password Lama --}}
                    <div>
                        <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1">
                            Password Lama <span class="text-red-500">*</span>
                        </label>
                        <input id="current_password" type="password" name="current_password"
                            placeholder="Masukkan password lama..."
                            class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none @error('current_password') border-red-500 @enderror">
                        @error('current_password')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">
                            Password Baru <span class="text-red-500">*</span>
                        </label>
                        <input id="password" type="password" name="password"
                            placeholder="Masukkan password baru..."
                            class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none @error('password') border-red-500 @enderror">
                        @error('password')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password Baru --}}
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">
                            Konfirmasi Password Baru <span class="text-red-500">*</span>
                        </label>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                            placeholder="Ulangi password baru..."
                            class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none @error('password_confirmation') border-red-500 @enderror">
                        @error('password_confirmation')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-primary
                                   hover:bg-primary/90 text-white font-semibold text-sm transition">
                            <i class="fas fa-save"></i>
                            Simpan Password
                        </button>
                    </div>
                </form>

            </div>
        </div>

    </div>

</x-layouts.app>
