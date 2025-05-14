<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;

class TransactionsExport implements FromView
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function view(): \Illuminate\Contracts\View\View
    {
        return view('exports.transactions_export', [
            'transactions' => Transaction::with(['user', 'item'])->get()
        ]);
    }
}
