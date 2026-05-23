<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $fillable = ['name', 'display_name', 'description'];

    /**
     * All permission rows associated with this role.
     * NOTE: In this system permissions are stored PER USER (via staff_id),
     * not per role. This relationship gives role-level permissions if needed.
     */
    public function permissions()
    {
        return $this->hasMany(RolePermission::class);
    }

    /**
     * All users that belong to this role.
     */
    public function users()
    {
        return $this->hasMany(User::class, 'role_id');
    }

    /**
     * Get permission record for a specific module.
     * IMPORTANT: Only works if permissions are eager-loaded: ->with('permissions')
     */
    public function permissionFor(string $module): ?RolePermission
    {
        return $this->permissions->firstWhere('module', $module);
    }
}