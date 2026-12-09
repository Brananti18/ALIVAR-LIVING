<?php

namespace App\Http\Controllers;

use App\Models\Reimbursement;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReimbursementController extends Controller
{
    // Menampilkan daftar reimbursement untuk Admin
    public function index()
    {
        $reimbursements = Reimbursement::with(['admin', 'payer'])
            ->latest()
            ->get();

        return view('reimbursements.admin.index', compact('reimbursements'));
    }

    // Admin membuat pengajuan reimbursement
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:1'],
            'description' => ['required', 'string'],
            'receipt' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $path = $request->file('receipt')->store('reimbursements', 'public');

        Reimbursement::create([
            'admin_id' => $request->user()->id,
            'category' => $validated['category'],
            'amount' => $validated['amount'],
            'description' => $validated['description'],
            'receipt_path' => $path,
        ]);

        return back()->with('success', 'Pengajuan reimbursement berhasil dibuat.');
    }

    // Pemilik menyetujui atau menolak pengajuan
    public function decide(Request $request, Reimbursement $reimbursement)
    {
        $validated = $request->validate([
            'approval_status' => [
                'required',
                Rule::in(['Disetujui', 'Ditolak']),
            ],
            'rejection_reason' => [
                'nullable',
                'required_if:approval_status,Ditolak',
                'string',
            ],
        ]);

        if ($reimbursement->approval_status !== 'Menunggu') {
            return back()->with('error', 'Pengajuan ini sudah diproses.');
        }

        $reimbursement->update([
            'approval_status' => $validated['approval_status'],
            'rejection_reason' => $validated['rejection_reason'] ?? null,
            'approved_at' => now(),
        ]);

        return back()->with('success', 'Keputusan reimbursement berhasil disimpan.');
    }

    
// Pemilik mengonfirmasi pembayaran dan mengunggah bukti transfer
public function markPaid(Request $request, Reimbursement $reimbursement)
{
    $validated = $request->validate([
        'payment_proof' => [
            'required',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'max:5120',
        ],
    ], [
        'payment_proof.required' => 'Bukti transfer wajib diunggah.',
        'payment_proof.image' => 'File harus berupa gambar.',
        'payment_proof.mimes' => 'Format bukti transfer harus JPG, JPEG, PNG, atau WEBP.',
        'payment_proof.max' => 'Ukuran bukti transfer maksimal 5 MB.',
    ]);

    if ($reimbursement->approval_status !== 'Disetujui') {
        return back()->with('error', 'Hanya pengajuan yang disetujui yang dapat dibayar.');
    }

    if ($reimbursement->payment_status === 'Sudah Dibayar') {
        return back()->with('error', 'Reimbursement ini sudah dikonfirmasi pembayarannya.');
    }

    $path = $request->file('payment_proof')
        ->store('reimbursements/payment-proofs', 'public');

    $reimbursement->update([
        'payment_status' => 'Sudah Dibayar',
        'paid_by' => $request->user()->id,
        'paid_at' => now(),
        'payment_proof_path' => $path,
    ]);

    return back()->with('success', 'Konfirmasi pembayaran dan bukti transfer berhasil disimpan.');
}

  
// Admin mengonfirmasi apakah dana sudah diterima
public function complete(Request $request, Reimbursement $reimbursement)
{
    $validated = $request->validate([
        'completion_status' => [
            'required',
            Rule::in(['Selesai', 'Belum Selesai']),
        ],
    ]);

    // Pastikan pengajuan sudah disetujui
    if ($reimbursement->approval_status !== 'Disetujui') {
        return back()->with('error', 'Pengajuan reimbursement belum disetujui.');
    }

    // Pastikan pembayaran sudah dikonfirmasi Pemilik
    if ($reimbursement->payment_status !== 'Sudah Dibayar') {
        return back()->with('error', 'Pemilik belum mengonfirmasi pembayaran.');
    }

    // Pastikan bukti transfer tersedia
    if (empty($reimbursement->payment_proof_path)) {
        return back()->with('error', 'Bukti transfer belum tersedia.');
    }

    $reimbursement->update([
        'completion_status' => $validated['completion_status'],
        'completed_at' => $validated['completion_status'] === 'Selesai'
            ? now()
            : null,
    ]);

    return back()->with('success', 'Status penyelesaian berhasil diperbarui.');
}


    // Admin menghapus reimbursement menggunakan soft delete
    public function destroy(Request $request, Reimbursement $reimbursement)
    {
        $validated = $request->validate([
            'deleted_reason' => ['required', 'string', 'max:1000'],
        ]);

        // Hanya status Menunggu atau Ditolak yang boleh dihapus
        if (! in_array($reimbursement->approval_status, ['Menunggu', 'Ditolak'], true)) {
            return back()->with('error', 'Hanya reimbursement Menunggu atau Ditolak yang dapat dihapus.');
        }

        // Pengajuan yang sudah dibayar atau selesai tidak boleh dihapus
        if (
            $reimbursement->payment_status === 'Sudah Dibayar'
            || $reimbursement->completion_status === 'Selesai'
        ) {
            return back()->with('error', 'Reimbursement yang sudah dibayar atau selesai tidak dapat dihapus.');
        }

        // Simpan alasan dan identitas Admin sebelum soft delete
        $reimbursement->update([
            'deleted_reason' => $validated['deleted_reason'],
            'deleted_by' => $request->user()->id,
        ]);

        $reimbursement->delete();

        return back()->with('success', 'Reimbursement berhasil dihapus.');
    }

    // Menampilkan daftar reimbursement untuk Pemilik
    public function ownerIndex()
    {
        $reimbursements = Reimbursement::with(['admin', 'payer'])
            ->latest()
            ->get();

        return view('reimbursements.owner.index', compact('reimbursements'));
    }
}
