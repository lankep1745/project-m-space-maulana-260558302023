<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->invoice_number }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #09090B;
            margin: 0;
            padding: 28px;
        }
        .mono { font-family: DejaVu Sans Mono, monospace; }
        .header-table {
            width: 100%;
            border-bottom: 2px solid #09090B;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }
        .brand {
            font-size: 18px;
            font-weight: bold;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .accent { color: #FF4F00; }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border: 1px solid #09090B;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge-paid {
            border-color: #059669;
            color: #059669;
            background-color: #ECFDF5;
        }
        .badge-unpaid {
            border-color: #FF4F00;
            color: #FF4F00;
            background-color: #FFF7ED;
        }
        .meta-box {
            width: 100%;
            border: 1px solid #D4D4D8;
            background: #F4F5F7;
            margin-bottom: 18px;
            border-collapse: collapse;
        }
        .meta-box td {
            padding: 10px 12px;
            vertical-align: top;
            border-right: 1px solid #D4D4D8;
        }
        .meta-box td:last-child { border-right: none; }
        .label {
            font-size: 9px;
            color: #71717A;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            margin-bottom: 4px;
        }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }
        .items-table th {
            background: #09090B;
            color: #FFFFFF;
            text-align: left;
            padding: 8px 10px;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }
        .items-table td {
            padding: 9px 10px;
            border-bottom: 1px solid #D4D4D8;
        }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .summary-table {
            width: 45%;
            margin-left: auto;
            border-collapse: collapse;
            border: 1px solid #D4D4D8;
        }
        .summary-table td {
            padding: 7px 10px;
            border-bottom: 1px solid #D4D4D8;
        }
        .summary-total {
            background: #FF4F00;
            color: #FFFFFF;
            font-weight: bold;
            font-size: 13px;
        }
        .footer {
            margin-top: 32px;
            padding-top: 12px;
            border-top: 1px solid #D4D4D8;
            font-size: 9px;
            color: #71717A;
        }
    </style>
</head>
<body>
    @php
        $idr = static fn (float|int $val): string => 'Rp ' . number_format((float) $val, 0, ',', '.');
        $items = is_array($invoice->items_json) ? $invoice->items_json : [];
        $bizName = $invoice->user?->business_name ?: ($invoice->user?->name ?? 'M-SPACE VENTURE');
    @endphp

    <table class="header-table">
        <tr>
            <td>
                <div class="brand">
                    <span class="accent">//</span> {{ strtoupper($bizName) }}
                </div>
                <div style="margin-top: 4px; color: #52525B; font-size: 10px;">
                    {{ $invoice->user?->business_category ?: 'Commercial Digital Receipt' }} &bull; Powered by M-Space OS
                </div>
            </td>
            <td class="text-right" style="vertical-align: top;">
                <div class="mono" style="font-size: 14px; font-weight: bold;">{{ $invoice->invoice_number }}</div>
                <div style="margin-top: 6px;">
                    <span class="badge {{ $invoice->status === 'paid' ? 'badge-paid' : 'badge-unpaid' }}">
                        STATUS: {{ strtoupper($invoice->status) }}
                    </span>
                </div>
            </td>
        </tr>
    </table>

    <table class="meta-box">
        <tr>
            <td style="width: 50%;">
                <div class="label">DITAGIHKAN KEPADA (BILL TO)</div>
                <div style="font-weight: bold; font-size: 12px;">{{ $invoice->customer?->name ?? 'Walk-in Customer' }}</div>
                @if($invoice->customer?->whatsapp)
                    <div class="mono" style="margin-top: 2px; color: #52525B;">WhatsApp: +{{ $invoice->customer->whatsapp }}</div>
                @endif
            </td>
            <td style="width: 25%;">
                <div class="label">TANGGAL TERBIT</div>
                <div class="mono" style="font-weight: bold;">{{ $invoice->created_at?->format('Y-m-d') }}</div>
            </td>
            <td style="width: 25%;">
                <div class="label">OPERATOR</div>
                <div style="font-weight: bold;">{{ $invoice->user?->name }}</div>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 8%;">NO</th>
                <th style="width: 44%;">DESKRIPSI ITEM</th>
                <th class="text-center" style="width: 12%;">QTY</th>
                <th class="text-right" style="width: 18%;">HARGA SATUAN</th>
                <th class="text-right" style="width: 18%;">SUBTOTAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $idx => $item)
                <tr>
                    <td class="mono">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                    <td><strong>{{ $item['name'] ?? '-' }}</strong></td>
                    <td class="text-center mono">{{ $item['qty'] ?? 1 }}</td>
                    <td class="text-right mono">{{ $idr((float) ($item['price'] ?? 0)) }}</td>
                    <td class="text-right mono"><strong>{{ $idr((float) ($item['total'] ?? 0)) }}</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="summary-table">
        <tr>
            <td>Subtotal</td>
            <td class="text-right mono">{{ $idr((float) $invoice->subtotal) }}</td>
        </tr>
        <tr>
            <td>Diskon</td>
            <td class="text-right mono">- {{ $idr((float) $invoice->discount) }}</td>
        </tr>
        <tr class="summary-total">
            <td>TOTAL TAGIHAN</td>
            <td class="text-right mono">{{ $idr((float) $invoice->total_amount) }}</td>
        </tr>
    </table>

    <div class="footer">
        <table style="width: 100%;">
            <tr>
                <td>Dokumen ini diterbitkan secara otomatis oleh sistem M-Space Operational Engine (OP-3).</td>
                <td class="text-right mono">GENERATED: {{ now()->format('Y-m-d H:i') }} WIB</td>
            </tr>
        </table>
    </div>
</body>
</html>
