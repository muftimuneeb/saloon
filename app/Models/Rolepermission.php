<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    protected $table = 'role_permissions';

    protected $fillable = [
        'staff_id',    // Links to the specific user (users.id)
        'role_id',     // Links to roles table (required by DB schema)
        'module',      // The permission key e.g. 'finance_ledger'
        'can_access',  // Main toggle — used by canSub() and canAccess()
        'can_view',    // Legacy CRUD columns — kept for backward compatibility
        'can_create',
        'can_edit',
        'can_delete',
    ];

    protected $casts = [
        'can_access' => 'boolean',
        'can_view'   => 'boolean',
        'can_create' => 'boolean',
        'can_edit'   => 'boolean',
        'can_delete' => 'boolean',
    ];

    /**
     * The role this permission row belongs to.
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    /**
     * The staff member this permission row belongs to.
     */
    public function staff()
    {
        return $this->belongsTo(User::class, 'staff_id');
    }
}