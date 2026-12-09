<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
   /**
 * Pemilik melihat seluruh pengaduan dari Penyewa.
 */
  
public function ownerIndex()
{
    $ownerComplaints = Complaint::whereHas('room.property', function ($query) {
        $query->where('user_id', auth()->id());
    });

    $activeToHandle = (clone $ownerComplaints)
    ->where('status', '!=', 'selesai')
    ->count();

    $stats = [
        'total' => (clone $ownerComplaints)->count(),
        'proses' => (clone $ownerComplaints)->where('status', 'proses')->count(),
        'mencari_teknisi' => (clone $ownerComplaints)->where('status', 'mencari teknisi')->count(),
        'selesai' => (clone $ownerComplaints)->where('status', 'selesai')->count(),
    ];

    $complaints = (clone $ownerComplaints)
        ->with([
            'tenant.user',
            'room.property',
        ])
        ->latest()
        ->paginate(10);

   return view('complaints.owner', compact(
    'complaints',
    'stats',
    'activeToHandle'
));
}

/**
 * Pemilik memperbarui status pengaduan.
 */
public function ownerUpdate(Request $request, Complaint $complaint)
{
    // Pastikan pengaduan milik Pemilik yang sedang login
    $this->authorizeOwnerComplaint($complaint);

    $data = $request->validate([
        'status' => 'required|in:proses,mencari teknisi,selesai',
    ]);

    $complaint->update([
        'status' => $data['status'],
    ]);

    return back()->with(
        'success',
        'Status pengaduan berhasil diperbarui.'
    );
}

   /**
 * Admin memantau seluruh pengaduan dari Penyewa.
 */
public function adminIndex()
{
    $adminComplaints = Complaint::query();

    $stats = [
        'total' => (clone $adminComplaints)->count(),

        'proses' => (clone $adminComplaints)
            ->where('status', 'proses')
            ->count(),

        'mencari_teknisi' => (clone $adminComplaints)
            ->where('status', 'mencari teknisi')
            ->count(),

        'selesai' => (clone $adminComplaints)
            ->where('status', 'selesai')
            ->count(),
    ];

    $complaints = Complaint::with([
        'tenant',
        'room.property.user',
    ])->latest()->paginate(15);

    return view('complaints.admin', compact(
        'complaints',
        'stats'
    ));
}

  /**
 * Memastikan pengaduan memang milik properti Pemilik yang login.
 */
   private function authorizeOwnerComplaint(Complaint $complaint): void
{
    $belongsToOwner = Complaint::whereKey($complaint->id)
        ->whereHas('room.property', function ($query) {
            $query->where('user_id', auth()->id());
        })
        ->exists();

    abort_unless($belongsToOwner, 403);
}
}
