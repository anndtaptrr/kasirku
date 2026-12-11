<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionPdfController extends Controller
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

        $query = Transaction::query()->latest();

        if ($request->filled('search')) {
            $query->where('invoice_number', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $transactions = $query->get();

        $totalTransactions = $transactions->count();
        $totalSales = $transactions->sum('total');
        $totalDiscount = $transactions->sum('discount');

        $pdf = Pdf::loadView('transactions.pdf', compact(
            'transactions',
            'totalTransactions',
            'totalSales',
            'totalDiscount'
        ))->setPaper('a4', 'landscape');

        return $pdf->download(
            'Laporan-Transaksi-' . now()->format('Y-m-d') . '.pdf'
        );
    }
}
