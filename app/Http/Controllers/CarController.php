<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CarController extends Controller
{
    /**
     * Menampilkan seluruh mobil dengan filter pencarian & transmisi sederhana.
     */
    public function index(Request $request): View
{
    $cars = Car::query()
        ->when($request->search, function ($q) use ($request) {
            $q->where('name', 'like', "%{$request->search}%")
              ->orWhere('brand', 'like', "%{$request->search}%");
        })
        ->when($request->transmission, fn ($q) => $q->where('transmission', $request->transmission))
        ->when($request->brand, fn ($q) => $q->where('brand', $request->brand))
        ->when($request->year, fn ($q) => $q->where('year', $request->year))
        ->when($request->capacity, fn ($q) => $q->where('capacity', $request->capacity))
        ->when($request->status, fn ($q) => $q->where('status', $request->status))
        ->when($request->type, fn ($q) => $q->where('type', $request->type))
        ->when($request->min_price, fn ($q) => $q->where('price_per_day', '>=', $request->min_price))
        ->when($request->max_price, fn ($q) => $q->where('price_per_day', '<=', $request->max_price))
        ->latest()
        ->paginate(9)
        ->withQueryString();

    $brands     = Car::select('brand')->distinct()->orderBy('brand')->pluck('brand');
    $years      = Car::select('year')->distinct()->orderByDesc('year')->pluck('year');
    $capacities = Car::select('capacity')->distinct()->orderBy('capacity')->pluck('capacity');

    return view('cars.index', compact('cars', 'brands', 'years', 'capacities'));
}

    /**
     * Menampilkan detail satu mobil.
     */
    public function show(Car $car): View
    {
        return view('cars.show', compact('car'));
    }
}
