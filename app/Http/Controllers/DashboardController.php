<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\Expense;
use App\Models\StockMovement;

class DashboardController extends Controller
{
    public function index()
    {
        // Transaksi hari ini
        $todayTransactions = Transaction::whereDate(
            'created_at',
            today()
        )->where('status', 'completed');

        $totalSalesToday = (clone $todayTransactions)->sum('total');

        $transactionCountToday = (clone $todayTransactions)->count();

        // HPP penjualan hari ini
        $totalCogsToday = \App\Models\TransactionDetail::whereHas(
            'transaction',
            function ($query) {
                $query->whereDate('created_at', today())
                    ->where('status', 'completed');
            }
        )->selectRaw('COALESCE(SUM(quantity * purchase_price), 0) as total')
            ->value('total');

        // Keuangan hari ini
        $totalIncomeToday = $totalSalesToday;

        $totalExpenseToday = Expense::whereDate(
            'expense_date',
            today()
        )->sum('amount');

        // Pengeluaran operasional (tidak termasuk pembelian stok)
        $operationalExpenseToday = Expense::whereDate(
            'expense_date',
            today()
        )->whereNotIn(
            'id',
            StockMovement::whereNotNull('expense_id')->select('expense_id')
        )->sum('amount');

        // Keuntungan bersih sementara
        $profitToday = $totalIncomeToday
            - $totalCogsToday
            - $operationalExpenseToday;

        // Tagihan pembelian stok belum lunas
        $unpaidStockBills = StockMovement::where('type', 'in')
            ->where('is_paid', false)
            ->sum(\DB::raw('quantity * purchase_price'));

        // Data produk
        $totalProducts = Product::count();

        // Stok menipis
        $lowStockProducts = Product::where('is_active', true)
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->count();

        $lowStockItems = Product::with('category')
            ->where('is_active', true)
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->orderBy('stock')
            ->take(5)
            ->get();

        // Stok habis
        $outOfStockProducts = Product::where('is_active', true)
            ->where('stock', 0)
            ->count();

        // Transaksi terbaru
        $recentTransactions = Transaction::with('user')
            ->latest()
            ->take(5)
            ->get();

        $period = request('period', '7days');

        $endDate = now()->endOfDay();

        if ($period === '30days') {
            $startDate = now()->subDays(29)->startOfDay();
        } elseif ($period === 'month') {
            $startDate = now()->startOfMonth();
        } else {
            $period = '7days';
            $startDate = now()->subDays(6)->startOfDay();
        }

        $salesByDate = Transaction::where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, SUM(total) as total')
            ->groupBy('date')
            ->pluck('total', 'date');

        $salesChartLabels = [];
        $salesChartData = [];

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $key = $date->toDateString();

            $salesChartLabels[] = $date->format('d/m');
            $salesChartData[] = (float) ($salesByDate[$key] ?? 0);
        }

        return view('dashboard.index', compact(
            'totalSalesToday',
            'transactionCountToday',
            'totalProducts',
            'lowStockProducts',
            'lowStockItems',
            'outOfStockProducts',
            'recentTransactions',
            'salesChartLabels',
            'salesChartData',
            'totalIncomeToday',
            'totalExpenseToday',
            'profitToday',
            'unpaidStockBills',
            'period'
        ));
    }
}
