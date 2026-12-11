<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class SalesReportController extends Controller
{
    public function index(Request $request)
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
        
        $salesByDate = Transaction::where('status', 'completed')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->selectRaw('DATE(created_at) as date, SUM(total) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total', 'date');

        $chartLabels = [];
        $chartData = [];

        $periodStart = \Carbon\Carbon::parse($startDate);
        $periodEnd = \Carbon\Carbon::parse($endDate);

        for ($date = $periodStart->copy(); $date->lte($periodEnd); $date->addDay()) {
            $key = $date->toDateString();

            $chartLabels[] = $date->format('d/m');
            $chartData[] = (float) ($salesByDate[$key] ?? 0);
        }
    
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


        return view('reports.sales', compact(
            'startDate',
            'endDate',
            'totalTransactions',
            'totalSales',
            'totalDiscount',
            'averageSales',
            'chartLabels',
            'chartData',
            'bestSellingProducts',
            'paymentMethods'
        ));
    }
}
