<?php

namespace App\Imports;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class ItemsImport implements ToModel, WithHeadingRow, WithChunkReading, ShouldQueue
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        try {
            $category = Category::where('name', $row['category_name'])->first();
            if (!$category) {
                $category = Category::create([
                    'name' => $row['category_name'],
                    'slug' => Str::slug($row['category_name'])
                ]);
            }
            $item = Item::create([
                'category_id' =>  $category->id,
                'name' => $row['name'],
                'slug' => Str::slug($row['name']),
                'stock' => $row['stock'],
                'metadata' => [
                    'description' => $row['description'],
                ],
                'manual_pdf' => null,
                'is_active' => 1
            ]);
            return $item;
        } catch (\Exception $e) {
            return Log::error('Error importing itemssss: ' . $e->getMessage());
        }
    }


    public function chunkSize(): int
    {
        return 500;
    }
}
