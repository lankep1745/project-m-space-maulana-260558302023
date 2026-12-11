<x-guest-layout>
    <x-slot name="title">Masuk ke Akun</x-slot>

    <div class="p-6 sm:p-8">
        <div class="mb-6">
            <span class="inline-block px-3 py-1 rounded-full bg-violet-50 dark:bg-violet-500/15 text-violet-700 dark:text-violet-300 text-xs font-semibold">
                Selamat Datang Kembali
            </span>
            <h1 class="text-2xl font-extrabold tracking-tight mt-3">Masuk ke M-Space</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">
                Kelola keuangan, stok, dan strategi bisnismu dari satu tempat.
            </p>
        </div>

        <x-auth-session-status class="mb-4 text-xs font-medium text-emerald-600" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Alamat Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="nama@bisniskamu.id"
                    class="saas-input"
                >
                <x-input-error :messages="$errors->get('email')" class="mt-1.5 text-xs text-rose-500" />
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">Kata Sandi</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi"
                    class="saas-input"
                >
                <x-input-error :messages="$errors->get('password')" class="mt-1.5 text-xs text-rose-500" />
            </div>

            <div class="flex items-center justify-between pt-1">
                <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        class="rounded border-slate-300 dark:border-white/20 text-violet-600 focus:ring-violet-500"
                    >
                    <span class="text-xs text-slate-600 dark:text-slate-400">Ingat saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-semibold text-violet-600 hover:underline">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>

            <button
                type="submit"
                class="w-full py-3 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 hover:from-violet-700 hover:to-indigo-700 text-white text-sm font-bold shadow-sm shadow-violet-500/20 transition-all"
            >
                Masuk Sekarang
            </button>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-100 dark:border-white/10 flex items-center justify-between text-xs">
            <span class="text-slate-500 dark:text-slate-400">Belum punya akun?</span>
            <a href="{{ route('register') }}" class="text-violet-600 dark:text-violet-400 font-bold hover:underline">
                Daftar Gratis →
            </a>
        </div>
    </div>
</x-guest-layout>
