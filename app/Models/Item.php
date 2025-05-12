<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Item extends Model
{
    //
    use SoftDeletes;
    use HasUuids;

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'stock',
        'metadata',
        'manual_pdf',
        'is_active'
    ];
    protected $casts = [
        'metadata' => 'array',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
