<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\TransactionsExport;
use Maatwebsite\Excel\Facades\Excel;

class TransactionExportController extends Controller
{
    public function export(Request $request)
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'payment_method' => 'nullable|in:cash,transfer,qris',
            'status' => 'nullable|in:completed,cancelled',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $filters = $request->only([
            'search',
            'payment_method',
            'status',
            'start_date',
            'end_date',
        ]);

        return Excel::download(
            new TransactionsExport($filters),
            'Laporan-Transaksi-' . now()->format('Y-m-d') . '.xlsx'
        );
    }
}
