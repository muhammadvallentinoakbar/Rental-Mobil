<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Rental;
use App\Models\Renter;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan ringkasan statistik untuk dashboard admin.
     */
    public function index(): View
    {
        $stats = [
            'total_cars'      => Car::count(),
            'available_cars'  => Car::available()->count(),
            'total_renters'   => Renter::count(),
            'active_rentals'  => Rental::where('status', 'sedang_disewa')->count(),
            'pending_rentals' => Rental::where('status', 'menunggu')->count(),
            'total_revenue'   => Rental::where('status', 'selesai')->sum('total_price'),
        ];

        $latestRentals = Rental::with(['car', 'renter'])
            ->latest()
            ->take(5)
            ->get();

        // ---- Data untuk Grafik ----

        // 1. Pendapatan 6 bulan terakhir
        $monthlyRevenueRaw = Rental::where('status', 'selesai')
            ->where('created_at', '>=', now()->subMonths(5)->startOfMonth())
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, SUM(total_price) as total")
            ->groupBy('ym')
            ->pluck('total', 'ym');

        $revenueChart = collect(range(5, 0))->mapWithKeys(function ($i) use ($monthlyRevenueRaw) {
            $date = now()->subMonths($i);
            return [
                $date->translatedFormat('M Y') => (int) $monthlyRevenueRaw->get($date->format('Y-m'), 0),
            ];
        });

        // 2. Distribusi status transaksi
        $statusLabels = [
            'menunggu' => 'Menunggu',
            'diproses' => 'Diproses',
            'sedang_disewa' => 'Sedang Disewa',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];
        $statusCountsRaw = Rental::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusChart = collect($statusLabels)->mapWithKeys(function ($label, $key) use ($statusCountsRaw) {
            return [$label => (int) $statusCountsRaw->get($key, 0)];
        })->filter();

        // 3. Mobil terpopuler (5 besar berdasarkan jumlah transaksi)
        $popularCars = Rental::with('car')
            ->selectRaw('car_id, COUNT(*) as total_rentals')
            ->groupBy('car_id')
            ->orderByDesc('total_rentals')
            ->take(5)
            ->get()
            ->map(fn ($r) => [
                'name' => $r->car ? "{$r->car->brand} {$r->car->name}" : 'Tidak diketahui',
                'total' => $r->total_rentals,
            ]);

        // 4. Aktivitas terbaru (gabungan beberapa event, diurutkan berdasarkan waktu)
        $recentActivities = collect();

        Rental::with(['car', 'renter'])->latest()->take(5)->get()->each(function ($r) use (&$recentActivities) {
            $recentActivities->push([
                'icon'  => 'bi-key-fill',
                'color' => 'orange',
                'text'  => ($r->renter->name ?? 'Penyewa') . ' menyewa ' . ($r->car->name ?? 'mobil'),
                'time'  => $r->created_at,
            ]);
        });

        Rental::with(['car', 'renter'])
            ->where('status', 'selesai')
            ->latest('updated_at')
            ->take(5)
            ->get()
            ->each(function ($r) use (&$recentActivities) {
                $recentActivities->push([
                    'icon'  => 'bi-arrow-return-left',
                    'color' => 'green',
                    'text'  => ($r->renter->name ?? 'Penyewa') . ' mengembalikan ' . ($r->car->name ?? 'mobil'),
                    'time'  => $r->updated_at,
                ]);
            });

        Car::latest()->take(5)->get()->each(function ($c) use (&$recentActivities) {
            $recentActivities->push([
                'icon'  => 'bi-car-front-fill',
                'color' => 'blue',
                'text'  => 'Mobil ' . $c->name . ' ditambahkan',
                'time'  => $c->created_at,
            ]);
        });

        Renter::latest()->take(5)->get()->each(function ($p) use (&$recentActivities) {
            $recentActivities->push([
                'icon'  => 'bi-person-plus-fill',
                'color' => 'navy',
                'text'  => 'Penyewa baru ' . $p->name . ' dibuat',
                'time'  => $p->created_at,
            ]);
        });

        $recentActivities = $recentActivities->sortByDesc('time')->take(6)->values();

        return view('admin.dashboard', compact(
            'stats',
            'latestRentals',
            'revenueChart',
            'statusChart',
            'popularCars',
            'recentActivities'
        ));
    }
}