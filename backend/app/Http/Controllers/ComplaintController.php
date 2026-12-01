<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ComplaintController extends Controller
{
    /**
     * Daftar pengaduan milik tenant dari properti owner.
     */

public function ownerIndex()
{
    $ownerComplaints = Complaint::whereHas('room.property', function ($query) {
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
        ->with(['tenant.user', 'room.property'])
        ->latest()
        ->paginate(10);

    return view('complaints.owner', compact('complaints', 'stats'));
}

    /**
     * Owner memberikan balasan dan memperbarui status.
     */
    public function ownerUpdate(Request $request, Complaint $complaint)
    {
        $this->authorizeOwnerComplaint($complaint);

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
     * Admin memantau seluruh pengaduan.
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
     * Tenant mengonfirmasi bahwa pengaduan sudah selesai.
     */

public function tenantConfirm(Complaint $complaint)
{
    abort_unless(auth()->user()->role === 'user', 403);

    $tenant = \App\Models\Tenant::whereRaw(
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
     * Memastikan pengaduan memang milik properti owner.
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
