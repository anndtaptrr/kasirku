<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\StockMovement;
use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockMovementController extends Controller
{
    public function index()
    {
        $stockMovements = StockMovement::with([
            'product',
            'supplier',
            'user'
        ])->latest()->paginate(10);

        return view('stock-movements.index', compact('stockMovements'));
    }

    public function unpaid()
    {
        $stockMovements = StockMovement::with([
            'product',
            'supplier'
        ])
            ->where('type', 'in')
            ->where('is_paid', false)
            ->latest()
            ->paginate(10);

        $totalUnpaid = StockMovement::where('type', 'in')
            ->where('is_paid', false)
            ->selectRaw('COALESCE(SUM(quantity * purchase_price), 0) as total')
            ->value('total');

        return view('stock-movements.unpaid', compact(
            'stockMovements',
            'totalUnpaid'
        ));
    }

    public function create()
    {
        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get();

        $suppliers = Supplier::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('stock-movements.create', compact(
            'products',
            'suppliers'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'type' => 'required|in:in,out,adjustment',
            'quantity' => 'required|integer|min:0',
            'purchase_price' => 'required_if:type,in|nullable|numeric|min:0',
            'is_paid' => 'required_if:type,in|boolean',
            'notes' => 'nullable|string',
        ]);

        if (
            $validated['type'] !== 'adjustment' &&
            $validated['quantity'] < 1
        ) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah harus minimal 1.',
            ]);
        }

        DB::transaction(function () use ($validated) {
            $product = Product::whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $stockBefore = $product->stock;

            if ($validated['type'] === 'in') {
                $stockAfter = $stockBefore + $validated['quantity'];
            } elseif ($validated['type'] === 'out') {
                if ($validated['quantity'] > $stockBefore) {
                    throw ValidationException::withMessages([
                        'quantity' => 'Stok tidak mencukupi.',
                    ]);
                }

                $stockAfter = $stockBefore - $validated['quantity'];
            } else {
                $stockAfter = $validated['quantity'];
            }

            $product->update([
                'stock' => $stockAfter,
            ]);

            $stockMovement = StockMovement::create([
                'product_id' => $product->id,
                'supplier_id' => $validated['supplier_id'] ?? null,
                'user_id' => null,
                'type' => $validated['type'],
                'quantity' => $validated['quantity'],
                'purchase_price' => $validated['type'] === 'in'
                    ? $validated['purchase_price']
                    : null,
                'is_paid' => $validated['type'] === 'in'
                    ? (bool) $validated['is_paid']
                    : false,
                'stock_before' => $stockBefore,
                'stock_after' => $stockAfter,
                'notes' => $validated['notes'] ?? null,
            ]);

            if (
                $validated['type'] === 'in' &&
                $stockMovement->is_paid
            ) {
                $totalAmount = $validated['quantity'] * $validated['purchase_price'];

                $expense = Expense::create([
                    'expense_number' => 'EXP-' . now()->format('YmdHis')
                        . '-' . strtoupper(\Illuminate\Support\Str::random(5)),
                    'category' => 'Pembelian Stok',
                    'description' => 'Pembelian ' . $product->name
                        . ' (' . $validated['quantity'] . ' ' . $product->unit . ')',
                    'amount' => $totalAmount,
                    'expense_date' => now()->toDateString(),
                    'notes' => $validated['notes'] ?? null,
                ]);

                $stockMovement->update([
                    'expense_id' => $expense->id,
                ]);
            }
        });

        return redirect()->route('stock-movements.index')
            ->with('success', 'Perubahan stok berhasil dicatat.');
    }
    public function pay(StockMovement $stockMovement)
    {
        DB::transaction(function () use ($stockMovement) {
            $movement = StockMovement::whereKey($stockMovement->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($movement->type !== 'in') {
                abort(404);
            }

            if ($movement->is_paid) {
                return;
            }

            $product = Product::findOrFail($movement->product_id);

            $totalAmount = $movement->quantity * $movement->purchase_price;

            $expense = Expense::create([
                'expense_number' => 'EXP-' . now()->format('YmdHis')
                    . '-' . strtoupper(\Illuminate\Support\Str::random(5)),
                'category' => 'Pembelian Stok',
                'description' => 'Pembelian ' . $product->name
                    . ' (' . $movement->quantity . ' ' . $product->unit . ')',
                'amount' => $totalAmount,
                'expense_date' => now()->toDateString(),
                'notes' => $movement->notes,
            ]);

            $movement->update([
                'is_paid' => true,
                'expense_id' => $expense->id,
            ]);
        });

        return redirect()->route('stock-movements.index')
            ->with('success', 'Status pembayaran berhasil diperbarui.');
    }    

    public function show(StockMovement $stockMovement)
    {
        $stockMovement->load([
            'product',
            'supplier',
            'user'
        ]);

        return view('stock-movements.show', compact('stockMovement'));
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
