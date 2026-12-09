<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Bill;
use App\Models\Complaint;
use App\Models\Payment;
use App\Models\Tenant;
use Illuminate\Http\Request;

/**
 * Portal penyewa. Semua data dibaca dari tabel yang sama dengan dashboard
 * pemilik/admin: Tenant (+ Room + Property), Bill, Announcement.
 * Akun penyewa dikaitkan ke data Tenant lewat email yang sama.
 */
class PenghuniController extends Controller
{
    /** Tenant milik akun yang sedang login (null jika belum didaftarkan pemilik). */
   private function tenant(): ?Tenant
{
    abort_unless(auth()->user()->role === 'user', 403);

    return Tenant::with([
        'room.property',
        'room.facilities',
    ])
        ->whereRaw('LOWER(email) = ?', [strtolower(auth()->user()->email)])
        ->latest('id')
        ->first();
}

    public function kamar()
    {
        $tenant = $this->tenant();
        $nextBill = $tenant
            ? Bill::where('tenant_id', $tenant->id)->where('status', '!=', 'dibayar')->orderBy('due_date')->first()
            : null;
        $unpaidCount = $tenant ? Bill::where('tenant_id', $tenant->id)->where('status', '!=', 'dibayar')->count() : 0;

        return view('penghuni.kamar', compact('tenant', 'nextBill', 'unpaidCount'));
    }

   
public function pembayaran()
{
    $tenant = $this->tenant();

    $bills = $tenant
        ? Bill::with(['payments' => function ($query) {
                $query->latest();
            }])
            ->where('tenant_id', $tenant->id)
            ->orderByDesc('due_date')
            ->get()
        : collect();

    $totalUnpaid = $bills
        ->where('status', '!=', 'dibayar')
        ->sum('amount');

    return view('penghuni.pembayaran', compact(
        'tenant',
        'bills',
        'totalUnpaid'
    ));
}

public function bayar(Request $request, Bill $bill)
{
    $tenant = $this->tenant();

    abort_unless(
        $tenant && $bill->tenant_id === $tenant->id,
        403
    );

    if ($bill->status === 'dibayar') {
        return back()->with('success', 'Tagihan ini sudah dibayar.');
    }

    // Cegah pengajuan pembayaran ganda yang masih menunggu verifikasi.
    $pendingPayment = Payment::where('bill_id', $bill->id)
        ->where('status', 'menunggu_verifikasi')
        ->exists();

    if ($pendingPayment) {
        return back()->withErrors([
            'bayar' => 'Pembayaran untuk tagihan ini sedang menunggu verifikasi Admin.'
        ]);
    }

    $data = $request->validate([
        'payment_method' => 'required|in:transfer_bank,transfer_ewallet',
        'paid_at' => 'required|date|before_or_equal:today',
        'proof' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
    ], [
        'payment_method.required' => 'Silakan pilih metode pembayaran.',
        'paid_at.required' => 'Tanggal pembayaran wajib diisi.',
        'paid_at.before_or_equal' => 'Tanggal pembayaran tidak boleh melebihi hari ini.',
        'proof.required' => 'Bukti pembayaran wajib diunggah.',
        'proof.image' => 'File bukti pembayaran harus berupa gambar.',
        'proof.mimes' => 'Format bukti pembayaran harus JPG, JPEG, PNG, atau WEBP.',
        'proof.max' => 'Ukuran bukti pembayaran maksimal 5 MB.',
    ]);

    $proofPath = $request->file('proof')->store(
        'payment-proofs',
        'public'
    );

    Payment::create([
        'bill_id' => $bill->id,
        'amount' => $bill->amount,
        'payment_method' => $data['payment_method'],
        'proof_path' => $proofPath,
        'status' => 'menunggu_verifikasi',
        'paid_at' => $data['paid_at'],
    ]);

    return redirect()
        ->route('penghuni.pembayaran')
        ->with('success', 'Bukti pembayaran berhasil dikirim. Silakan menunggu verifikasi Admin.');
}

public function struk(Payment $payment)
{
    $tenant = $this->tenant();

    abort_unless(
        $tenant &&
        $payment->status === 'disetujui' &&
        $payment->bill &&
        $payment->bill->tenant_id === $tenant->id,
        403
    );

    $payment->load([
        'bill.tenant.room.property',
        'verifier',
    ]);

    return view('penghuni.struk', compact('payment', 'tenant'));
}

public function pengaduan()
{
    $tenant = $this->tenant();

    $complaints = $tenant
        ? Complaint::with('technicians')
            ->where('tenant_id', $tenant->id)
            ->latest()
            ->get()
        : collect();

    return view('penghuni.pengaduan', compact('tenant', 'complaints'));
}

   
public function storePengaduan(Request $request)
{
    $tenant = $this->tenant();

    abort_unless($tenant && $tenant->status === 'aktif', 403);

    $data = $request->validate([
        'title'       => 'required|string|max:255',
        'category'    => 'required|in:listrik,air,ac,furnitur,lainnya',
        'description' => 'required|string|max:2000',
        'photo'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
    ], [
        'photo.image' => 'Foto bukti kerusakan harus berupa gambar.',
        'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
        'photo.max'   => 'Ukuran foto maksimal 5 MB.',
    ]);

    // Simpan foto bukti kerusakan
    $photoPath = null;

    if ($request->hasFile('photo')) {
        $photoPath = $request->file('photo')->store(
            'complaints',
            'public'
        );
    }

    Complaint::create([
        'tenant_id'   => $tenant->id,
        'room_id'     => $tenant->room_id,
        'title'       => $data['title'],
        'category'    => $data['category'],
        'description' => $data['description'],
        'photo_path'  => $photoPath,
    ]);

    return back()->with(
        'success',
        'Pengaduan beserta foto bukti kerusakan berhasil dikirim ke pengelola.'
    );
}


public function pengumuman()
{
    $tenant = $this->tenant();

    $announcements = Announcement::with('creator')
        ->where('is_active', true)
        ->latest()
        ->paginate(10);

    return view('penghuni.pengumuman', compact(
        'tenant',
        'announcements'
    ));
}
}
