<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan M-Space</title>
    <style>
        body { font-family: DejaVu Sans, Helvetica, Arial, sans-serif; font-size: 10.5px; color: #09090B; margin: 0; padding: 26px; }
        .mono { font-family: DejaVu Sans Mono, monospace; }
        .letterhead { width: 100%; border-bottom: 2px solid #09090B; padding-bottom: 12px; margin-bottom: 16px; }
        .biz-title { font-size: 17px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.06em; }
        .accent { color: #FF4F00; }
        .summary-grid { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .summary-grid td { width: 33.33%; border: 1px solid #D4D4D8; padding: 10px 12px; background: #F4F5F7; }
        .label { font-size: 8.5px; color: #71717A; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 4px; }
        .val { font-size: 13px; font-weight: bold; }
        .ledger { width: 100%; border-collapse: collapse; }
        .ledger th { background: #09090B; color: #FFFFFF; padding: 7px 8px; text-align: left; font-size: 8.5px; text-transform: uppercase; }
        .ledger td { padding: 7px 8px; border-bottom: 1px solid #D4D4D8; }
        .text-right { text-align: right; }
        .inc { color: #059669; font-weight: bold; }
        .exp { color: #DC2626; font-weight: bold; }
        .footer { margin-top: 26px; border-top: 1px solid #D4D4D8; padding-top: 10px; font-size: 8.5px; color: #71717A; }
    </style>
</head>
<body>
    @php
        $idr = static fn (float|int $val): string => 'Rp ' . number_format((float) $val, 0, ',', '.');
        $bizName = $user->business_name ?: $user->name;
    @endphp

    <table class="letterhead">
        <tr>
            <td>
                <div class="biz-title"><span class="accent">//</span> {{ strtoupper($bizName) }}</div>
                <div style="margin-top: 4px; color: #52525B; font-size: 10px;">
                    {{ $user->business_category ?: 'Gen Z Venture Unit' }} &bull; Operator: {{ $user->name }} ({{ $user->email }})
                </div>
            </td>
            <td class="text-right" style="vertical-align: top;">
                <div style="font-weight: bold; font-size: 12px;">LAPORAN MUTASI KEUANGAN</div>
                <div class="mono" style="margin-top: 4px; color: #FF4F00;">PERIODE: {{ $startDate }} s/d {{ $endDate }}</div>
            </td>
        </tr>
    </table>

    <table class="summary-grid">
        <tr>
            <td>
                <div class="label">TOTAL PEMASUKAN (INCOME)</div>
                <div class="val mono inc">+ {{ $idr($summary['income']) }}</div>
            </td>
            <td>
                <div class="label">TOTAL PENGELUARAN (EXPENSE)</div>
                <div class="val mono exp">- {{ $idr($summary['expense']) }}</div>
            </td>
            <td>
                <div class="label">LABA BERSIH (NET PROFIT)</div>
                <div class="val mono" style="color: #FF4F00;">{{ $idr($summary['net_profit']) }}</div>
            </td>
        </tr>
    </table>

    <table class="ledger">
        <thead>
            <tr>
                <th style="width: 14%;">TANGGAL</th>
                <th style="width: 11%;">TIPE</th>
                <th style="width: 20%;">KATEGORI</th>
                <th style="width: 35%;">DESKRIPSI</th>
                <th class="text-right" style="width: 20%;">NOMINAL (IDR)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $tx)
                <tr>
                    <td class="mono">{{ $tx->transaction_date?->format('Y-m-d') }}</td>
                    <td class="mono">{{ strtoupper($tx->type) }}</td>
                    <td>{{ $tx->category }}</td>
                    <td>{{ $tx->description }}</td>
                    <td class="text-right mono {{ $tx->type === 'income' ? 'inc' : 'exp' }}">
                        {{ $tx->type === 'income' ? '+' : '-' }} {{ $idr((float) $tx->amount) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 18px; color: #71717A;">Tidak ada transaksi pada periode terpilih.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak resmi melalui M-Space Financial Reporting Engine (MOD-18) pada {{ now()->format('Y-m-d H:i') }} WIB.
    </div>
</body>
</html>
