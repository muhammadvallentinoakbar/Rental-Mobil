<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Rental;
use App\Models\Renter;
use App\Mail\PaymentVerified;
use App\Mail\RentalNotification;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class RentalController extends Controller
{
    /**
     * Status yang dipakai untuk judul & isi notifikasi email/WhatsApp.
     */
    private const STATUS_LABELS = [
        'menunggu'      => 'Menunggu Konfirmasi',
        'diproses'      => 'Booking Diproses',
        'sedang_disewa' => 'Mobil Sedang Disewa',
        'selesai'       => 'Sewa Selesai',
        'dibatalkan'    => 'Booking Dibatalkan',
    ];

    /** Pilihan durasi sewa per jam untuk form admin */
    private const HOURLY_DURATIONS = [1, 2, 3, 4, 5, 6, 8, 10, 12];

    // ═══════════════════════════════════════════════════════════════
    // INDEX
    // ═══════════════════════════════════════════════════════════════

    /**
     * Menampilkan daftar seluruh transaksi beserta relasi mobil & penyewa.
     * Mendukung filter jenis_sewa (jam/hari).
     */
    public function index(Request $request): View
    {
        $query = Rental::with(['car', 'renter'])->latest();

        // Filter jenis sewa
        if ($request->filled('rental_type')) {
            if ($request->rental_type === 'jam') {
                $query->where('rental_type', 'jam');
            } elseif ($request->rental_type === 'hari') {
                $query->where(function ($q) {
                    $q->where('rental_type', 'hari')->orWhereNull('rental_type');
                });
            }
        }

        $rentals = $query->get();

        // Statistik untuk tampilan
        $stats = [
            'total'        => $rentals->count(),
            'per_jam'      => $rentals->where('rental_type', 'jam')->count(),
            'per_hari'     => $rentals->filter(fn($r) => $r->rental_type !== 'jam')->count(),
            'pendapatan_jam'  => $rentals->where('rental_type', 'jam')->where('payment_status', 'lunas')->sum('total_price'),
            'pendapatan_hari' => $rentals->filter(fn($r) => $r->rental_type !== 'jam')->where('payment_status', 'lunas')->sum('total_price'),
        ];

        return view('admin.rentals.index', compact('rentals', 'stats'));
    }

    // ═══════════════════════════════════════════════════════════════
    // CREATE
    // ═══════════════════════════════════════════════════════════════

    /**
     * Menampilkan form tambah transaksi manual oleh admin.
     */
    public function create(): View
    {
        $cars    = Car::available()->get();
        $renters = Renter::orderBy('name')->get();

        return view('admin.rentals.create', compact('cars', 'renters'));
    }

    // ═══════════════════════════════════════════════════════════════
    // STORE
    // ═══════════════════════════════════════════════════════════════

    /**
     * Menyimpan transaksi baru yang dibuat oleh admin.
     * Mendukung kedua jenis sewa.
     */
    public function store(Request $request): RedirectResponse
    {
        $rentalType = $request->input('rental_type', 'hari');

        if ($rentalType === 'jam') {
            return $this->storeHourlyAdmin($request);
        }

        return $this->storeDailyAdmin($request);
    }

    private function storeDailyAdmin(Request $request): RedirectResponse
    {
        $validated = $this->validateDailyRental($request);
        $car = Car::findOrFail($validated['car_id']);

        $duration = Carbon::parse($validated['start_date'])
            ->diffInDays(Carbon::parse($validated['end_date']));

        $rental = DB::transaction(function () use ($validated, $car, $duration) {
            return Rental::create([
                ...$validated,
                'rental_type'    => 'hari',
                'duration_days'  => $duration,
                'price_per_day'  => $car->price_per_day,
                'total_price'    => $duration * $car->price_per_day,
                'invoice_number' => 'INV-' . date('Ymd') . '-' . str_pad(Rental::count() + 1, 4, '0', STR_PAD_LEFT),
                'payment_status' => 'belum_bayar',
            ]);
        });

        $this->notifyRenter($rental, 'Booking Diterima',
            'Pemesanan Anda sudah kami terima dan sedang kami proses. Kami akan segera menghubungi Anda untuk langkah selanjutnya.');

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    private function storeHourlyAdmin(Request $request): RedirectResponse
    {
        $validated = $this->validateHourlyRental($request);
        $car = Car::findOrFail($validated['car_id']);

        if (!$car->supportsHourlyRental()) {
            return back()->withErrors(['car_id' => 'Mobil ini belum memiliki harga per jam.'])->withInput();
        }

        $startDatetime = Carbon::parse($validated['rental_date'] . ' ' . $validated['start_time']);
        $endDatetime   = $startDatetime->copy()->addHours((int) $validated['duration_hours']);
        $totalPrice    = $validated['duration_hours'] * $car->price_per_hour;

        $rental = DB::transaction(function () use ($validated, $car, $startDatetime, $endDatetime, $totalPrice) {
            return Rental::create([
                'renter_id'      => $validated['renter_id'],
                'car_id'         => $validated['car_id'],
                'rental_type'    => 'jam',
                'start_date'     => $startDatetime->toDateString(),
                'end_date'       => $endDatetime->toDateString(),
                'start_datetime' => $startDatetime,
                'end_datetime'   => $endDatetime,
                'start_time'     => $validated['start_time'],
                'duration_hours' => $validated['duration_hours'],
                'duration_days'  => 0,
                'price_per_day'  => 0,
                'price_per_hour' => $car->price_per_hour,
                'total_price'    => $totalPrice,
                'status'         => $validated['status'] ?? 'menunggu',
                'notes'          => $validated['notes'] ?? null,
                'invoice_number' => 'INV-' . date('Ymd') . '-' . str_pad(Rental::count() + 1, 4, '0', STR_PAD_LEFT),
                'payment_status' => 'belum_bayar',
            ]);
        });

        $this->notifyRenter($rental, 'Booking Per Jam Diterima',
            'Pemesanan sewa per jam Anda sudah kami terima dan sedang kami proses.');

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Transaksi per jam berhasil ditambahkan.');
    }

    // ═══════════════════════════════════════════════════════════════
    // EDIT / UPDATE
    // ═══════════════════════════════════════════════════════════════

    /**
     * Menampilkan form edit transaksi.
     */
    public function edit(Rental $transaksi): View
    {
        $cars    = Car::all();
        $renters = Renter::orderBy('name')->get();

        return view('admin.rentals.edit', [
            'rental'  => $transaksi,
            'cars'    => $cars,
            'renters' => $renters,
        ]);
    }

    /**
     * Memperbarui transaksi.
     */
    public function update(Request $request, Rental $transaksi): RedirectResponse
    {
        $rentalType = $transaksi->rental_type ?? 'hari';  // jangan ubah jenis sewa saat edit

        if ($rentalType === 'jam') {
            return $this->updateHourlyAdmin($request, $transaksi);
        }

        return $this->updateDailyAdmin($request, $transaksi);
    }

    private function updateDailyAdmin(Request $request, Rental $transaksi): RedirectResponse
    {
        $validated = $this->validateDailyRental($request, $transaksi->id);
        $car = Car::findOrFail($validated['car_id']);

        $duration = Carbon::parse($validated['start_date'])
            ->diffInDays(Carbon::parse($validated['end_date']));

        $statusBerubah = $transaksi->status !== $validated['status'];

        $transaksi->update([
            ...$validated,
            'rental_type'   => 'hari',
            'duration_days' => $duration,
            'price_per_day' => $car->price_per_day,
            'total_price'   => $duration * $car->price_per_day,
        ]);

        if ($statusBerubah) {
            $label = self::STATUS_LABELS[$validated['status']] ?? ucfirst($validated['status']);
            $this->notifyRenter(
                $transaksi->fresh(),
                $label,
                "Status pemesanan Anda telah diperbarui menjadi \"{$label}\"."
            );
        }

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    private function updateHourlyAdmin(Request $request, Rental $transaksi): RedirectResponse
    {
        // Untuk transaksi per jam, admin hanya bisa mengubah status dan catatan
        $validated = $request->validate([
            'status' => ['required', 'in:menunggu,diproses,sedang_disewa,selesai,dibatalkan'],
            'notes'  => ['nullable', 'string'],
        ]);

        $statusBerubah = $transaksi->status !== $validated['status'];

        $transaksi->update($validated);

        if ($statusBerubah) {
            $label = self::STATUS_LABELS[$validated['status']] ?? ucfirst($validated['status']);
            $this->notifyRenter(
                $transaksi->fresh(),
                $label,
                "Status pemesanan per jam Anda telah diperbarui menjadi \"{$label}\"."
            );
        }

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Status transaksi per jam berhasil diperbarui.');
    }

    // ═══════════════════════════════════════════════════════════════
    // DESTROY
    // ═══════════════════════════════════════════════════════════════

    public function destroy(Rental $transaksi): RedirectResponse
    {
        $transaksi->delete();

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    // ═══════════════════════════════════════════════════════════════
    // PAYMENT ACTIONS
    // ═══════════════════════════════════════════════════════════════

    public function verifyPayment(Rental $transaksi)
    {
        $transaksi->update([
            'payment_status' => 'lunas',
            'status'         => 'diproses',
        ]);

        try {
            Mail::to($transaksi->renter->email)->send(new PaymentVerified($transaksi));
        } catch (\Exception $e) {
            Log::error('Failed to send payment verification email: ' . $e->getMessage());
        }

        WhatsAppService::send(
            $transaksi->renter->phone,
            "*Pembayaran Terverifikasi*\n\n"
            . "Halo, {$transaksi->renter->name}!\n"
            . "Pembayaran Anda sudah terverifikasi dan booking Anda sudah dikonfirmasi.\n\n"
            . "🚗 Mobil: {$transaksi->car->brand} {$transaksi->car->name}\n"
            . ($transaksi->isPerJam()
                ? "⏰ Waktu: {$transaksi->start_datetime?->format('d/m/Y H:i')} s/d {$transaksi->end_datetime?->format('H:i')} ({$transaksi->duration_hours} Jam)\n"
                : "📅 Periode: {$transaksi->start_date} s/d {$transaksi->end_date}\n")
            . "\nTerima kasih,\nTim DriveX"
        );

        return back()->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function rejectPayment(Rental $transaksi)
    {
        $transaksi->update([
            'payment_status' => 'ditolak',
            'status'         => 'menunggu',
        ]);

        $this->notifyRenter(
            $transaksi->fresh(),
            'Pembayaran Ditolak',
            'Mohon maaf, bukti pembayaran Anda belum bisa kami verifikasi. Silakan unggah ulang bukti pembayaran yang valid atau hubungi admin kami untuk info lebih lanjut.'
        );

        return back()->with('success', 'Pembayaran ditolak.');
    }

    // ═══════════════════════════════════════════════════════════════
    // VALIDASI
    // ═══════════════════════════════════════════════════════════════

    private function validateDailyRental(Request $request, ?int $rentalId = null): array
    {
        return $request->validate([
            'renter_id'  => ['required', 'exists:renters,id'],
            'car_id'     => ['required', 'exists:cars,id'],
            'start_date' => ['required', 'date'],
            'end_date'   => ['required', 'date', 'after:start_date'],
            'status'     => ['required', 'in:menunggu,diproses,sedang_disewa,selesai,dibatalkan'],
            'notes'      => ['nullable', 'string'],
        ]);
    }

    private function validateHourlyRental(Request $request): array
    {
        return $request->validate([
            'renter_id'      => ['required', 'exists:renters,id'],
            'car_id'         => ['required', 'exists:cars,id'],
            'rental_date'    => ['required', 'date'],
            'start_time'     => ['required', 'regex:/^\d{2}:\d{2}$/'],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:24'],
            'status'         => ['required', 'in:menunggu,diproses,sedang_disewa,selesai,dibatalkan'],
            'notes'          => ['nullable', 'string'],
        ]);
    }

    // ═══════════════════════════════════════════════════════════════
    // NOTIFIKASI
    // ═══════════════════════════════════════════════════════════════

    private function notifyRenter(Rental $rental, string $title, string $body): void
    {
        if (!$rental->renter) {
            return;
        }

        try {
            Mail::to($rental->renter->email)->send(new RentalNotification($rental, $title, $body));
        } catch (\Exception $e) {
            Log::error("Failed to send '{$title}' email: " . $e->getMessage());
        }

        $periodInfo = $rental->isPerJam()
            ? "⏰ Waktu: {$rental->start_datetime?->format('d/m/Y H:i')} s/d {$rental->end_datetime?->format('H:i')} ({$rental->duration_hours} Jam)"
            : "📅 Periode: {$rental->start_date} s/d {$rental->end_date}";

        WhatsAppService::send(
            $rental->renter->phone,
            "*{$title}*\n\n"
            . "Halo, {$rental->renter->name}!\n"
            . "{$body}\n\n"
            . "🚗 Mobil: {$rental->car->brand} {$rental->car->name}\n"
            . "{$periodInfo}\n\n"
            . "Terima kasih,\nTim DriveX"
        );
    }
}