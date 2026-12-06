<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use Illuminate\Http\Request;

class AdminBillController extends Controller
{
    public function index(Request $request)
    {
        $query = Bill::with([
            'tenant.user',
            'tenant.room.property',
            'user',
        ])->latest();

        // Pencarian tagihan, nama penyewa, dan pemilik.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('tenant', function ($tenantQuery) use ($search) {
                        $tenantQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Filter status tagihan.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $bills = $query->paginate(10)->withQueryString();

        // Ringkasan seluruh tagihan.
        $stats = [
            'total' => Bill::count(),
            'unpaid' => Bill::where('status', 'belum_dibayar')->count(),
            'paid' => Bill::where('status', 'dibayar')->count(),
            'overdue' => Bill::where('status', 'terlambat')->count(),
        ];

        return view('admin.bills.index', compact(
            'bills',
            'stats'
        ));
    }
}
