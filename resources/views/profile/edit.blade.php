<x-layouts.app title="Profile">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Profile
        </h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Informasi Akun --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200 h-fit">
            <div class="card-body p-0">
                <div class="px-6 py-6 flex flex-col items-center text-center border-b border-slate-200">
                    <div class="w-20 h-20 rounded-full bg-primary text-primary-content flex items-center justify-center text-3xl font-bold mb-3">
                        {{ strtoupper(substr($user->nama ?? 'U', 0, 1)) }}
                    </div>
                    <div class="font-bold text-slate-800 text-lg">{{ $user->nama }}</div>
                    <span class="mt-1 px-3 py-1 rounded-full text-xs font-semibold uppercase bg-blue-100 text-blue-700">
                        {{ $user->role }}
                    </span>
                </div>
                <div class="px-6 py-5 flex flex-col gap-3 text-sm">
                    <div class="flex gap-2">
                        <span class="w-24 text-slate-500 font-medium">Email</span>
                        <span class="text-slate-800 break-all">{{ $user->email }}</span>
                    </div>
                    @if($user->role === 'pasien')
                    <div class="flex gap-2">
                        <span class="w-24 text-slate-500 font-medium">No. RM</span>
                        <span class="text-slate-800">{{ $user->no_rm ?? '-' }}</span>
                    </div>
                    @endif
                    @if($user->role === 'dokter')
                    <div class="flex gap-2">
                        <span class="w-24 text-slate-500 font-medium">Poli</span>
                        <span class="text-slate-800">{{ $user->poli->nama_poli ?? '-' }}</span>
                    </div>
                    @endif
                    @if($user->role !== 'admin')
                    <div class="flex gap-2">
                        <span class="w-24 text-slate-500 font-medium">No. HP</span>
                        <span class="text-slate-800">{{ $user->no_hp ?? '-' }}</span>
                    </div>
                    <div class="flex gap-2">
                        <span class="w-24 text-slate-500 font-medium">Alamat</span>
                        <span class="text-slate-800">{{ $user->alamat ?? '-' }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Form Ganti Password --}}
        <div class="card bg-base-100 shadow-sm rounded-2xl border border-slate-200 lg:col-span-2">
            <div class="card-body p-0">
                <div class="px-6 py-4 border-b border-slate-200">
                    <h3 class="font-bold text-slate-800">
                        <i class="fas fa-key mr-1 text-slate-500"></i>
                        Ganti Password
                    </h3>
                </div>

                <form action="{{ route($user->role . '.profile.password') }}" method="POST" class="px-6 py-6">
                    @csrf
                    @method('PUT')

                    {{-- Password Lama --}}
                    <div class="mb-5">
                        <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1">
                            Password Lama <span class="text-red-500">*</span>
                        </label>
                        <input type="password" id="current_password" name="current_password"
                            placeholder="Masukkan password lama..." autocomplete="current-password"
                            class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none
                                   @error('current_password') border-red-500 @enderror">
                        @error('current_password')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password Baru --}}
                    <div class="mb-5">
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">
                            Password Baru <span class="text-red-500">*</span>
                        </label>
                        <input type="password" id="password" name="password"
                            placeholder="Minimal 6 karakter..." autocomplete="new-password"
                            class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none
                                   @error('password') border-red-500 @enderror">
                        @error('password')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Konfirmasi Password Baru --}}
                    <div class="mb-8">
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">
                            Konfirmasi Password Baru <span class="text-red-500">*</span>
                        </label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            placeholder="Ulangi password baru..." autocomplete="new-password"
                            class="w-full px-4 py-2 border-2 rounded-lg focus:border-primary focus:outline-none
                                   @error('password_confirmation') border-red-500 @enderror">
                        @error('password_confirmation')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary hover:bg-primary/90
                               text-white font-semibold text-sm transition">
                        <i class="fas fa-save mr-1"></i>
                        Simpan Password
                    </button>
                </form>
            </div>
        </div>

    </div>

</x-layouts.app>
