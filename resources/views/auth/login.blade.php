<x-guest-layout>
    <x-auth-session-status class="mb-6" :status="session('status')" />

    <div class="mb-8 text-center">
        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Selamat Datang!</h2>
        <p class="text-sm text-slate-500 mt-2 font-medium">Silakan masuk untuk melanjutkan ke panel sistem.</p>
    </div>

    <form method="POST" action="{{ route('login') }}" class="space-y-6">
        @csrf

        <div class="group">
            <x-input-label for="email" :value="__('Alamat Email')" class="text-[10px] font-black uppercase tracking-widest text-slate-400 group-focus-within:text-indigo-600 transition-colors" />
            <x-text-input id="email" class="block mt-1 w-full border-slate-200 rounded-2xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm text-sm px-4 py-3 font-medium" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="admin@desa.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-[11px] font-bold" />
        </div>

        <div class="group">
            <div class="flex justify-between items-center">
                <x-input-label for="password" :value="__('Kata Sandi')" class="text-[10px] font-black uppercase tracking-widest text-slate-400 group-focus-within:text-indigo-600 transition-colors" />
                @if (Route::has('password.request'))
                    <a class="text-[10px] font-bold text-slate-400 hover:text-indigo-600 uppercase tracking-tight transition-colors" href="{{ route('password.request') }}">
                        {{ __('Lupa Sandi?') }}
                    </a>
                @endif
            </div>
            <x-text-input id="password" class="block mt-1 w-full border-slate-200 rounded-2xl focus:ring-indigo-500 shadow-sm text-sm px-4 py-3"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2 text-[11px] font-bold" />
        </div>

        <div class="flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                <input id="remember_me" type="checkbox" class="rounded-lg border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500 transition-all" name="remember">
                <span class="ms-2 text-xs font-bold text-slate-500 group-hover:text-slate-700 transition-colors uppercase tracking-tight">{{ __('Ingat Saya') }}</span>
            </label>
        </div>

        <div>
            <x-primary-button class="w-full justify-center bg-indigo-600 hover:bg-indigo-700 py-4 rounded-2xl shadow-lg shadow-indigo-100 font-black uppercase tracking-widest text-xs transition-all active:scale-[0.98]">
                {{ __('Masuk Ke Sistem') }}
            </x-primary-button>
        </div>

        <div class="flex flex-col items-center gap-3 pt-2">
            <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.2em]">Atau</p>
            <a class="text-xs font-black text-indigo-600 hover:text-indigo-800 transition-colors uppercase tracking-tight" href="{{ route('register') }}">
                {{ __('Belum punya akun? Daftar Sekarang') }}
            </a>
        </div>
    </form>
</x-guest-layout>