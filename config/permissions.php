<?php

/**
 * ─────────────────────────────────────────────────────────
 *  PERMISSIONS CONFIG — aligned with actual routes and nav
 * ─────────────────────────────────────────────────────────
 */

return [

    /*
    |--------------------------------------------------------------------------
    | All Sub-Menu Permission Keys
    |--------------------------------------------------------------------------
    | These match EXACTLY the keys used in your web.php middleware:
    |   permission:billing, permission:crm, permission:finance, etc.
    | And the keys used in your nav:
    |   canAccess('billing'), canAccess('crm'), canAccess('finance'), etc.
    */
    'all_sub_keys' => [
        'billing',
        'crm',
        'finance',
        'inventory',
        'staff_hr',
        'reports',
        'settings',
    ],

    /*
    |--------------------------------------------------------------------------
    | Sub-Key → Parent Module Map
    |--------------------------------------------------------------------------
    | Your system uses a FLAT structure — each key is its own parent.
    | canAccess('finance') checks for the 'finance' key directly.
    */
    'sub_to_module' => [
        'billing'   => 'billing',
        'crm'       => 'crm',
        'finance'   => 'finance',
        'inventory' => 'inventory',
        'staff_hr'  => 'staff_hr',
        'reports'   => 'reports',
        'settings'  => 'settings',
    ],

    /*
    |--------------------------------------------------------------------------
    | Menu Structure (used by roles.blade.php permission toggles)
    |--------------------------------------------------------------------------
    */
    'menu_structure' => [
        'billing' => [
            'label' => 'Billing',
            'icon'  => 'fa-file-invoice',
            'subs'  => [
                'billing' => 'Billing (Bills, Create, Library)',
            ],
        ],
        'finance' => [
            'label' => 'Finance & Ledger',
            'icon'  => 'fa-file-invoice-dollar',
            'subs'  => [
                'finance' => 'Finance & Ledger',
            ],
        ],
        'crm' => [
            'label' => 'CRM & Customers',
            'icon'  => 'fa-users',
            'subs'  => [
                'crm' => 'CRM & Customers',
            ],
        ],
        'inventory' => [
            'label' => 'Inventory',
            'icon'  => 'fa-box-open',
            'subs'  => [
                'inventory' => 'Inventory (Services, Products, Packages)',
            ],
        ],
        'staff_hr' => [
            'label' => 'Staff & HR',
            'icon'  => 'fa-user-tie',
            'subs'  => [
                'staff_hr' => 'Staff & HR (Staff, Expenses)',
            ],
        ],
        'reports' => [
            'label' => 'Financial Reports',
            'icon'  => 'fa-chart-pie',
            'subs'  => [
                'reports' => 'Financial Reports',
            ],
        ],
        'settings' => [
            'label' => 'Settings',
            'icon'  => 'fa-cog',
            'subs'  => [
                'settings' => 'Role Permissions',
            ],
        ],
    ],

];