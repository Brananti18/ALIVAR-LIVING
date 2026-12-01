<?php

namespace App\Http\Controllers;

use App\Models\Property;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PropertyController extends Controller
{
    /**
     * Halaman properti milik Pemilik.
     * Pemilik hanya dapat melihat properti yang ditugaskan kepadanya.
     */
    public function index()
    {
        $properties = Property::where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->get();

        $totalProperties = $properties->count();
        $totalRooms = $properties->sum('total_rooms');
        $occupiedRooms = $properties->sum('occupied_rooms');
        $vacantRooms = max(0, $totalRooms - $occupiedRooms);

        return view('dashboard.pemilik', compact(
            'properties',
            'totalProperties',
            'totalRooms',
            'occupiedRooms',
            'vacantRooms'
        ));
    }

    /**
     * Halaman manajemen properti Admin.
     */
    public function adminIndex()
    {
        $properties = Property::with('user')
            ->orderByDesc('created_at')
            ->get();

        $owners = User::where('role', 'pemilik')
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        $totalProperties = $properties->count();
        $totalRooms = $properties->sum('total_rooms');
        $occupiedRooms = $properties->sum('occupied_rooms');
        $vacantRooms = max(0, $totalRooms - $occupiedRooms);

        return view('admin.properties.index', compact(
            'properties',
            'owners',
            'totalProperties',
            'totalRooms',
            'occupiedRooms',
            'vacantRooms'
        ));
    }

    /**
     * Validasi data properti.
     */
    private function validateProperty(Request $request): array
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where('role', 'pemilik'),
            ],
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:100'],
            'total_rooms' => ['required', 'integer', 'min:0'],
            'occupied_rooms' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'in:aktif,maintenance,nonaktif'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ], [
            'user_id.exists' => 'Akun yang dipilih bukan akun Pemilik yang valid.',
        ]);

        if ($validated['occupied_rooms'] > $validated['total_rooms']) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'occupied_rooms' => 'Jumlah kamar terisi tidak boleh melebihi total kamar.',
            ]);
        }

        return $validated;
    }

    /**
     * Admin menambahkan properti.
     */
    public function adminStore(Request $request)
    {
        $validated = $this->validateProperty($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('properties', 'public');
        }

        Property::create($validated);

        return redirect()
            ->route('admin.properties.index')
            ->with('success', 'Properti berhasil ditambahkan.');
    }

    /**
     * Admin memperbarui properti dan penanggung jawabnya.
     */
    public function adminUpdate(Request $request, Property $property)
    {
        $validated = $this->validateProperty($request);

        if ($request->hasFile('image')) {
            $oldImage = $property->image;

            $validated['image'] = $request->file('image')
                ->store('properties', 'public');

            if ($oldImage && str_starts_with($oldImage, 'properties/')) {
                Storage::disk('public')->delete($oldImage);
            }
        } else {
            unset($validated['image']);
        }

        $property->update($validated);

        return redirect()
            ->route('admin.properties.index')
            ->with('success', 'Data properti berhasil diperbarui.');
    }

    /**
     * Admin menghapus properti.
     * Properti yang masih memiliki kamar tidak dapat dihapus.
     */
    public function adminDestroy(Property $property)
    {
        if ($property->rooms()->exists()) {
            return redirect()
                ->route('admin.properties.index')
                ->with('error', 'Properti tidak dapat dihapus karena masih memiliki data kamar.');
        }

        if ($property->image && str_starts_with($property->image, 'properties/')) {
            Storage::disk('public')->delete($property->image);
        }

        $property->delete();

        return redirect()
            ->route('admin.properties.index')
            ->with('success', 'Properti berhasil dihapus.');
    }
}
