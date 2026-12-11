@php
    $group = null;
    $tabs = [];

    if (request()->routeIs('calculators.*')) {
        $group = 'Kalkulator Bisnis';
        $tabs = [
            ['label' => 'Hitung HPP', 'route' => 'calculators.hpp', 'match' => 'calculators.hpp'],
            ['label' => 'Harga & Margin', 'route' => 'calculators.pricing', 'match' => 'calculators.pricing'],
            ['label' => 'Balik Modal (BEP)', 'route' => 'calculators.bep', 'match' => 'calculators.bep'],
            ['label' => 'Modal Awal', 'route' => 'calculators.budgeting', 'match' => 'calculators.budgeting'],
            ['label' => 'Promo & Diskon', 'route' => 'calculators.promo', 'match' => 'calculators.promo'],
            ['label' => 'Gaji & Bagi Hasil', 'route' => 'calculators.profit-sharing', 'match' => 'calculators.profit-sharing'],
        ];
    } elseif (request()->routeIs('ai.*')) {
        $group = 'Asisten AI';
        $tabs = [
            ['label' => 'Ide Bisnis', 'route' => 'ai.idea', 'match' => 'ai.idea'],
            ['label' => 'Caption & Promosi', 'route' => 'ai.copywriting', 'match' => 'ai.copywriting'],
            ['label' => 'Audit Keuangan', 'route' => 'ai.roaster', 'match' => 'ai.roaster'],
            ['label' => 'Analisis SWOT', 'route' => 'ai.swot', 'match' => 'ai.swot'],
            ['label' => 'Nama Brand', 'route' => 'ai.brand', 'match' => 'ai.brand'],
        ];
    } elseif (request()->routeIs('operations.*')) {
        $group = 'Catatan & Stok';
        $tabs = [
            ['label' => 'Arus Kas', 'route' => 'operations.cashflow.index', 'match' => 'operations.cashflow.*'],
            ['label' => 'Stok Barang', 'route' => 'operations.inventory.index', 'match' => 'operations.inventory.*'],
            ['label' => 'Buat Invoice', 'route' => 'operations.invoices.index', 'match' => 'operations.invoices.*'],
            ['label' => 'Target Omzet', 'route' => 'operations.targets.index', 'match' => 'operations.targets.*'],
            ['label' => 'Data Pelanggan', 'route' => 'operations.customers.index', 'match' => 'operations.customers.*'],
        ];
    }
@endphp

@if(!empty($tabs))
    <div class="mb-5 bg-white dark:bg-[#181626] border border-slate-100 dark:border-white/10 rounded-2xl p-2 shadow-sm flex flex-wrap items-center gap-1.5">
        @foreach($tabs as $tab)
            @php $active = request()->routeIs($tab['match']); @endphp
            <a
                href="{{ route($tab['route']) }}"
                class="px-3.5 py-2 rounded-xl text-xs font-semibold transition-all {{ $active ? 'bg-violet-600 text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:bg-violet-50 dark:hover:bg-white/10' }}"
            >
                {{ $tab['label'] }}
            </a>
        @endforeach
    </div>
@endif
