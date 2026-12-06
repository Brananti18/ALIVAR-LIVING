<?php

namespace App\Http\Controllers;

use App\Models\Technician;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\TechnicianController;

class TechnicianController extends Controller
{
    public function index()
    {
        $technicians = Technician::latest()->paginate(10);

        return view('admin.technicians.index', compact('technicians'));
    }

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

        $data['is_active'] = true;

        Technician::create($data);

        return back()->with('success', 'Teknisi berhasil ditambahkan.');
    }

    public function update(Request $request, Technician $technician)
    {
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

        return back()->with('success', 'Data teknisi berhasil diperbarui.');
    }

    public function destroy(Technician $technician)
    {
        if ($technician->complaints()->exists()) {
            return back()->with(
                'error',
                'Teknisi sudah memiliki riwayat penugasan sehingga tidak dapat dihapus.'
            );
        }

        $technician->delete();

        return back()->with('success', 'Teknisi berhasil dihapus.');
    }
}
