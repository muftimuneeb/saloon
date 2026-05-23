<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'role_id', 'commission_percentage', 'base_salary',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ─────────────────────────────────────────
    //  RELATIONSHIPS
    // ─────────────────────────────────────────

    public function roleModel()
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function permissions()
    {
        return $this->hasMany(RolePermission::class, 'staff_id');
    }

    /**
     * FIX: Added bills() relationship so DashboardController
     * can use withCount('bills') without crashing.
     * Assumes your bills table has a 'staff_id' column.
     */
    public function bills()
    {
        return $this->hasMany(Bill::class, 'staff_id');
    }

    // ─────────────────────────────────────────
    //  PERMISSION HELPERS
    // ─────────────────────────────────────────

    public function isAdmin(): bool
    {
        return (strtolower($this->role ?? '') === 'admin' || $this->role_id == 1);
    }

    public function canAccess(string $module): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return $this->permissions
            ->where('module', $module)
            ->where('can_access', true)
            ->isNotEmpty();
    }

    public function canSub(string $subKey): bool
    {
        return $this->canAccess($subKey);
    }

    public function hasPermission(string $module, string $action = 'view'): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        $perm = $this->permissions->firstWhere('module', $module);
        if (!$perm || !$perm->can_access) return false;
        if ($action === 'view') return true;

        $column = 'can_' . $action;
        return (bool) ($perm->$column ?? false);
    }
}