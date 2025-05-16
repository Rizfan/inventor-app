<?php

namespace App\Http\Controllers;

use App\Exports\ItemsExport;
use App\Models\Item;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Imports\ItemsImport;
use App\Models\Category;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class ItemController extends Controller
{
    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $this->authorize('Manage Items');
        $items = Item::with(['category' => function ($query) {
            $query->withTrashed();
        }])->get();

        $title = 'Delete Data!';
        $text = "Are you sure you want to delete?";
        confirmDelete($title, $text);
        return view('pages.items.index', compact('items'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $this->authorize('Create Item');
        $categories = Category::all();
        return view('pages.items.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreItemRequest $request)
    {
        //
        $this->authorize('Create Item');
        // $request->validated();
        $slug = Str::slug($request->name);
        if ($request->hasFile('manual_pdf')) {

            $extention = $request->file('manual_pdf')->extension();
            $manual_pdfName = $slug . time() . '.' . $extention;
            $request->validated();

            $request->manual_pdf->move(public_path('uploads/manuals'), $manual_pdfName);

            $item = Item::create(
                array_merge(
                    $request->all(),
                    [
                        'manual_pdf' => $manual_pdfName,
                        'slug' => $slug
                    ]
                )
            );
        } else {
            $item = Item::create(
                array_merge(
                    $request->all(),
                    [
                        'manual_pdf' => null,
                        'slug' => $slug
                    ]
                )
            );
        }
        Alert::success('Success', 'Item Created Successfully');
        return redirect()->route('items.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Item $item)
    {
        $this->authorize('Manage Items');
        //
        $categories = Category::withTrashed()->get();
        $audits = $item->audits()->get();
        return view('pages.items.detail', compact('item', 'categories', 'audits'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Item $item)
    {
        //
        $this->authorize('Edit Item');
        $categories = Category::all();
        return view('pages.items.edit', compact('item', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateItemRequest $request, Item $item)
    {
        //
        $this->authorize('Edit Item');
        $request->validated();
        $slug = Str::slug($request->name);

        if ($request->hasFile('manual_pdf')) {
            $extention = $request->file('manual_pdf')->extension();
            $manual_pdfName = $slug . time() . '.' . $extention;
            $request->validated();

            $request->manual_pdf->move(public_path('uploads/manuals'), $manual_pdfName);

            $item->update(
                array_merge(
                    $request->all(),
                    [
                        'manual_pdf' => $manual_pdfName,
                        'slug' => $slug
                    ]
                )
            );
        } else {
            $item->update(
                array_merge(
                    $request->all(),
                    [
                        'manual_pdf' => $item->manual_pdf,
                        'slug' => $slug
                    ]
                )
            );
        }

        Alert::success('Success', 'Item Updated Successfully');
        return redirect()->route('items.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Item $item)
    {
        //
        $this->authorize('Delete Item');
        $item->delete();
        Alert::success('Success', 'Item Deleted Successfully');
        return redirect()->route('items.index');
    }

    public function updateStatus($id)
    {
        //
        $this->authorize('Manage Items');
        $item = Item::findOrFail($id);
        $item->is_active = !$item->is_active;
        $item->save();
        Alert::success('Success', 'Item Status Updated Successfully');
        return redirect()->route('items.index');
    }

    // export
    public function export()
    {
        //
        $this->authorize('Manage Items');
        $items = Excel::download(new ItemsExport, 'items.xlsx');
        return $items;
    }
    public function import(Request $request)
    {
        //
        $this->authorize('Create Item');
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:512',
        ]);
        try {
            $path = $request->file('file')->store('imports');
            Excel::queueImport(new ItemsImport, $path, 'local');

            Alert::toast('Importing Items', 'info');
        } catch (\Exception $e) {
            Alert::error('Error', 'Failed to import Items!');
        }
        return redirect()->route('items.index');
    }

    // recycle bin
    public function recycle()
    {
        //
        $this->authorize('Items Restore');
        $items = Item::with(['category' => function ($query) {
            $query->withTrashed();
        }])->onlyTrashed()->get();
        return view('pages.items.recycle', compact('items'));
    }
    public function restore($id)
    {
        //
        $this->authorize('Items Restore');
        $item = Item::withTrashed()->findOrFail($id);
        $item->restore();
        Alert::success('Success', 'Item Restored Successfully');
        return redirect()->route('items.index');
    }
}
