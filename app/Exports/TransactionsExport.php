<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Enumerable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransactionsExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(private readonly Collection $transactions)
    {
    }

    public function collection(): Enumerable
    {
        return $this->transactions;
    }

    public function headings(): array
    {
        return [
            'ID',
            'Tanggal',
            'Tipe',
            'Kategori',
            'Deskripsi',
            'Nominal (IDR)',
        ];
    }

    public function map(mixed $row): array
    {
        return [
            $row->id,
            $row->transaction_date?->format('Y-m-d'),
            strtoupper($row->type),
            $row->category,
            $row->description,
            (float) $row->amount,
        ];
    }
}
