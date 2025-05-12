<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Item;
use RealRashid\SweetAlert\Facades\Alert;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $transactions = Transaction::with('user', 'item')->get();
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
        $items = Item::all();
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
        Item::where('id', $request->item_id)->update([
            'stock' => $item->stock - $request->quantity,
        ]);

        Alert::success('Success', 'Transaction Created Successfully');
        return redirect()->route('transactions.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        //
        return view('pages.transactions.show', compact('transaction'));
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
        $transaction->delete();
        Alert::success('Success', 'Transaction Deleted Successfully');
        return redirect()->route('transactions.index');
    }

    public function recycle()
    {
        //
        $transactions = Transaction::onlyTrashed()->with('user', 'item')->get();
        return view('pages.transactions.recycle', compact('transactions'));
    }
    public function restore($id)
    {
        //
        $transaction = Transaction::withTrashed()->findOrFail($id);
        $transaction->restore();
        Alert::success('Success', 'Transaction Restored Successfully');
        return redirect()->route('transactions.index');
    }
}
