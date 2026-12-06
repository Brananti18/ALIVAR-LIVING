<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Bill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminPaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with([
            'bill.tenant.user',
            'bill.tenant.room.property',
            'verifier',
        ])->latest()->paginate(10);

        $stats = [
            'total' => Payment::count(),
            'pending' => Payment::where('status', 'menunggu_verifikasi')->count(),
            'approved' => Payment::where('status', 'disetujui')->count(),
            'rejected' => Payment::where('status', 'ditolak')->count(),
        ];

        return view('admin.payments.index', compact(
            'payments',
            'stats'
        ));
    }

    public function decide(Request $request, Payment $payment)
    {
        $data = $request->validate([
            'decision' => 'required|in:disetujui,ditolak',
            'admin_note' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($payment, $data) {
            $payment = Payment::whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($payment->status !== 'menunggu_verifikasi') {
                abort(422, 'Pembayaran ini sudah diverifikasi sebelumnya.');
            }

            $bill = Bill::whereKey($payment->bill_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($data['decision'] === 'disetujui') {
                if ($bill->status === 'dibayar') {
                    abort(422, 'Tagihan ini sudah dibayar.');
                }

                $payment->receipt_number = 'ALV-' .
                    now()->format('Ymd') . '-' .
                    strtoupper(Str::random(6));

                $bill->status = 'dibayar';
                $bill->save();
            }

            $payment->status = $data['decision'];
            $payment->admin_note = $data['admin_note'] ?? null;
            $payment->verified_by = auth()->id();
            $payment->verified_at = now();
            $payment->save();
        });

        return back()->with(
            'success',
            $data['decision'] === 'disetujui'
                ? 'Pembayaran berhasil disetujui dan nomor struk diterbitkan.'
                : 'Pembayaran berhasil ditolak.'
        );
    }
}
