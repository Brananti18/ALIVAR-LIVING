<?php

namespace App\Http\Controllers;

use App\Models\Technician;
use Illuminate\Http\Request;

class TechnicianController extends Controller
{
    /**
     * Menampilkan daftar teknisi milik Pemilik yang login.
     */
    public function index()
    {
        $ownerId = auth()->id();

        $query = Technician::where('owner_id', $ownerId);

        $technicians = (clone $query)
            ->latest()
            ->paginate(10);

        $totalTechniciansCount = (clone $query)->count();

        $availableTechniciansCount = (clone $query)
            ->where('availability', 'available')
            ->count();

        $unavailableTechniciansCount = (clone $query)
            ->where('availability', 'unavailable')
            ->count();

        $activeTechniciansCount = (clone $query)
            ->where('is_active', true)
            ->count();

        return view('owner.technicians.index', compact(
            'technicians',
            'totalTechniciansCount',
            'availableTechniciansCount',
            'unavailableTechniciansCount',
            'activeTechniciansCount'
        ));
    }

    /**
     * Menambahkan teknisi baru milik Pemilik.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'specialization' => 'required|string|max:255',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
            'availability' => 'required|in:available,unavailable',
        ]);

        $data['owner_id'] = auth()->id();
        $data['is_active'] = true;

        Technician::create($data);

        return back()->with(
            'success',
            'Teknisi berhasil ditambahkan.'
        );
    }

    /**
     * Memperbarui teknisi milik Pemilik.
     */
    public function update(Request $request, Technician $technician)
    {
        // Pastikan teknisi benar-benar milik Pemilik yang login.
        $technician = Technician::where('owner_id', auth()->id())
            ->findOrFail($technician->id);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'specialization' => 'required|string|max:255',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
            'availability' => 'required|in:available,unavailable',
            'is_active' => 'required|boolean',
        ]);

        $technician->update($data);

        return back()->with(
            'success',
            'Data teknisi berhasil diperbarui.'
        );
    }

    /**
     * Menghapus teknisi milik Pemilik.
     */
    public function destroy(Technician $technician)
    {
        // Pastikan teknisi benar-benar milik Pemilik yang login.
        $technician = Technician::where('owner_id', auth()->id())
            ->findOrFail($technician->id);

        if ($technician->complaints()->exists()) {
            return back()->with(
                'error',
                'Teknisi sudah memiliki riwayat penugasan sehingga tidak dapat dihapus.'
            );
        }

        $technician->delete();

        return back()->with(
            'success',
            'Teknisi berhasil dihapus.'
        );
    }
}
