<?php

namespace App\Exports;

use App\Models\Rental;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class RiwayatPengembalianExport implements FromCollection, WithHeadings, WithMapping
{
    public function __construct(protected array $filters = [])
    {
    }

    public function collection()
    {
        return Rental::with(['car', 'renter'])
            ->sudahSelesai()
            ->filter($this->filters)
            ->latest('returned_at')
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Penyewa',
            'Mobil',
            'start_date',
            'end_date',
            'Hari Terlambat',
            'Denda',
            'Grand Total',
            'Status',
        ];
    }

    public function map($rental): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $rental->renter?->name ?? '-',
            trim(($rental->car?->brand ?? '') . ' ' . ($rental->car?->name ?? '-')),
            optional($rental->start_date)->format('d-m-Y'),
            optional($rental->actual_return_date)->format('d-m-Y'),
            $rental->late_days,
            'Rp ' . number_format($rental->total_fine, 0, ',', '.'),
            'Rp ' . number_format($rental->grand_total, 0, ',', '.'),
            ucfirst($rental->status),
        ];
    }
}