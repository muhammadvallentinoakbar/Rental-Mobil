<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Services\PengembalianService;
use App\Exports\RiwayatPengembalianExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class PengembalianController extends Controller
{
    public function __construct(protected PengembalianService $service) {}

    public function index(Request $request)
    {
        $rentals = Rental::with(['car', 'renter'])
            ->belumDikembalikan()
            ->latest('start_date')
            ->paginate(10);

        return view('pengembalian.index', compact('rentals'));
    }

    public function show(Rental $rental)
    {
        if ($rental->status === 'selesai') {
            return redirect()
                ->route('admin.pengembalian.index')
                ->with('error', 'Mobil sudah dikembalikan sebelumnya.');
        }

        $rental->load(['car', 'renter']);
        $simulasi = $this->service->simulasi($rental);

        return view('pengembalian.show', compact('rental', 'simulasi'));
    }

    public function detailRiwayat(Rental $rental)
    {
        $rental->load(['car', 'renter']);

        return view('pengembalian.detail', compact('rental'));
    }

    public function store(Request $request, Rental $rental)
    {
        if ($rental->status === 'selesai') {
            return back()->with('error', 'Mobil sudah dikembalikan sebelumnya.');
        }

        $validated = $request->validate([
            'actual_return_date' => 'required|date',
            'fine_per_day'       => 'required|numeric|min:0',
            'kondisi_kendaraan'  => 'required|in:baik,lecet,rusak_ringan,rusak_berat',
            'damage_fee'         => 'nullable|numeric|min:0',
            'catatan_admin'      => 'nullable|string|max:1000',
            'foto_kembali'       => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto_kembali')) {
            $validated['foto_kembali'] = $request->file('foto_kembali')
                ->store('pengembalian', 'public');
        }

        $this->service->proses($rental, $validated);

        return redirect()
            ->route('admin.pengembalian.riwayat')
            ->with('success', 'Mobil berhasil dikembalikan.');
    }

    public function riwayat(Request $request)
    {
        $rentals = Rental::with(['car', 'renter'])
            ->sudahSelesai()
            ->filter($request->only(['nama', 'mobil', 'tanggal', 'status']))
            ->latest('returned_at')
            ->paginate(10)
            ->withQueryString();

        return view('pengembalian.riwayat', compact('rentals'));
    }

    public function cetak(Rental $rental)
    {
        $rental->load(['car', 'renter']);
        $pdf = Pdf::loadView('pengembalian.cetak', compact('rental'))->setPaper('a4');

        return $pdf->stream('bukti-pengembalian-'.$rental->id.'.pdf');
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(
            new RiwayatPengembalianExport($request->all()),
            'riwayat-pengembalian.xlsx'
        );
    }

    public function perpanjang(Request $request, Rental $rental)
    {
        $request->validate(['tambahan_hari' => 'required|integer|min:1']);

        $rental->update([
            'end_date' => $rental->end_date->copy()->addDays($request->tambahan_hari),
            'extend_count'    => $rental->extend_count + 1,
        ]);

        return back()->with('success', 'Masa sewa berhasil diperpanjang.');
    }
}