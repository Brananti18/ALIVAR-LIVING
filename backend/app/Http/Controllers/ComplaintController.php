<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Tenant;
use App\Models\Technician;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    /**
     * Daftar pengaduan yang sudah diteruskan Admin
     * dan menjadi tanggung jawab Owner.
     */
  
public function ownerIndex()
{
    $ownerComplaints = Complaint::whereNotNull('forwarded_at')
        ->whereHas('room.property', function ($query) {
            $query->where('user_id', auth()->id());
        });

    $stats = [
        'total' => (clone $ownerComplaints)->count(),
        'pending' => (clone $ownerComplaints)->where('status', 'pending')->count(),
        'processing' => (clone $ownerComplaints)->where('status', 'diproses')->count(),
        'waiting' => (clone $ownerComplaints)->where('status', 'menunggu_konfirmasi')->count(),
        'completed' => (clone $ownerComplaints)->where('status', 'selesai')->count(),
        'rejected' => (clone $ownerComplaints)->where('status', 'ditolak')->count(),
    ];

    $complaints = (clone $ownerComplaints)
        ->with([
            'tenant.user',
            'room.property',
            'technicians',
        ])
        ->latest()
        ->paginate(10);

    $technicians = Technician::where('is_active', true)
        ->where('availability', 'available')
        ->orderBy('name')
        ->get();

    return view('complaints.owner', compact(
        'complaints',
        'stats',
        'technicians'
    ));
}

/**
 * Owner memberikan balasan dan memperbarui status.
 */
public function ownerUpdate(Request $request, Complaint $complaint)
{
    // Pastikan pengaduan milik Pemilik yang sedang login
    $this->authorizeOwnerComplaint($complaint);

    // Cegah perubahan jika pengaduan sudah selesai
    if (
        $complaint->status === 'selesai' ||
        $complaint->tenant_confirmed_at !== null
    ) {
        return back()->with(
            'error',
            'Pengaduan sudah dikonfirmasi selesai oleh Penyewa dan tidak dapat diubah lagi.'
        );
    }

    $data = $request->validate([
        'owner_reply' => 'required|string|max:2000',
        'status' => 'required|in:diproses,menunggu_konfirmasi,ditolak',
        'rejection_reason' => 'nullable|required_if:status,ditolak|string|max:2000',
    ]);

    if ($data['status'] === 'ditolak' && empty($data['rejection_reason'])) {
        return back()->withErrors([
            'rejection_reason' => 'Alasan penolakan wajib diisi.',
        ])->withInput();
    }

    $complaint->update([
        'owner_reply' => $data['owner_reply'],
        'owner_replied_at' => now(),
        'status' => $data['status'],
        'rejection_reason' => $data['status'] === 'ditolak'
            ? $data['rejection_reason']
            : null,
    ]);

    return back()->with('success', 'Pengaduan berhasil diperbarui.');
}


/**
 * Owner menugaskan satu atau beberapa teknisi ke pengaduan.
 */
public function assignTechnicians(Request $request, Complaint $complaint)
{
    // Pastikan pengaduan milik Owner yang sedang login
    $this->authorizeOwnerComplaint($complaint);

    // Pengaduan yang sudah selesai atau ditolak tidak dapat diubah
    if (
        $complaint->status === 'selesai' ||
        $complaint->status === 'ditolak' ||
        $complaint->tenant_confirmed_at !== null
    ) {
        return back()->with(
            'error',
            'Pengaduan ini tidak dapat diberi penugasan teknisi.'
        );
    }

    $data = $request->validate([
        'technician_ids' => 'required|array|min:1',
        'technician_ids.*' => 'required|integer|distinct|exists:technicians,id',
        'technician_notes' => 'nullable|string|max:2000',
    ]);

    // Pastikan semua teknisi aktif dan tersedia
    $technicians = Technician::whereIn(
        'id',
        $data['technician_ids']
    )
        ->where('is_active', true)
        ->where('availability', 'available')
        ->get();

    if ($technicians->count() !== count($data['technician_ids'])) {
        return back()->with(
            'error',
            'Ada teknisi yang sudah tidak aktif atau tidak tersedia. Silakan periksa pilihan teknisi.'
        );
    }

    // Simpan penugasan teknisi pada tabel pivot
    $assignments = [];

    foreach ($technicians as $technician) {
        $assignments[$technician->id] = [
            'assigned_by' => auth()->id(),
            'status' => 'ditugaskan',
            'notes' => $data['technician_notes'] ?? null,
            'assigned_at' => now(),
        ];
    }

    $complaint->technicians()->sync($assignments);

    return back()->with(
        'success',
        'Teknisi berhasil ditugaskan pada pengaduan.'
    );
}


    /**
     * Admin melihat seluruh pengaduan dari penyewa.
     */
    public function adminIndex()
    {
        $complaints = Complaint::with([
            'tenant',
            'room.property.user',
        ])->latest()->paginate(15);

        return view('complaints.admin', compact('complaints'));
    }

    /**
     * Admin memberikan catatan dan meneruskan pengaduan ke Owner.
     */

public function adminForward(Request $request, Complaint $complaint)
{
    // Cegah pengaduan diteruskan lebih dari satu kali
    if ($complaint->forwarded_at) {
        return back()->with(
            'error',
            'Pengaduan ini sudah pernah diteruskan kepada Pemilik.'
        );
    }

    // Cegah pengaduan selesai atau ditolak diteruskan
    if (in_array($complaint->status, ['selesai', 'ditolak'], true)) {
        return back()->with(
            'error',
            'Pengaduan yang sudah selesai atau ditolak tidak dapat diteruskan.'
        );
    }

    $data = $request->validate([
        'admin_note' => 'nullable|string|max:2000',
    ]);

    $complaint->update([
        'admin_note' => $data['admin_note'] ?? null,
        'forwarded_at' => now(),
    ]);

    return back()->with(
        'success',
        'Pengaduan berhasil diteruskan kepada pemilik properti.'
    );
}

    /**
     * Tenant mengonfirmasi bahwa pengaduan sudah selesai.
     */
    public function tenantConfirm(Complaint $complaint)
    {
        abort_unless(auth()->user()->role === 'user', 403);

        $tenant = Tenant::whereRaw(
            'LOWER(email) = ?',
            [strtolower(auth()->user()->email)]
        )->latest('id')->first();

        abort_unless(
            $tenant && (int) $complaint->tenant_id === (int) $tenant->id,
            403
        );

        abort_unless(
            $complaint->status === 'menunggu_konfirmasi',
            403
        );

        $complaint->update([
            'status' => 'selesai',
            'tenant_confirmed_at' => now(),
        ]);

        return back()->with(
            'success',
            'Pengaduan berhasil dikonfirmasi selesai.'
        );
    }

    /**
     * Memastikan pengaduan sudah diteruskan Admin
     * dan memang milik properti Owner yang login.
     */
    private function authorizeOwnerComplaint(Complaint $complaint): void
    {
        $belongsToOwner = Complaint::whereKey($complaint->id)
            ->whereNotNull('forwarded_at')
            ->whereHas('room.property', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->exists();

        abort_unless($belongsToOwner, 403);
    }
}
