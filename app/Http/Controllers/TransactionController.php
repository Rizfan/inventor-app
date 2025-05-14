<?php

namespace App\Http\Controllers;

use App\Exports\TransactionsExport;
use App\Models\Transaction;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Item;
use Maatwebsite\Excel\Facades\Excel;
use RealRashid\SweetAlert\Facades\Alert;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $transactions = Transaction::with('user')
            ->with(['item' => function ($query) {
                $query->withTrashed();
            }])
            ->get();
        $title = 'Delete Data!';
        $text = "Are you sure you want to delete?";
        confirmDelete($title, $text);
        return view('pages.transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $items = Item::where('is_active', true)->get();
        return view('pages.transactions.create', compact('items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTransactionRequest $request)
    {
        //
        $request->validated();
        $item = Item::find($request->item_id);
        if ($request->type == 'in') {
            $item->increment('stock', $request->quantity);
        } else {
            if ($item->stock < $request->quantity) {
                Alert::error('Error', 'Stock Not Enough!');
                return redirect()->back();
            } else {
                $item->decrement('stock', $request->quantity);
            }
        }
        $item->save();
        $transaction = Transaction::create($request->validated());
        $transaction->save();

        Alert::success('Success', 'Transaction Created Successfully');
        return redirect()->route('transactions.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        //
        $items = Item::withTrashed()->get();

        $audits = $transaction->audits()->get();
        return view('pages.transactions.detail', compact('transaction', 'items', 'audits'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        //
        $items = Item::all();
        return view('pages.transactions.edit', compact('transaction', 'items'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTransactionRequest $request, Transaction $transaction)
    {
        //
        $request->validated();
        $transaction->update($request->validated());
        Alert::success('Success', 'Transaction Updated Successfully');
        return redirect()->route('transactions.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        //
        $item = Item::withTrashed()->find($transaction->item_id);
        if ($transaction->type == 'in') {
            $item->decrement('stock', $transaction->quantity);
        } else {
            $item->increment('stock', $transaction->quantity);
        }
        $item->save();
        $transaction->delete();
        Alert::success('Success', 'Transaction Deleted Successfully');
        return redirect()->route('transactions.index');
    }

    /**
     * Export transactions to Excel
     */
    public function export()
    {
        //
        $transactions = Excel::download(new TransactionsExport, 'transactions.xlsx');
        return $transactions;
    }

    public function recycle()
    {
        //
        $transactions = Transaction::onlyTrashed()->with('user')
            ->with(['item' => function ($query) {
                $query->withTrashed();
            }])->get();
        return view('pages.transactions.recycle', compact('transactions'));
    }
    public function restore($id)
    {
        //
        $transaction = Transaction::withTrashed()->findOrFail($id);
        $item = Item::withTrashed()->find($transaction->item_id);
        if ($transaction->type == 'in') {
            $item->increment('stock', $transaction->quantity);
        } else {
            $item->decrement('stock', $transaction->quantity);
        }
        $item->save();
        $transaction->restore();
        Alert::success('Success', 'Transaction Restored Successfully');
        return redirect()->route('transactions.index');
    }
}
