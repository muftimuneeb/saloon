<?php

namespace App\Models;

/**
 * Staff extends User — inherits ALL permission methods:
 * isAdmin(), canAccess(), canSub(), hasPermission(), permissions(), etc.
 */
class Staff extends User
{
    protected $table = 'users';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'role_id',
        'commission_percentage',
        'base_salary',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}