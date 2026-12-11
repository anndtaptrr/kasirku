<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\SalesReportExport;

class SalesReportExportController extends Controller
{
    private function getReportData(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = $request->start_date ?? now()->startOfMonth()->toDateString();
        $endDate = $request->end_date ?? now()->toDateString();

        $transactions = Transaction::where('status', 'completed')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        $totalTransactions = (clone $transactions)->count();
        $totalSales = (clone $transactions)->sum('total');
        $totalDiscount = (clone $transactions)->sum('discount');

        $averageSales = $totalTransactions > 0
            ? $totalSales / $totalTransactions
            : 0;

        $bestSellingProducts = TransactionDetail::select(
                'product_id',
                DB::raw('SUM(quantity) as total_quantity'),
                DB::raw('SUM(subtotal) as total_sales')
            )
            ->with('product')
            ->whereHas('transaction', function ($query) use ($startDate, $endDate) {
                $query->where('status', 'completed')
                    ->whereDate('created_at', '>=', $startDate)
                    ->whereDate('created_at', '<=', $endDate);
            })
            ->groupBy('product_id')
            ->orderByDesc('total_quantity')
            ->limit(5)
            ->get();

        $paymentMethods = Transaction::where('status', 'completed')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->select(
                'payment_method',
                DB::raw('COUNT(*) as total_transactions'),
                DB::raw('SUM(total) as total_sales')
            )
            ->groupBy('payment_method')
            ->get();

        return compact(
            'startDate',
            'endDate',
            'totalTransactions',
            'totalSales',
            'totalDiscount',
            'averageSales',
            'bestSellingProducts',
            'paymentMethods'
        );
    }

    public function exportExcel(Request $request)
    {
        $data = $this->getReportData($request);

        return Excel::download(
            new SalesReportExport($data),
            'Laporan-Penjualan-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function exportPdf(Request $request)
    {
        $data = $this->getReportData($request);

        $pdf = Pdf::loadView('reports.sales-pdf', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->download(
            'Laporan-Penjualan-' . now()->format('Y-m-d') . '.pdf'
        );
    }
}
