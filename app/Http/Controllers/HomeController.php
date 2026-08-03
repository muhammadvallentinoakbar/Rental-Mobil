<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan landing page dengan daftar mobil terbaru yang tersedia.
     */
    public function index(): View
    {
        $latestCars = Car::available()
            ->latest()
            ->take(6)
            ->get();

        return view('welcome', compact('latestCars'));
    }
}
