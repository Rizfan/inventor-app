<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    //
    use SoftDeletes;
    use HasUuids;

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'name',
        'slug',
        'description'
    ];

    public function items()
    {
        return $this->hasMany(Item::class);
    }
}
