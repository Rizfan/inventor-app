<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\Access\Authorizable;
use OwenIt\Auditing\Contracts\Auditable;

class Transaction extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    //
    use HasUuids;
    use SoftDeletes;
    use Authorizable;

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'user_id',
        'item_id',
        'quantity',
        'type',
        'transaction_date',
        'notes'
    ];

    protected $casts = [
        'notes' => 'array',
        'transaction_date' => 'datetime',
    ];

    protected $auditInclude = [
        'user_id',
        'item_id',
        'quantity',
        'type',
        'transaction_date',
        'notes'
    ];
    protected $auditExcluded = [
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
