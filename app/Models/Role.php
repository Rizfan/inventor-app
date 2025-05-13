<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Permission\Models\Role as SpatieRole;


class Role extends SpatieRole implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    //
    use HasFactory;
    use HasUuids;
    use SoftDeletes;

    protected $primaryKey = 'uuid';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'uuid',
        'name',
        'guard_name',
    ];

    protected $auditInclude = [
        'name',
        'guard_name',
    ];
    protected $auditExcluded = [
        'created_at',
        'updated_at'
    ];
}
