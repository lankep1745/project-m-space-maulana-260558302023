<x-app-layout>
    <x-slot name="title">Pengaturan Akun</x-slot>

    <div class="space-y-6">
        <div class="bg-white dark:bg-[#181626] border border-slate-100 dark:border-white/10 rounded-2xl p-6 shadow-sm">
            <h1 class="text-xl font-extrabold tracking-tight">Pengaturan Akun &amp; Profil Bisnis</h1>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Perbarui nama, email, kata sandi, atau keamanan akunmu.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="p-6 bg-white dark:bg-[#181626] border border-slate-100 dark:border-white/10 shadow-sm rounded-2xl">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="p-6 bg-white dark:bg-[#181626] border border-slate-100 dark:border-white/10 shadow-sm rounded-2xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="p-6 bg-white dark:bg-[#181626] border border-slate-100 dark:border-white/10 shadow-sm rounded-2xl">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
