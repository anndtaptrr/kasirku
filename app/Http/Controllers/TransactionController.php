<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\TransactionDetail;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    
    public function index(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'search' => 'nullable|string|max:100',
            'payment_method' => 'nullable|in:cash,transfer,qris',
            'status' => 'nullable|in:completed,cancelled',
        ]);

        $query = Transaction::with('user')->latest();

        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Pencarian nomor invoice
        if ($request->filled('search')) {
            $query->where('invoice_number', 'like', '%' . $request->search . '%');
        }

        // Filter metode pembayaran
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        // Filter status transaksi
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $totalTransactions = (clone $query)->count();

        $totalSales = (clone $query)->sum('total');

        $totalDiscount = (clone $query)->sum('discount');

        $transactions = $query->paginate(10)->withQueryString();

        return view('transactions.index', compact(
            'transactions',
            'totalTransactions',
            'totalSales',
            'totalDiscount'
        ));
    }

    public function create()
    {
        $products = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('transactions.create', compact('products'));
    }

    
    
public function store(Request $request)
{
    $validated = $request->validate([
        'items' => 'required|array|min:1',
        'items.*.product_id' => 'required|exists:products,id',
        'items.*.quantity' => 'required|integer|min:1',
        'items.*.discount' => 'nullable|numeric|min:0',
        'discount' => 'nullable|numeric|min:0',
        'paid_amount' => 'required|numeric|min:0',
        'payment_method' => 'required|in:cash,transfer,qris',
        'notes' => 'nullable|string',
    ]);

    try {
        $transaction = DB::transaction(function () use ($validated) {

            $subtotal = 0;
            $details = [];

            foreach ($validated['items'] as $item) {
                $product = Product::whereKey($item['product_id'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $quantity = (int) $item['quantity'];

                if ($product->stock < $quantity) {
                    throw new \Exception(
                        "Stok {$product->name} tidak mencukupi."
                    );
                }

                $price = (float) $product->selling_price;
                $grossSubtotal = $price * $quantity;

                $itemDiscount = (float) ($item['discount'] ?? 0);

                if ($itemDiscount > $grossSubtotal) {
                    throw new \Exception(
                        "Diskon produk {$product->name} melebihi subtotal."
                    );
                }

                $itemSubtotal = $grossSubtotal - $itemDiscount;

                $subtotal += $grossSubtotal;

                $details[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'discount' => $itemDiscount,
                    'subtotal' => $itemSubtotal,
                ];
            }

            // Hitung diskon produk dan diskon transaksi
            $itemDiscountTotal = array_sum(
                array_column($details, 'discount')
            );

            $discount = (float) ($validated['discount'] ?? 0);

            if ($discount > ($subtotal - $itemDiscountTotal)) {
                throw new \Exception(
                    'Diskon transaksi melebihi subtotal.'
                );
            }

            $totalDiscount = $itemDiscountTotal + $discount;

            $total = $subtotal - $totalDiscount;
            $paid = (float) $validated['paid_amount'];

            if ($paid < $total) {
                throw new \Exception(
                    'Jumlah pembayaran belum mencukupi.'
                );
            }

            $invoice = 'INV-' . now()->format('YmdHis')
                . '-' . strtoupper(Str::random(5));

            $transaction = Transaction::create([
                'invoice_number' => $invoice,
                'user_id' => null,
                'subtotal' => $subtotal,
                'discount' => $totalDiscount,
                'tax' => 0,
                'total' => $total,
                'paid_amount' => $paid,
                'change_amount' => $paid - $total,
                'payment_method' => $validated['payment_method'],
                'status' => 'completed',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($details as $detail) {
                $product = $detail['product'];
                $quantity = $detail['quantity'];
                $stockBefore = $product->stock;

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'purchase_price' => $product->purchase_price,
                    'selling_price' => $product->selling_price,
                    'discount' => $detail['discount'],
                    'subtotal' => $detail['subtotal'],
                ]);

                $product->decrement('stock', $quantity);

                StockMovement::create([
                    'product_id' => $product->id,
                    'supplier_id' => null,
                    'user_id' => null,
                    'type' => 'out',
                    'quantity' => $quantity,
                    'stock_before' => $stockBefore,
                    'stock_after' => $stockBefore - $quantity,
                    'notes' => 'Penjualan ' . $invoice,
                ]);
            }

            return $transaction;
        });

        return redirect()
            ->route('transactions.show', $transaction->id)
            ->with('success', 'Transaksi berhasil disimpan!');

    } catch (\Exception $e) {
        return back()
            ->withInput()
            ->with('error', $e->getMessage());
    }
}

    public function show(Transaction $transaction)
    {
        $transaction->load('details.product', 'user');

        return view('transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
