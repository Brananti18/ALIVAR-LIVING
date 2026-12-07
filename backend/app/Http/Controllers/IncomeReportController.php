<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Payment;
use Illuminate\Http\Request;

class IncomeReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'bulan' => ['nullable', 'integer', 'between:1,12'],
            'tahun' => ['nullable', 'integer', 'between:2000,2100'],
        ]);

        $month = (int) $request->input('bulan', now()->month);
        $year = (int) $request->input('tahun', now()->year);
        $userId = auth()->id();

        // Pembayaran yang sudah disetujui Admin
        // dan merupakan tagihan milik Pemilik yang login.
        $paymentsQuery = Payment::query()
            ->with(['bill.tenant'])
            ->where('status', 'disetujui')
            ->whereNotNull('verified_at')
            ->whereHas('bill', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            });

        // Transaksi pada bulan dan tahun yang dipilih.
        $payments = (clone $paymentsQuery)
            ->whereYear('verified_at', $year)
            ->whereMonth('verified_at', $month)
            ->orderByDesc('verified_at')
            ->get();

        // Total pendapatan berdasarkan pembayaran yang disetujui.
        $totalIncome = $payments->sum('amount');

        // Modul pengeluaran belum tersedia.
        $totalExpense = 0;
        $netIncome = $totalIncome - $totalExpense;

        // Estimasi tagihan yang belum dibayar pada periode terpilih.
        $unpaidBills = Bill::query()
            ->where('user_id', $userId)
            ->where('status', '!=', 'dibayar')
            ->whereYear('due_date', $year)
            ->whereMonth('due_date', $month)
            ->sum('amount');

        // Kategori pendapatan berdasarkan judul tagihan.
        $incomeCategories = $payments
            ->groupBy(function ($payment) {
                return $payment->bill?->title ?? 'Pembayaran Tagihan';
            })
            ->map(function ($group, $title) {
                return [
                    'name' => $title,
                    'amount' => $group->sum('amount'),
                ];
            })
            ->values();

        // Grafik pendapatan Januari sampai Desember.
        $monthlyIncome = [];

        for ($m = 1; $m <= 12; $m++) {
            $monthlyIncome[] = (clone $paymentsQuery)
                ->whereYear('verified_at', $year)
                ->whereMonth('verified_at', $m)
                ->sum('amount');
        }

        return view('dashboard.laporan-pendapatan', [
            'month' => $month,
            'year' => $year,
            'bills' => collect(),
            'paidBills' => collect(),
            'transactions' => $payments,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'netIncome' => $netIncome,
            'unpaidBills' => $unpaidBills,
            'incomeCategories' => $incomeCategories,
            'monthlyIncome' => $monthlyIncome,
        ]);
    }
}
