<x-guest-layout>
    <div class="mb-8 text-center">
        <h2 class="text-3xl font-black text-slate-900 tracking-tight">Halo! 👋</h2>
        <p class="text-sm text-slate-500 mt-2 font-medium">Buat akun untuk mulai menyampaikan aspirasi Anda.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div class="group">
            <x-input-label for="name" :value="__('Nama Lengkap')" class="text-[10px] font-black uppercase tracking-widest text-slate-400 group-focus-within:text-indigo-600 transition-colors" />
            <x-text-input id="name" class="block mt-1 w-full border-slate-200 rounded-2xl focus:ring-indigo-500 focus:border-indigo-500 shadow-sm font-bold uppercase text-sm px-4 py-3" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" placeholder="CONTOH: BUDI SANTOSO" />
            <x-input-error :messages="$errors->get('name')" class="mt-2 text-[11px] font-bold" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="group">
                <x-input-label for="nik" :value="__('NIK (16 Digit)')" class="text-[10px] font-black uppercase tracking-widest text-slate-400 group-focus-within:text-indigo-600 transition-colors" />
                <x-text-input id="nik" class="block mt-1 w-full border-slate-200 rounded-2xl focus:ring-indigo-500 shadow-sm font-mono tracking-tighter text-sm px-4 py-3" type="number" name="nik" :value="old('nik')" required placeholder="3507..." />
                <x-input-error :messages="$errors->get('nik')" class="mt-2 text-[11px] font-bold" />
            </div>

            <div class="group">
                <x-input-label for="telp" :value="__('Nomor Telepon')" class="text-[10px] font-black uppercase tracking-widest text-slate-400 group-focus-within:text-indigo-600 transition-colors" />
                <x-text-input id="telp" class="block mt-1 w-full border-slate-200 rounded-2xl focus:ring-indigo-500 shadow-sm text-sm px-4 py-3" type="number" name="telp" :value="old('telp')" required placeholder="0812..." />
                <x-input-error :messages="$errors->get('telp')" class="mt-2 text-[11px] font-bold" />
            </div>
        </div>

        <div class="group">
            <x-input-label for="email" :value="__('Alamat Email')" class="text-[10px] font-black uppercase tracking-widest text-slate-400 group-focus-within:text-indigo-600 transition-colors" />
            <x-text-input id="email" class="block mt-1 w-full border-slate-200 rounded-2xl focus:ring-indigo-500 shadow-sm text-sm px-4 py-3" type="email" name="email" :value="old('email')" required autocomplete="username" placeholder="email@contoh.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2 text-[11px] font-bold" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="group">
                <x-input-label for="password" :value="__('Password')" class="text-[10px] font-black uppercase tracking-widest text-slate-400 group-focus-within:text-indigo-600 transition-colors" />
                <x-text-input id="password" class="block mt-1 w-full border-slate-200 rounded-2xl focus:ring-indigo-500 shadow-sm text-sm px-4 py-3" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-[11px] font-bold" />
            </div>

            <div class="group">
                <x-input-label for="password_confirmation" :value="__('Konfirmasi')" class="text-[10px] font-black uppercase tracking-widest text-slate-400 group-focus-within:text-indigo-600 transition-colors" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full border-slate-200 rounded-2xl focus:ring-indigo-500 shadow-sm text-sm px-4 py-3" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-[11px] font-bold" />
            </div>
        </div>

        <div class="pt-4">
            <x-primary-button class="w-full justify-center bg-indigo-600 hover:bg-indigo-700 py-4 rounded-2xl shadow-lg shadow-indigo-100 font-black uppercase tracking-widest text-xs transition-all active:scale-[0.98]">
                {{ __('Daftar Sekarang') }}
            </x-primary-button>
        </div>

        <div class="flex items-center justify-center mt-6">
            <span class="text-xs text-slate-400 font-medium">Sudah punya akun?</span>
            <a class="ml-1 text-xs font-black text-indigo-600 hover:text-indigo-800 transition-colors uppercase tracking-tight" href="{{ route('login') }}">
                {{ __('Masuk di sini') }}
            </a>
        </div>
    </form>
</x-guest-layout>