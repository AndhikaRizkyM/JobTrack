<x-guest-layout>
    <!-- Header -->
    <div class="space-y-1 text-left">
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Buat Akun Baru</h1>
        <p class="text-xs text-slate-500 font-semibold">Daftar sekarang untuk mulai mengelola dan melacak lamaran Anda.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4 pt-2">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                <i data-lucide="user" class="w-3.5 h-3.5 text-blue-600"></i>
                <span>Nama Lengkap *</span>
            </label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="John Doe"
                   class="w-full px-4 py-3 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                <i data-lucide="mail" class="w-3.5 h-3.5 text-blue-600"></i>
                <span>Alamat Email *</span>
            </label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="nama@email.com"
                   class="w-full px-4 py-3 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                <i data-lucide="lock" class="w-3.5 h-3.5 text-blue-600"></i>
                <span>Kata Sandi (Minimal 8 Karakter) *</span>
            </label>
            <div class="relative flex items-center">
                <input id="password" type="password" name="password" required minlength="8" oninput="validatePasswordLength(this)" autocomplete="new-password" placeholder="Minimal 8 karakter"
                       class="w-full pl-4 pr-11 py-3 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                <button type="button" onclick="togglePasswordVisibility('password', this)" class="absolute right-3 text-slate-400 hover:text-slate-600 transition-colors p-1.5">
                    <i data-lucide="eye" class="w-4 h-4"></i>
                </button>
            </div>
            <p id="password_min_warning" class="text-[11px] font-bold text-rose-600 mt-1.5 hidden flex items-center gap-1">
                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                <span>Kata sandi kurang dari 8 karakter (minimal 8 karakter).</span>
            </p>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-700 mb-1.5 flex items-center gap-1.5">
                <i data-lucide="shield-check" class="w-3.5 h-3.5 text-blue-600"></i>
                <span>Konfirmasi Kata Sandi *</span>
            </label>
            <div class="relative flex items-center">
                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" placeholder="Ulangi kata sandi"
                       class="w-full pl-4 pr-11 py-3 bg-slate-50/80 border border-slate-200/90 rounded-2xl text-xs font-bold text-slate-900 placeholder:text-slate-400 placeholder:font-normal focus:bg-white focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition-all outline-none">
                <button type="button" onclick="togglePasswordVisibility('password_confirmation', this)" class="absolute right-3 text-slate-400 hover:text-slate-600 transition-colors p-1.5">
                    <i data-lucide="eye" class="w-4 h-4"></i>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit" id="registerSubmitBtn" class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed text-white font-extrabold text-xs rounded-2xl shadow-md shadow-blue-500/20 transition-all flex items-center justify-center gap-2 hover:scale-[1.01] active:scale-[0.99] cursor-pointer">
                <span>Daftar Akun Baru</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </div>
    </form>

    <!-- Footer -->
    <div class="pt-6 border-t border-slate-200/80 text-center">
        <p class="text-xs font-semibold text-slate-500">
            Sudah memiliki akun JobTrack? 
            <a href="{{ route('login') }}" class="font-extrabold text-blue-600 hover:underline ms-1">Masuk di Sini</a>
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

        function validatePasswordLength(input) {
            const warning = document.getElementById('password_min_warning');
            const submitBtn = document.getElementById('registerSubmitBtn');
            if (input.value.length > 0 && input.value.length < 8) {
                warning.classList.remove('hidden');
                input.classList.add('border-rose-400', 'focus:border-rose-600', 'focus:ring-rose-600/10');
                if (submitBtn) submitBtn.disabled = true;
            } else {
                warning.classList.add('hidden');
                input.classList.remove('border-rose-400', 'focus:border-rose-600', 'focus:ring-rose-600/10');
                if (submitBtn) submitBtn.disabled = false;
            }
        }
    </script>
</x-guest-layout>
