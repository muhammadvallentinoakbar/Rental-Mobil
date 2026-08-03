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
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class RentalController extends Controller
{
    /**
     * Label status yang dipakai untuk judul & isi notifikasi email/WhatsApp.
     */
    private const STATUS_LABELS = [
        'menunggu'      => 'Menunggu Konfirmasi',
        'diproses'      => 'Booking Diproses',
        'sedang_disewa' => 'Mobil Sedang Disewa',
        'selesai'       => 'Sewa Selesai',
        'dibatalkan'    => 'Booking Dibatalkan',
    ];

    /**
     * Menampilkan daftar seluruh transaksi beserta relasi mobil & penyewa.
     */
    public function index(): View
    {
        $rentals = Rental::with(['car', 'renter'])->latest()->get();

        return view('admin.rentals.index', compact('rentals'));
    }

    /**
     * Menampilkan form tambah transaksi manual oleh admin.
     */
    public function create(): View
    {
        $cars = Car::available()->get();
        $renters = Renter::orderBy('name')->get();

        return view('admin.rentals.create', compact('cars', 'renters'));
    }

    /**
     * Menyimpan transaksi baru, durasi & total harga dihitung otomatis dari harga mobil.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRental($request);
        $car = Car::findOrFail($validated['car_id']);

        $duration = Carbon::parse($validated['start_date'])
            ->diffInDays(Carbon::parse($validated['end_date']));

        $rental = Rental::create([
            ...$validated,
            'duration_days' => $duration,
            'price_per_day' => $car->price_per_day,
            'total_price' => $duration * $car->price_per_day,
        ]);

        $this->notifyRenter(
            $rental,
            'Booking Diterima',
            'Pemesanan Anda sudah kami terima dan sedang kami proses. Kami akan segera menghubungi Anda untuk langkah selanjutnya.'
        );

        return redirect()
            ->route('admin.transaksi.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit transaksi.
     * Route parameter dinamai $transaksi karena resource route memakai nama 'transaksi'.
     */
    public function edit(Rental $transaksi): View
    {
        $cars = Car::all();
        $renters = Renter::orderBy('name')->get();

        return view('admin.rentals.edit', ['rental' => $transaksi, 'cars' => $cars, 'renters' => $renters]);
    }

    /**
     * Memperbarui transaksi, termasuk perubahan status penyewaan.
     * Notifikasi hanya dikirim jika status benar-benar berubah (bukan setiap kali form disimpan).
     */
    public function update(Request $request, Rental $transaksi): RedirectResponse
    {
        $validated = $this->validateRental($request, $transaksi->id);
        $car = Car::findOrFail($validated['car_id']);

        $duration = Carbon::parse($validated['start_date'])
            ->diffInDays(Carbon::parse($validated['end_date']));

        $statusBerubah = $transaksi->status !== $validated['status'];

        $transaksi->update([
            ...$validated,
            'duration_days' => $duration,
            'price_per_day' => $car->price_per_day,
            'total_price' => $duration * $car->price_per_day,
        ]);

        if ($statusBerubah) {
            $label = self::STATUS_LABELS[$validated['status']] ?? ucfirst($validated['status']);

            $this->notifyRenter(
                $transaksi->fresh(),
                $label,
                "Status pemesanan Anda telah diperbarui menjadi \"{$label}\"."
            );
        }

        return redirect()
            ->route('admin.transaksi.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    /**
     * Menghapus transaksi.
     */
    public function destroy(Rental $transaksi): RedirectResponse
    {
        $transaksi->delete();

        return redirect()
            ->route('admin.transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }

    /**
     * Aturan validasi form transaksi.
     */
    private function validateRental(Request $request, ?int $rentalId = null): array
    {
        return $request->validate([
            'renter_id' => ['required', 'exists:renters,id'],
            'car_id' => ['required', 'exists:cars,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'status' => ['required', 'in:menunggu,diproses,sedang_disewa,selesai,dibatalkan'],
            'notes' => ['nullable', 'string'],
        ]);
    }

    public function verifyPayment(Rental $transaksi)
    {
        $transaksi->update([
            'payment_status' => 'lunas',
            'status' => 'diproses',
        ]);

        // Email (pakai Mailable yang sudah ada sebelumnya)
        try {
            Mail::to($transaksi->renter->email)->send(new PaymentVerified($transaksi));
        } catch (\Exception $e) {
            Log::error('Failed to send payment verification email: ' . $e->getMessage());
        }

        // WhatsApp
        WhatsAppService::send(
            $transaksi->renter->phone,
            "*Pembayaran Terverifikasi*\n\n"
            . "Halo, {$transaksi->renter->name}!\n"
            . "Pembayaran Anda sudah terverifikasi dan booking Anda sudah dikonfirmasi.\n\n"
            . "🚗 Mobil: {$transaksi->car->brand} {$transaksi->car->name}\n"
            . "📅 Periode: {$transaksi->start_date} s/d {$transaksi->end_date}\n\n"
            . "Terima kasih,\nTim DriveX"
        );

        return back()->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    public function rejectPayment(Rental $transaksi)
    {
        $transaksi->update([
            'payment_status' => 'ditolak',
            'status' => 'menunggu',
        ]);

        $this->notifyRenter(
            $transaksi->fresh(),
            'Pembayaran Ditolak',
            'Mohon maaf, bukti pembayaran Anda belum bisa kami verifikasi. Silakan unggah ulang bukti pembayaran yang valid atau hubungi admin kami untuk info lebih lanjut.'
        );

        return back()->with('success', 'Pembayaran ditolak.');
    }

    /**
     * Kirim notifikasi email + WhatsApp sekaligus ke penyewa terkait sebuah rental.
     * Kegagalan kirim tidak menghentikan alur utama (hanya dicatat di log).
     */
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

        WhatsAppService::send(
            $rental->renter->phone,
            "*{$title}*\n\n"
            . "Halo, {$rental->renter->name}!\n"
            . "{$body}\n\n"
            . "🚗 Mobil: {$rental->car->brand} {$rental->car->name}\n"
            . "📅 Periode: {$rental->start_date} s/d {$rental->end_date}\n\n"
            . "Terima kasih,\nTim DriveX"
        );
    }
}