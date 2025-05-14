<?php

namespace App\Exports;

use App\Models\Item;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromView;

class ItemsExport implements FromView
{
    /**
     * @return \Illuminate\Support\Collection
     */

    public function view(): \Illuminate\Contracts\View\View
    {
        return view('exports.item_export', [
            'items' => Item::all()
        ]);
    }
}
