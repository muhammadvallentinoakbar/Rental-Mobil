<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CarController extends Controller
{
    /**
     * Menampilkan daftar seluruh mobil (untuk DataTables).
     */
    public function index(): View
    {
        $cars = Car::latest()->get();

        return view('admin.cars.index', compact('cars'));
    }

    /**
     * Menampilkan form tambah mobil.
     */
    public function create(): View
    {
        return view('admin.cars.create');
    }

    /**
     * Menyimpan mobil baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCar($request);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('cars', 'public');
        }

        Car::create($validated);

        return redirect()
            ->route('admin.mobil.index')
            ->with('success', 'Mobil berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail satu mobil.
     * Route parameter dinamai $mobil karena resource route memakai nama 'mobil'.
     */
    public function show(Car $mobil): View
    {
        return view('admin.cars.show', ['car' => $mobil]);
    }

    /**
     * Menampilkan form edit mobil.
     */
    public function edit(Car $mobil): View
    {
        return view('admin.cars.edit', ['car' => $mobil]);
    }

    /**
     * Memperbarui data mobil, termasuk ganti foto jika ada upload baru.
     */
    public function update(Request $request, Car $mobil): RedirectResponse
    {
        $validated = $this->validateCar($request, $mobil->id);

        if ($request->hasFile('photo')) {
            if ($mobil->photo) {
                Storage::disk('public')->delete($mobil->photo);
            }
            $validated['photo'] = $request->file('photo')->store('cars', 'public');
        }

        $mobil->update($validated);

        return redirect()
            ->route('admin.mobil.index')
            ->with('success', 'Data mobil berhasil diperbarui.');
    }

    /**
     * Menghapus mobil beserta foto terkait.
     */
    public function destroy(Car $mobil): RedirectResponse
    {
        if ($mobil->photo) {
            Storage::disk('public')->delete($mobil->photo);
        }

        $mobil->delete();

        return redirect()
            ->route('admin.mobil.index')
            ->with('success', 'Mobil berhasil dihapus.');
    }

    /**
     * Aturan validasi form mobil, dipakai untuk store & update.
     */
    private function validateCar(Request $request, ?int $carId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['required', 'string', 'max:255'],
            'year' => ['required', 'integer', 'min:1990', 'max:' . (date('Y') + 1)],
            'license_plate' => ['required', 'string', 'max:20', 'unique:cars,license_plate,' . $carId],
            'transmission' => ['required', 'in:manual,automatic'],
            'type' => ['nullable', 'in:SUV,MPV,Sedan,Pickup'],
            'fuel_type' => ['required', 'in:bensin,diesel,electric,hybrid'],
            'capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'price_per_day' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:tersedia,disewa,maintenance'],
            'description' => ['nullable', 'string'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);
    }
}