<x-guest-layout>
    <!-- Header -->
    <div class="space-y-1 text-left">
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Selamat Datang Kembali</h1>
        <p class="text-xs text-slate-500 font-semibold">Silakan masukkan kredensial akun Anda untuk mengakses dashboard.</p>
    </div>

    <!-- Session Status / Registration Success Notice -->
    @if (session('registered_success'))
        <div class="p-4 bg-emerald-50/90 border border-emerald-200/90 rounded-2xl space-y-1.5 text-left">
            <div class="flex items-center gap-2 text-emerald-900 font-extrabold text-xs">
                <div class="w-6 h-6 rounded-lg bg-emerald-600 text-white flex items-center justify-center font-bold text-xs shrink-0">
                    <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                </div>
                <span>Pembuatan Akun Berhasil!</span>
            </div>
            <p class="text-xs text-emerald-700 font-semibold leading-relaxed">
                {{ session('registered_success') }}
            </p>
        </div>
    @endif

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4 pt-2">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                <i data-lucide="mail" class="w-3.5 h-3.5 text-blue-600"></i>
                <span>Alamat Email *</span>
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nama@email.com"
                   class="w-full px-4 py-3 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1.5">
                <label for="password" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 flex items-center gap-1.5">
                    <i data-lucide="lock" class="w-3.5 h-3.5 text-blue-600"></i>
                    <span>Kata Sandi *</span>
                </label>
                {{-- @if (Route::has('password.request'))
                    <a class="text-[11px] font-extrabold text-blue-600 hover:underline" href="{{ route('password.request') }}">
                        Lupa kata sandi?
                    </a>
                @endif --}}
            </div>
            <div class="relative flex items-center">
                <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••"
                       class="w-full pl-4 pr-11 py-3 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                <button type="button" onclick="togglePasswordVisibility('password', this)" class="absolute right-3 text-slate-400 hover:text-slate-600 transition-colors p-1.5">
                    <i data-lucide="eye" class="w-4 h-4"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Remember Me -->
        {{-- <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox" class="w-4 h-4 rounded-lg border-slate-300 text-blue-600 shadow-2xs focus:ring-blue-500 focus:ring-2 transition-all" name="remember">
                <span class="ms-2 text-xs font-bold text-slate-700">Ingat Saya di Perangkat Ini</span>
            </label>
        </div> --}}

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-extrabold text-xs rounded-2xl shadow-md shadow-blue-500/20 transition-all flex items-center justify-center gap-2 hover:scale-[1.01] active:scale-[0.99] cursor-pointer">
                <span>Masuk</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </div>
    </form>

    <!-- Footer -->
    <div class="pt-6 border-t border-slate-200/80 text-center">
        <p class="text-xs font-semibold text-slate-500">
            Belum memiliki akun JobTrack? 
            <a href="{{ route('register') }}" class="font-extrabold text-blue-600 hover:underline ms-1">Daftar Akun Baru</a>
        </p>
    </div>

    <script>
        function togglePasswordVisibility(fieldId, btn) {
            const field = document.getElementById(fieldId);
            const icon = btn.querySelector('i');
            if (field.type === 'password') {
                field.type = 'text';
                icon.setAttribute('data-lucide', 'eye-off');
            } else {
                field.type = 'password';
                icon.setAttribute('data-lucide', 'eye');
            }
            lucide.createIcons();
        }
    </script>
</x-guest-layout>
