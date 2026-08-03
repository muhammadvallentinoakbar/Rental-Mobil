<?php

namespace App\Services;

use App\Models\Rental;
use App\Mail\RentalCompleted;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PengembalianService
{
    public function proses(Rental $rental, array $data): Rental
    {
        $dueDate    = Carbon::parse($rental->end_date)->startOfDay();
        $returnDate = Carbon::parse($data['actual_return_date'] ?? now())->startOfDay();

        $lateDays = $dueDate->diffInDays($returnDate, false);
        $lateDays = $lateDays > 0 ? (int) $lateDays : 0;

        $finePerDay = (float) ($data['fine_per_day'] ?? 100000);
        $totalFine  = $lateDays * $finePerDay;

        $damageFee = (float) ($data['damage_fee'] ?? 0);

        $grandTotal = (float) $rental->harga_rental + $totalFine + $damageFee;

        $rental->update([
            'actual_return_date' => $returnDate,
            'returned_at'        => now(),
            'late_days'          => $lateDays,
            'fine_per_day'       => $finePerDay,
            'total_fine'         => $totalFine,
            'kondisi_kendaraan'  => $data['kondisi_kendaraan'] ?? 'baik',
            'damage_fee'         => $damageFee,
            'foto_kembali'       => $data['foto_kembali'] ?? null,
            'catatan_admin'      => $data['catatan_admin'] ?? null,
            'grand_total'        => $grandTotal,
            'status'             => 'selesai',
        ]);

        // Send email notification
        try {
            Mail::to($rental->renter->email)->send(new RentalCompleted($rental));
        } catch (\Exception $e) {
            // Log the error but don't interrupt the flow
            Log::error('Failed to send rental completion email: ' . $e->getMessage());
        }

        $rental->car()->update(['status' => 'tersedia']);

        return $rental;
    }

    public function simulasi(Rental $rental, ?string $tanggalKembali = null, float $finePerDay = 100000): array
    {
        $dueDate    = Carbon::parse($rental->end_date)->startOfDay();
        $returnDate = Carbon::parse($tanggalKembali ?? now())->startOfDay();

        $lateDays = $dueDate->diffInDays($returnDate, false);
        $lateDays = $lateDays > 0 ? (int) $lateDays : 0;

        $totalFine  = $lateDays * $finePerDay;
        $grandTotal = (float) $rental->harga_rental + $totalFine;

        return compact('lateDays', 'finePerDay', 'totalFine', 'grandTotal');
    }
}
