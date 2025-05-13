<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;

class Category extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    //
    use SoftDeletes;
    use HasUuids;

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'name',
        'slug',
        'description'
    ];

    protected $auditInclude = [
        'name',
        'slug',
        'description'
    ];
    protected $auditExcluded = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function items()
    {
        return $this->hasMany(Item::class);
    }
}
