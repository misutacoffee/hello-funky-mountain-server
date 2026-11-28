<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    protected $fillable = [
        'name', 
        'description', 
        'is_active', 
        'is_approved', 
        'uuid', 
    ];

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_permissions', 'role_uuid', 'permission_uuid', 'uuid', 'uuid');
    }
}
