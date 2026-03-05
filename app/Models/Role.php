<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    protected $fillable = [
        'name',
        'guard_name',
        'is_deleted', // if you added this column
    ];

    // Optional: hide deleted roles automatically
    protected static function booted()
    {
        static::addGlobalScope('not_deleted', function ($query) {
            $query->where('is_deleted', 0);
        });
    }

    // == 
    public static function getRole()
    {
        $return = self::select('roles.*')
            ->where('is_deleted', '=', 0)
            ->orderBy('id', 'desc')
            ->get();
        return $return;
    }
}
