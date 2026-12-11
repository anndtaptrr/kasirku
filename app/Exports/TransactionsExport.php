<?php

namespace App\Exports;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Enumerable;

class TransactionsExport implements FromCollection, WithHeadings, WithMapping
{
    protected $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function collection(): Enumerable
    {
        $query = Transaction::query()->latest();

        if (!empty($this->filters['search'])) {
            $query->where(
                'invoice_number',
                'like',
                '%' . $this->filters['search'] . '%'
            );
        }

        if (!empty($this->filters['payment_method'])) {
            $query->where('payment_method', $this->filters['payment_method']);
        }

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['start_date'])) {
            $query->whereDate('created_at', '>=', $this->filters['start_date']);
        }

        if (!empty($this->filters['end_date'])) {
            $query->whereDate('created_at', '<=', $this->filters['end_date']);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Nomor Invoice',
            'Tanggal Transaksi',
            'Metode Pembayaran',
            'Subtotal',
            'Diskon',
            'Total',
            'Dibayar',
            'Kembalian',
            'Status',
        ];
    }

    public function map($transaction): array
    {
        return [
            $transaction->invoice_number,
            $transaction->created_at->format('d-m-Y H:i'),
            strtoupper($transaction->payment_method),
            $transaction->subtotal,
            $transaction->discount,
            $transaction->total,
            $transaction->paid_amount,
            $transaction->change_amount,
            $transaction->status === 'completed' ? 'Selesai' : 'Dibatalkan',
        ];
    }
}
