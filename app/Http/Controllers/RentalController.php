<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Rental;
use App\Models\Renter;
use App\Mail\RentalCreated;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class RentalController extends Controller
{
    /**
     * Minimum durasi sewa per jam (dalam jam).
     * Ubah nilai ini jika aturan bisnis berubah.
     */
    const MIN_DURATION_HOURS = 3;

    /**
     * Pilihan durasi sewa per jam yang tersedia di form.
     */
    const AVAILABLE_DURATIONS = [3, 4, 5, 6, 8, 10, 12];

    /**
     * Status rental yang dianggap "aktif" dan memblokir kendaraan.
     */
    const BLOCKING_STATUSES = [
    'diproses',
    'sedang_disewa',
];
    // ═══════════════════════════════════════════════════════════════
    // FORM TAMPILAN
    // ═══════════════════════════════════════════════════════════════

    /**
     * Menampilkan form penyewaan untuk mobil tertentu.
     * Menerima query param ?rental_type=jam|hari dari halaman search.
     */
    public function create(Car $car, Request $request): View
    {
        $rentalType = in_array($request->query('rental_type'), ['jam', 'hari'])
            ? $request->query('rental_type')
            : 'hari';

        return view('rentals.create', compact('car', 'rentalType'));
    }

    // ═══════════════════════════════════════════════════════════════
    // STORE BOOKING
    // ═══════════════════════════════════════════════════════════════

    /**
     * Menyimpan penyewaan baru dari pelanggan.
     * Mendukung sewa per-hari (lama) dan sewa per-jam (baru).
     *
     * KEAMANAN: Harga selalu dihitung ulang di backend dari data mobil.
     * Tidak pernah mengambil harga dari request user.
     */
    public function store(Request $request): RedirectResponse
    {
        $rentalType = $request->input('rental_type', 'hari');

        if ($rentalType === 'jam') {
            return $this->storeHourly($request);
        }

        return $this->storeDaily($request);
    }

    // ═══════════════════════════════════════════════════════════════
    // SEWA PER HARI (logika asli, dipertahankan)
    // ═══════════════════════════════════════════════════════════════

    private function storeDaily(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'car_id'     => ['required', 'exists:cars,id'],
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'max:255'],
            'phone'      => ['required', 'string', 'max:20'],
            'address'    => ['required', 'string'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date'   => ['required', 'date', 'after:start_date'],
            'notes'      => ['nullable', 'string'],
    ]);

        $car = Car::findOrFail($validated['car_id']);

        $startDate = Carbon::parse($validated['start_date']);
        $endDate   = Carbon::parse($validated['end_date']);

        // Cek ketersediaan per hari
        $this->assertDailyAvailability($car->id, $startDate, $endDate);

        $durationDays = $startDate->diffInDays($endDate);
        $totalPrice   = $durationDays * $car->price_per_day;  // dihitung dari DB, bukan input

        $rental = DB::transaction(function () use ($validated, $car, $startDate, $endDate, $durationDays, $totalPrice) {
            $renter = Renter::firstOrCreate(
                ['email' => $validated['email']],
                [
                    'name'          => $validated['name'],
                    'phone'         => $validated['phone'],
                    'address'       => $validated['address'],
                    'registered_at' => now(),
                ]
            );

            return Rental::create([
                'renter_id'      => $renter->id,
                'car_id'         => $car->id,
                'rental_type'    => 'hari',
                'start_date'     => $startDate,
                'end_date'       => $endDate,
                'duration_days'  => $durationDays,
                'price_per_day'  => $car->price_per_day,
                'total_price'    => $totalPrice,
                'status'         => 'menunggu',
                'notes'          => $validated['notes'] ?? null,
                'invoice_number' => $this->generateInvoiceNumber(),
                'payment_status' => 'belum_bayar',
            ]);
        });

        try {
            Mail::to($rental->renter->email)->send(new RentalCreated($rental));
        } catch (\Exception $e) {
            Log::error('Failed to send rental confirmation email: ' . $e->getMessage());
        }

        return redirect()->route('public.payment', $rental);
    }

    // ═══════════════════════════════════════════════════════════════
    // SEWA PER JAM (baru)
    // ═══════════════════════════════════════════════════════════════

    private function storeHourly(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'car_id'         => ['required', 'exists:cars,id'],
            'name'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'email', 'max:255'],
            'phone'          => ['required', 'string', 'max:20'],
            'address'        => ['required', 'string'],
            'rental_date'    => ['required', 'date', 'after_or_equal:today'],
            'start_time'     => ['required', 'regex:/^\d{2}:\d{2}$/'],
            'duration_hours' => ['required', 'integer', 'min:' . self::MIN_DURATION_HOURS, 'in:' . implode(',', self::AVAILABLE_DURATIONS)],
            'notes'          => ['nullable', 'string'],
        ], [
            'duration_hours.min' => 'Minimum durasi sewa adalah ' . self::MIN_DURATION_HOURS . ' jam.',
            'duration_hours.in'  => 'Durasi sewa tidak valid. Pilih dari opsi yang tersedia.',
            'start_time.regex'   => 'Format jam mulai tidak valid.',
        ]);

        $car = Car::findOrFail($validated['car_id']);

        // Pastikan mobil mendukung sewa per jam
        if (!$car->supportsHourlyRental()) {
            return back()->withErrors(['car_id' => 'Mobil ini belum mendukung sewa per jam. Silakan hubungi admin.'])->withInput();
        }

        // Bangun datetime mulai dan selesai
        $startDatetime = Carbon::parse($validated['rental_date'] . ' ' . $validated['start_time']);
        $endDatetime   = $startDatetime->copy()->addHours((int) $validated['duration_hours']);

        // Validasi: waktu mulai tidak boleh di masa lalu (toleransi 30 menit)
        if ($startDatetime->lt(now()->subMinutes(30))) {
            return back()->withErrors(['start_time' => 'Waktu mulai tidak boleh di masa lalu.'])->withInput();
        }

        // Cek ketersediaan per jam (DATETIME overlap)
        $this->assertHourlyAvailability($car->id, $startDatetime, $endDatetime);

        // Hitung harga dari database — TIDAK dari input user (keamanan)
        $totalPrice = $validated['duration_hours'] * $car->price_per_hour;

        $rental = DB::transaction(function () use ($validated, $car, $startDatetime, $endDatetime, $totalPrice) {
            $renter = Renter::firstOrCreate(
                ['email' => $validated['email']],
                [
                    'name'          => $validated['name'],
                    'phone'         => $validated['phone'],
                    'address'       => $validated['address'],
                    'registered_at' => now(),
                ]
            );

            return Rental::create([
                'renter_id'      => $renter->id,
                'car_id'         => $car->id,
                'rental_type'    => 'jam',
                'start_date'     => $startDatetime->toDateString(),   // tanggal saja (untuk kompatibilitas)
                'end_date'       => $endDatetime->toDateString(),
                'start_datetime' => $startDatetime,
                'end_datetime'   => $endDatetime,
                'start_time'     => $validated['start_time'],
                'duration_hours' => $validated['duration_hours'],
                'duration_days'  => 0,                               // 0 untuk sewa per jam
                'price_per_day'  => 0,                               // 0 untuk sewa per jam
                'price_per_hour' => $car->price_per_hour,
                'total_price'    => $totalPrice,
                'status'         => 'menunggu',
                'notes'          => $validated['notes'] ?? null,
                'invoice_number' => $this->generateInvoiceNumber(),
                'payment_status' => 'belum_bayar',
            ]);
        });

        try {
            Mail::to($rental->renter->email)->send(new RentalCreated($rental));
        } catch (\Exception $e) {
            Log::error('Failed to send rental confirmation email: ' . $e->getMessage());
        }

        return redirect()->route('public.payment', $rental);
    }

    // ═══════════════════════════════════════════════════════════════
    // AVAILABILITY CHECKS
    // ═══════════════════════════════════════════════════════════════

    /**
     * Cek ketersediaan mobil untuk sewa per HARI.
     * Melempar ValidationException jika tidak tersedia.
     */
private function assertDailyAvailability(int $carId, Carbon $startDate, Carbon $endDate): void
{
    $conflict = Rental::where('car_id', $carId)
        ->whereIn('status', self::BLOCKING_STATUSES)
        ->where(function ($q) use ($startDate, $endDate) {

            // Booking per-hari / legacy
            $q->where(function ($q2) use ($startDate, $endDate) {
                $q2->where(function ($q3) {
                    $q3->where('rental_type', 'hari')
                       ->orWhereNull('rental_type');
                })
                ->where('start_date', '<', $endDate->toDateString())
                ->where('end_date', '>', $startDate->toDateString());
            })

            // Booking per-jam
            ->orWhere(function ($q2) use ($startDate, $endDate) {
                $q2->where('rental_type', 'jam')
                   ->where('start_date', '<', $endDate->toDateString())
                   ->where('end_date', '>', $startDate->toDateString());
            });
        })
        ->exists();

    if ($conflict) {
        abort(
            422,
            'Maaf, mobil tidak tersedia pada tanggal yang dipilih. Silakan pilih tanggal lain.'
        );
    }
}

    /**
     * Cek ketersediaan mobil untuk sewa per JAM (DATETIME overlap).
     * Melempar abort jika tidak tersedia.
     *
     * Aturan overlap:
     * existing_start < new_end AND existing_end > new_start
     */
    private function assertHourlyAvailability(int $carId, Carbon $startDatetime, Carbon $endDatetime): void
    {
        // Cek konflik dengan booking per-jam lain
        $conflictHourly = Rental::where('car_id', $carId)
            ->whereIn('status', self::BLOCKING_STATUSES)
            ->where('rental_type', 'jam')
            ->whereNotNull('start_datetime')
            ->whereNotNull('end_datetime')
            ->where('start_datetime', '<', $endDatetime)
            ->where('end_datetime', '>', $startDatetime)
            ->exists();

        if ($conflictHourly) {
            $startStr = $startDatetime->format('H:i');
            $endStr   = $endDatetime->format('H:i');
            $dateStr  = $startDatetime->translatedFormat('d F Y');
            abort(422, "Maaf, mobil tidak tersedia pada {$dateStr} pukul {$startStr} – {$endStr}. Silakan pilih waktu lain.");
        }

        // Cek konflik dengan booking per-hari (yang menggunakan tanggal yang sama)
        $targetDate = $startDatetime->toDateString();
        $conflictDaily = Rental::where('car_id', $carId)
            ->whereIn('status', self::BLOCKING_STATUSES)
            ->where(function ($q) {
                $q->where('rental_type', 'hari')->orWhereNull('rental_type');
            })
            ->where('start_date', '<=', $targetDate)
            ->where('end_date', '>', $targetDate)
            ->exists();

        if ($conflictDaily) {
            $dateStr = $startDatetime->translatedFormat('d F Y');
            abort(422, "Maaf, mobil sudah disewa secara harian pada {$dateStr}. Silakan pilih tanggal lain.");
        }
    }

    // ═══════════════════════════════════════════════════════════════
    // PAYMENT HANDLING (tidak berubah)
    // ═══════════════════════════════════════════════════════════════

    public function payment(Rental $rental): View
    {
        $rental->load('car', 'renter');
        return view('rentals.payment', compact('rental'));
    }

    public function paymentStore(Request $request, Rental $rental): RedirectResponse
    {
        $request->validate([
            'payment_method' => 'required',
            'payment_proof'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:102400',
        ]);

        $proof = $rental->payment_proof;

        if ($request->hasFile('payment_proof')) {
            if ($proof && Storage::disk('public')->exists($proof)) {
                Storage::disk('public')->delete($proof);
            }
            $proof = $request->file('payment_proof')->store('payments', 'public');
        }

        $rental->update([
            'payment_method' => $request->payment_method,
            'payment_status' => 'menunggu_verifikasi',
            'payment_proof'  => $proof,
            'paid_at'        => now(),
        ]);

        return redirect()
            ->route('public.home')
            ->with('success', 'Pembayaran berhasil dikirim. Silakan tunggu verifikasi admin.');
    }

    // ═══════════════════════════════════════════════════════════════
    // HELPERS
    // ═══════════════════════════════════════════════════════════════

    private function generateInvoiceNumber(): string
    {
        return 'INV-' . date('Ymd') . '-' . str_pad(Rental::count() + 1, 4, '0', STR_PAD_LEFT);
    }
}
