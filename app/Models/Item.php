<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;

class Item extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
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

    protected $auditInclude = [
        'category_id',
        'name',
        'slug',
        'stock',
        'metadata',
        'manual_pdf',
        'is_active'
    ];
    protected $auditExcluded = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $casts = [
        'metadata' => 'array',
    ];
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
