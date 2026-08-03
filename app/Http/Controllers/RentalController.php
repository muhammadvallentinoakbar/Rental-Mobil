<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Rental;
use App\Models\Renter;
use App\Mail\RentalCreated;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class RentalController extends Controller
{
    /**
     * Menampilkan form penyewaan untuk mobil tertentu.
     */
    public function create(Car $car): View
    {
        return view('rentals.create', compact('car'));
    }
 


    /**
     * Menyimpan penyewaan baru dari pelanggan.
     * Penyewa dicari/ditemukan berdasarkan email agar tidak duplikat.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'car_id' => ['required', 'exists:cars,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'notes' => ['nullable', 'string'],
        ]);

        $car = Car::findOrFail($validated['car_id']);

        $renter = Renter::firstOrCreate(
            ['email' => $validated['email']],
            [
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'registered_at' => now(),
            ]
        );

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = Carbon::parse($validated['end_date']);
        $durationDays = $startDate->diffInDays($endDate);

        $rental = Rental::create([
            'renter_id' => $renter->id,
            'car_id' => $car->id,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'duration_days' => $durationDays,
            'price_per_day' => $car->price_per_day,
            'total_price' => $durationDays * $car->price_per_day,
            'status' => 'menunggu',
            'notes' => $validated['notes'] ?? null,
            'invoice_number' => 'INV-' . date('Ymd') . '-' . str_pad(Rental::count()+1,4,'0',STR_PAD_LEFT),
            'payment_status' => 'belum_bayar',
        ]);

        // Send email confirmation
        try {
            Mail::to($rental->renter->email)->send(new RentalCreated($rental));
        } catch (\Exception $e) {
            // Log the error but don't interrupt the flow
            Log::error('Failed to send rental completion email: ' . $e->getMessage());
        }

        return redirect()->route('public.payment', $rental);
    }
    public function payment(Rental $rental)
{
    $rental->load('car', 'renter');

    return view('rentals.payment', compact('rental'));
}
public function paymentStore(Request $request, Rental $rental)
{
    $request->validate([
        'payment_method' => 'required',
        'payment_proof' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:102400',
    ]);

    $proof = $rental->payment_proof;

    if ($request->hasFile('payment_proof')) {

        if ($proof && Storage::disk('public')->exists($proof)) {
            Storage::disk('public')->delete($proof);
        }

        $proof = $request->file('payment_proof')
            ->store('payments', 'public');
    }

    $rental->update([
        'payment_method' => $request->payment_method,
        'payment_status' => 'menunggu_verifikasi',
        'payment_proof' => $proof,
        'paid_at' => now(),
    ]);

    return redirect()
        ->route('public.home')
        ->with('success', 'Pembayaran berhasil dikirim. Silakan tunggu verifikasi admin.');
}
}

