@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-slate-50 dark:bg-[#0F0E17] border-slate-200 dark:border-white/10 text-slate-900 dark:text-slate-100 focus:border-violet-500 focus:ring-2 focus:ring-violet-500/20 rounded-xl shadow-xs text-sm']) }}>
