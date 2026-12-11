<x-guest-layout>
    <x-slot name="title">Daftar Akun Baru</x-slot>

    <div class="p-6 sm:p-8">
        <div class="mb-6">
            <span class="inline-block px-3 py-1 rounded-full bg-orange-50 dark:bg-orange-500/15 text-orange-600 dark:text-orange-300 text-xs font-semibold">
                Gratis Untuk Memulai
            </span>
            <h1 class="text-2xl font-extrabold tracking-tight mt-3">Buat Workspace Bisnismu</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                Daftar dalam 30 detik dan rapikan keuangan bisnismu hari ini.
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-3.5">
            @csrf

            <div>
                <label for="name" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Maulana Ahmad" class="saas-input">
                <x-input-error :messages="$errors->get('name')" class="mt-1 text-xs text-rose-500" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="business_name" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Nama Bisnis</label>
                    <input id="business_name" type="text" name="business_name" value="{{ old('business_name') }}" placeholder="Kopi Skena Lab" class="saas-input">
                    <x-input-error :messages="$errors->get('business_name')" class="mt-1 text-xs text-rose-500" />
                </div>
                <div>
                    <label for="business_category" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Kategori Bisnis</label>
                    <input id="business_category" type="text" name="business_category" value="{{ old('business_category') }}" placeholder="F&B / Fashion" class="saas-input">
                    <x-input-error :messages="$errors->get('business_category')" class="mt-1 text-xs text-rose-500" />
                </div>
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Alamat Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="founder@brand.id" class="saas-input">
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs text-rose-500" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Kata Sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Min. 8 karakter" class="saas-input">
                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs text-rose-500" />
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Ulangi Kata Sandi</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi sandi" class="saas-input">
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-xs text-rose-500" />
                </div>
            </div>

            <button
                type="submit"
                class="w-full py-3 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-700 hover:to-indigo-700 text-white text-sm font-bold shadow-sm shadow-violet-500/20 transition-all mt-2"
            >
                Buat Akun Gratis
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-100 dark:border-white/10 flex items-center justify-between text-xs">
            <span class="text-slate-500 dark:text-slate-400">Sudah punya akun?</span>
            <a href="{{ route('login') }}" class="text-violet-600 dark:text-violet-400 font-bold hover:underline">
                Masuk Sekarang →
            </a>
        </div>
    </div>
</x-guest-layout>
