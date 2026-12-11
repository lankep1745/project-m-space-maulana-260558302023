@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-semibold text-xs text-slate-600 dark:text-slate-300']) }}>
    {{ $value ?? $slot }}
</label>
