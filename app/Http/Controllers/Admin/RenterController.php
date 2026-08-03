<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Renter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Car;
use App\Models\Rental;

class RenterController extends Controller
{
    /**
     * Menampilkan daftar seluruh penyewa.
     */
    public function index(): View
    {
        $renters = Renter::latest()->get();

        return view('admin.renters.index', compact('renters'));
    }

    /**
     * Menampilkan form tambah penyewa.
     */
    public function create(): View
    {
        return view('admin.renters.create');
    }

    /**
     * Menyimpan penyewa baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRenter($request);
        $validated['registered_at'] = now();

        Renter::create($validated);

        return redirect()
            ->route('admin.penyewa.index')
            ->with('success', 'Penyewa berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit penyewa.
     * Route parameter dinamai $penyewa karena resource route memakai nama 'penyewa'.
     */
    public function edit(Renter $penyewa): View
    {
        return view('admin.renters.edit', ['renter' => $penyewa]);
    }

    /**
     * Memperbarui data penyewa.
     */
    public function update(Request $request, Renter $penyewa): RedirectResponse
    {
        $validated = $this->validateRenter($request, $penyewa->id);
        $penyewa->update($validated);

        return redirect()
            ->route('admin.penyewa.index')
            ->with('success', 'Data penyewa berhasil diperbarui.');
    }

    /**
     * Menghapus penyewa.
     */
    public function destroy(Renter $penyewa): RedirectResponse
    {
        $penyewa->delete();

        return redirect()
            ->route('admin.penyewa.index')
            ->with('success', 'Penyewa berhasil dihapus.');
    }

    /**
     * Aturan validasi form penyewa.
     */
    private function validateRenter(Request $request, ?int $renterId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:renters,email,' . $renterId],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
        ]);
    }
}
