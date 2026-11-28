<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = [
        'name', 
        'description', 
        'is_active', 
        'is_approved', 
        'uuid', 
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_roles', 'user_uuid', 'role_uuid', 'uuid', 'uuid');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permissions', 'permission_uuid', 'role_uuid', 'uuid', 'uuid');
    }

}
