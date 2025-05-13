<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Contracts\Auditable;
use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use HasFactory;
    use HasUuids;

    protected $primaryKey = 'uuid';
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
